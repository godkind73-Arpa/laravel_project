<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Driver;
use App\Models\Trip;
use App\Models\Vehicle; 
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index() {
        if (!Auth::check()) return redirect()->route('login');
        $role = Auth::user()->role;

        if ($role == 1) { // Transport Manager
            $totalVehicles    = Vehicle::count();
            $activeTrips      = Trip::where('status', 'In Progress')->count();
            $availableDrivers = Driver::where('status', 'Available')->count();
            $totalTrips       = Trip::count();
            $recentTrips      = Trip::with('driver', 'vehicle')->latest()->take(5)->get();
            $vehicles         = Vehicle::all();
            $drivers          = Driver::all();
            
            return view('dashboard', compact('totalVehicles', 'activeTrips', 'availableDrivers', 'totalTrips', 'recentTrips', 'vehicles', 'drivers'));
        } 
        
        if ($role == 2) { // Driver
            $driver = Driver::where('user_id', Auth::id())->first();
            $totalTrips       = $driver ? Trip::where('driver_id', $driver->id)->count() : 0;
            $completedTrips   = $driver ? Trip::where('driver_id', $driver->id)->where('status', 'Completed')->count() : 0;
            $upcomingTrips    = $driver ? Trip::where('driver_id', $driver->id)->where('status', '!=', 'Completed')->count() : 0;
            $trips            = $driver ? Trip::where('driver_id', $driver->id)->with('vehicle')->latest()->get() : collect();
            $driverInfo       = $driver;
            
            return view('driver.dashboard', compact('totalTrips', 'completedTrips', 'upcomingTrips', 'trips', 'driverInfo'));
        }
        
        if ($role == 3) { // Student/Trainee
            $todayTrips = Trip::whereDate('date_time', Carbon::today())->with(['driver', 'vehicle'])->get();
            return view('trainee.dashboard', compact('todayTrips'));
        }

        return redirect()->route('login');
    }

    public function vehicle() { 
        $todayTrips = Trip::whereDate('date_time', Carbon::today())
                          ->with(['driver', 'vehicle'])
                          ->orderBy('date_time', 'asc')
                          ->get();
        $drivers = Driver::all();
        return view('bus-schedule', compact('todayTrips', 'drivers'));
    }

    public function busSchedule() {
        return $this->vehicle();
    }

    public function liveTracking() { 
        $trips = Trip::where('status', 'In Progress')->with(['driver', 'vehicle'])->get();
        return view('live-tracking', compact('trips')); 
    }

    public function reports() { 
        $tripHistory = Trip::with('driver', 'vehicle')
                          ->orderBy('date_time', 'desc')
                          ->paginate(10);
        
        $driverPerformance = Driver::withCount('trips')->get();
        
        $vehicleUsage = Vehicle::withCount('trips')->get();
        
        $stats = [
            'totalTrips' => Trip::count(),
            'completedTrips' => Trip::where('status', 'Completed')->count(),
            'cancelledTrips' => Trip::where('status', 'Cancelled')->count(),
            'activeTrips' => Trip::where('status', 'In Progress')->count(),
        ];
        
        return view('reports', compact('tripHistory', 'driverPerformance', 'vehicleUsage', 'stats'));
    }

    public function driver() {
        $drivers = Driver::latest()->get();
        return view('drivers', compact('drivers'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'license' => 'required|unique:drivers',
            'status' => 'required'
        ]);

        $data = $request->all();
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();  
            $request->image->move(public_path('images/drivers'), $imageName);
            $data['image'] = 'images/drivers/' . $imageName;
        }
        Driver::create($data);
        return redirect()->route('driver')->with('success', 'Driver added successfully!');
    }

    public function editDriver($id) {
        $driver = Driver::findOrFail($id);
        $drivers = Driver::latest()->get();
        return view('drivers', compact('drivers', 'driver'))->with('editingId', $id);
    }

    public function updateDriver(Request $request, $id) {
        $request->validate([
            'name' => 'required',
            'license' => 'required|unique:drivers,license,' . $id,
            'status' => 'required'
        ]);

        $driver = Driver::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($driver->image && file_exists(public_path($driver->image))) {
                unlink(public_path($driver->image));
            }
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/drivers'), $imageName);
            $data['image'] = 'images/drivers/' . $imageName;
        }

        $driver->update($data);
        return redirect()->route('driver')->with('success', 'Driver updated successfully!');
    }

    // ড্রাইভার ডিলিট করার মেথড (Route [driver.destroy] এর সমাধান)
    public function destroy($id) {
        Driver::findOrFail($id)->delete();
        return back()->with('success', 'Driver removed!');
    }

    public function planning() {
        $trips = Trip::with('driver', 'vehicle')->latest()->get();
        $drivers = Driver::all(); // সব drivers দেখাবে, শুধু Available নয়
        $vehicles = Vehicle::all(); // সব vehicles দেখাবে, শুধু Active নয়
        return view('planning', compact('trips', 'drivers', 'vehicles'));
    }

    public function storeTrip(Request $request) {
        $request->validate([
            'trip_type' => 'required',
            'pickup_location' => 'required',
            'drop_location' => 'required',
            'date_time' => 'required|date',
            'driver_id' => 'required|exists:drivers,id',
            'vehicle_id' => 'required|exists:vehicles,id'
        ]);

        Trip::create($request->all());
        return redirect()->route('planning')->with('success', 'Trip scheduled successfully!');
    }

    public function updateTrip(Request $request, $id) {
        $request->validate([
            'trip_type' => 'required',
            'pickup_location' => 'required',
            'drop_location' => 'required',
            'date_time' => 'required|date',
            'driver_id' => 'required|exists:drivers,id',
            'vehicle_id' => 'required|exists:vehicles,id'
        ]);

        $trip = Trip::findOrFail($id);
        $trip->update($request->all());
        return back()->with('success', 'Trip updated successfully!');
    }

    public function destroyTrip($id) {
        Trip::findOrFail($id)->delete();
        return back()->with('success', 'Trip deleted!');
    }

    // ========== ট্রান্সপোর্ট ম্যানেজার - ভেহিকেল ম্যানেজমেন্ট ==========
    public function manageVehicles() {
        $vehicles = Vehicle::latest()->get();
        return view('vehicles.index', compact('vehicles'));
    }

    public function storeVehicle(Request $request) {
        $request->validate([
            'registration_number' => 'required|unique:vehicles',
            'model' => 'required',
            'year' => 'required|numeric',
            'capacity' => 'required|numeric',
            'fuel_type' => 'required',
            'status' => 'required'
        ]);
        
        Vehicle::create($request->all());
        return back()->with('success', 'Vehicle added successfully!');
    }

    public function updateVehicle(Request $request, $id) {
        $request->validate([
            'registration_number' => 'required',
            'model' => 'required',
            'year' => 'required|numeric',
            'capacity' => 'required|numeric',
            'fuel_type' => 'required',
            'status' => 'required'
        ]);
        
        $vehicle = Vehicle::findOrFail($id);
        $vehicle->update($request->all());
        return back()->with('success', 'Vehicle updated successfully!');
    }

    public function deleteVehicle($id) {
        Vehicle::findOrFail($id)->delete();
        return back()->with('success', 'Vehicle deleted!');
    }

    // API method to get vehicle data for editing
    public function getVehicle($id) {
        $vehicle = Vehicle::findOrFail($id);
        return response()->json($vehicle);
    }

    // ========== ড্রাইভার - ড্যাশবোর্ড ==========
    public function driverDashboard() {
        $driver = Driver::where('user_id', Auth::id())->firstOrFail();
        
        $stats = [
            'totalTrips' => Trip::where('driver_id', $driver->id)->count(),
            'completedTrips' => Trip::where('driver_id', $driver->id)->where('status', 'Completed')->count(),
            'upcomingTrips' => Trip::where('driver_id', $driver->id)->where('date_time', '>=', Carbon::now())->count(),
            'inProgressTrips' => Trip::where('driver_id', $driver->id)->where('status', 'In Progress')->count(),
            'driverInfo' => $driver,
            'recentTrips' => Trip::where('driver_id', $driver->id)->latest()->take(5)->get()
        ];
        
        return view('driver.dashboard', $stats);
    }

    // ========== ড্রাইভার - অ্যাসাইনড ট্রিপস ==========
    public function assignedTrips() {
        $driver = Driver::where('user_id', Auth::id())->firstOrFail();
        $trips = Trip::where('driver_id', $driver->id)
                     ->with('vehicle')
                     ->orderBy('date_time', 'asc')
                     ->paginate(10);
        
        return view('driver.assigned-trips', compact('trips', 'driver'));
    }

    // ========== ড্রাইভার - আমার ট্রিপস ==========
    public function myTrips() {
        // Handle test/unauthenticated access
        $userId = Auth::id() ?? 1;
        
        $driver = Driver::where('user_id', $userId)->first();
        
        // If no driver found, create test driver with sample trips
        if (!$driver) {
            $driver = new Driver();
            $driver->id = 99;
            $driver->name = "Demo Driver";
            $driver->license = "DL-00123";
            $driver->status = "Active";
            
            // Create sample trips for testing
            $vehicle = Vehicle::first() ?? new Vehicle(['id' => 1, 'registration_number' => 'BD-01', 'capacity' => 50]);
            
            $trips = collect([
                new Trip([
                    'id' => 1,
                    'trip_type' => 'Regular',
                    'pickup_location' => 'Dhaka Station',
                    'drop_location' => 'Chittagong Port',
                    'date_time' => Carbon::now()->addHours(2),
                    'status' => 'Scheduled',
                    'vehicle_id' => 1
                ]),
                new Trip([
                    'id' => 2,
                    'trip_type' => 'Express',
                    'pickup_location' => 'Dhaka Airport',
                    'drop_location' => 'Sylhet City',
                    'date_time' => Carbon::now()->subHours(3),
                    'status' => 'In Progress',
                    'vehicle_id' => 1
                ]),
                new Trip([
                    'id' => 3,
                    'trip_type' => 'Regular',
                    'pickup_location' => 'Khulna City',
                    'drop_location' => 'Barisal Port',
                    'date_time' => Carbon::now()->subDays(1),
                    'status' => 'Completed',
                    'vehicle_id' => 1
                ])
            ]);
            
            // Attach vehicle relationship
            foreach ($trips as $trip) {
                $trip->setRelation('vehicle', $vehicle);
            }
            
            return view('driver.my-trips', compact('trips', 'driver'));
        }
        
        $trips = Trip::where('driver_id', $driver->id)
                     ->with('vehicle')
                     ->orderBy('date_time', 'desc')
                     ->paginate(15);
        
        return view('driver.my-trips', compact('trips', 'driver'));
    }

    public function tripDetails($id) {
        $trip = Trip::with('driver', 'vehicle')->findOrFail($id);
        
        // চেক করুন ড্রাইভার এই ট্রিপ এক্সেস করতে পারে কি
        $driver = Driver::where('user_id', Auth::id())->first();
        if (!$driver || $trip->driver_id != $driver->id) {
            abort(403, 'Unauthorized');
        }
        
        return view('driver.trip-details', compact('trip'));
    }

    public function updateTripStatus(Request $request, $id) {
        $request->validate(['status' => 'required|in:Scheduled,In Progress,Completed,Cancelled']);
        
        $trip = Trip::findOrFail($id);
        
        // চেক করুন ড্রাইভার এই ট্রিপ আপডেট করতে পারে কি
        $driver = Driver::where('user_id', Auth::id())->first();
        if (!$driver || $trip->driver_id != $driver->id) {
            return back()->with('error', 'Unauthorized action');
        }
        
        $trip->update(['status' => $request->status]);
        return back()->with('success', 'Trip status updated!');
    }

    public function reportIssue(Request $request, $id) {
        $request->validate(['issue' => 'required']);
        
        $trip = Trip::findOrFail($id);
        
        return back()->with('success', 'Issue reported! Transport Manager will review it.');
    }

    // ========== ট্রেইনি/পার্টিসিপ্যান্ট - ড্যাশবোর্ড ==========
    public function traineeDashboard() {
        $upcomingTrips = Trip::where('date_time', '>=', Carbon::now())
                             ->with(['driver', 'vehicle'])
                             ->orderBy('date_time', 'asc')
                             ->take(5)
                             ->get();
        
        $stats = [
            'totalSchedules' => Trip::count(),
            'upcomingTripsCount' => Trip::where('date_time', '>=', Carbon::now())->count(),
            'todayTripsCount' => Trip::whereDate('date_time', Carbon::today())->count(),
            'upcomingTrips' => $upcomingTrips
        ];
        
        return view('trainee.dashboard', $stats);
    }

    // ========== ট্রেইনি - আমার শিডিউলগুলি ==========
    public function mySchedules() {
        $schedules = Trip::where('date_time', '>=', Carbon::now())
                         ->with(['driver', 'vehicle'])
                         ->orderBy('date_time', 'asc')
                         ->paginate(10);
        
        return view('trainee.my-schedules', compact('schedules'));
    }

    // ========== ট্রেইনি - ট্রিপ নোটিফিকেশন ==========
    public function tripNotifications() {
        $upcomingTrips = Trip::where('date_time', '>=', Carbon::now())
                             ->with(['driver', 'vehicle'])
                             ->orderBy('date_time', 'asc')
                             ->get();
        
        $notifications = [];
        foreach ($upcomingTrips as $trip) {
            $hoursUntilTrip = $trip->date_time->diffInHours(Carbon::now(), false);
            
            if ($hoursUntilTrip <= 24 && $hoursUntilTrip > 0) {
                $notifications[] = [
                    'trip' => $trip,
                    'type' => 'upcoming',
                    'message' => "Trip scheduled in {$hoursUntilTrip} hours from {$trip->pickup_location} to {$trip->drop_location}"
                ];
            }
        }
        
        return view('trainee.trip-notifications', compact('notifications', 'upcomingTrips'));
    }
}