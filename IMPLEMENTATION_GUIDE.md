# Transportation Management System - Implementation Guide

## 📋 Project Overview

A comprehensive Transportation Management System for the National Institute of Youth Development (NIYD) with three distinct user roles: **Transport Manager**, **Driver**, and **Trainee/Participant**.

---

## 🎯 Three User Roles & Their Features

### 1. **Transport Manager** (Role: 1)
**Role ID**: 1

#### Dashboard Features:
- **Overview Stats**: Total vehicles, active trips, available drivers
- **Quick Access**: Recent trips, fleet status

#### Vehicle Management
- Route: `/vehicles`
- Features:
  - Add new vehicles
  - Edit vehicle details (registration, model, capacity, fuel type)
  - Track insurance and license expiry
  - Monitor maintenance schedules
  - View vehicle status (Active/Maintenance/Inactive)

#### Driver Management
- Route: `/driver`
- Features:
  - Add driver profiles
  - Update driver information (name, license, contact)
  - Track driver licensing and expiry
  - Manage driver availability
  - Upload driver photos

#### Trip Planning & Scheduling
- Route: `/planning`
- Features:
  - Create and schedule new trips
  - Assign drivers to trips
  - Assign vehicles to trips
  - Set pickup and drop-off locations
  - Manage trip status

#### Analytics & Reporting
- Route: `/reports`
- Features:
  - Trip history reports with driver and vehicle details
  - Driver performance tracking
  - Vehicle usage analytics
  - Cost analysis (fuel consumption, maintenance)
  - Exportable reports

#### Sidebar Navigation:
```
Main Menu
 ├─ Overview
 └─ Management
    ├─ Manage Vehicles
    ├─ Trip Planning
    ├─ Driver Profiles
    └─ Analytics & Reports
```

---

### 2. **Driver** (Role: 2)
**Role ID**: 2

#### Dashboard Features:
- Total trips statistics
- Completed trips count
- Upcoming trips preview
- In-progress trips indicator
- Driver profile information
- Recent trip history

#### Assigned Trips Management
- Route: `/assigned-trips`
- Features:
  - View all assigned trips
  - Filter trips by status
  - See route details (pickup/drop locations)
  - View scheduled date and time
  - See assigned vehicle information
  - Update trip status (Scheduled → In Progress → Completed)

#### Trip Details & Navigation
- Route: `/trip/{id}/details`
- Features:
  - Full trip information
  - Vehicle details
  - Route guidance
  - Report issues or concerns
  - Update trip status in real-time

#### Real-time Tracking
- Route: `/live-tracking`
- Features:
  - GPS-based vehicle location tracking
  - Live trip status updates
  - Navigation assistance

#### Features:
- Update trip status (Scheduled, In Progress, Completed, Cancelled)
- Report issues or concerns
- View vehicle information for assigned trips
- Real-time tracking while on trip

#### Sidebar Navigation:
```
Main Menu
 ├─ Overview
 └─ Driver Services
    ├─ My Trips
    └─ Live Tracking
```

---

### 3. **Trainee/Participant** (Role: 3)
**Role ID**: 3

#### Dashboard Features:
- Today's trip count
- Upcoming trips (next 7 days)
- Total available schedules
- Quick links to schedules and notifications

#### View Schedules
- Route: `/my-schedules`
- Features:
  - View all assigned transportation schedules
  - Filter by date or location
  - See vehicle and driver information
  - Trip status tracking
  - Pickup and drop-off locations

#### Trip Notifications
- Route: `/trip-notifications`
- Features:
  - Real-time trip reminders (24 hours before)
  - Upcoming trips notification
  - Trip delay/update alerts
  - Important transportation information

#### Bus Schedule
- Route: `/vehicle` or `/bus-schedule`
- Features:
  - View today's bus schedule
  - See all available transportation options
  - Driver and vehicle information
  - Trip timing

#### Sidebar Navigation:
```
Main Menu
 ├─ Overview
 └─ Student Services
    ├─ Live Bus Tracking
    └─ Bus Schedule
```

---

## 🔄 Role-Based Access Control

### Route Protection
All routes are protected by the role middleware. Example:
```php
Route::middleware(['role:1'])->group(function() {
    // Only Transport Manager can access
});

Route::middleware(['role:2'])->group(function() {
    // Only Driver can access
});

Route::middleware(['role:3'])->group(function() {
    // Only Trainee/Student can access
});
```

### Database Roles
- **1** = Transport Manager
- **2** = Driver
- **3** = Trainee/Student

---

## 📊 Database Schema

### Models & Relationships

**User**
```php
- id
- name
- email
- password
- role (1, 2, or 3)
- created_at
```
**Relationships**: hasMany(Driver)

**Driver**
```php
- id
- user_id (foreign key to User)
- name
- email
- phone
- license
- license_expiry
- status (Available, Unavailable, On Leave)
- image
- created_at
```
**Relationships**: 
- belongsTo(User)
- hasMany(Trip)

**Vehicle**
```php
- id
- registration_number (unique)
- model
- year
- capacity
- fuel_type (Diesel, Petrol, CNG, Electric)
- mileage
- status (Active, Maintenance, Inactive)
- insurance_expiry
- license_expiry
- last_maintenance
- created_at
```
**Relationships**: hasMany(Trip)

**Trip**
```php
- id
- trip_type
- pickup_location
- drop_location
- date_time
- passenger_count
- driver_id (foreign key to Driver)
- vehicle_id (foreign key to Vehicle)
- status (Scheduled, In Progress, Completed, Cancelled)
- created_at
```
**Relationships**:
- belongsTo(Driver)
- belongsTo(Vehicle)

---

## 🚀 Getting Started

### 1. Run Migrations
```bash
php artisan migrate
```

### 2. Create Test Users
```bash
php artisan tinker
```

```php
// Create Manager
User::create([
    'name' => 'Transport Manager',
    'email' => 'manager@niyd.edu.bd',
    'password' => bcrypt('password'),
    'role' => 1
]);

// Create Driver
User::create([
    'name' => 'Bus Driver',
    'email' => 'driver@niyd.edu.bd',
    'password' => bcrypt('password'),
    'role' => 2
]);

// Create Trainee
User::create([
    'name' => 'Trainee Student',
    'email' => 'trainee@niyd.edu.bd',
    'password' => bcrypt('password'),
    'role' => 3
]);
```

### 3. Login & Test

Visit `http://localhost:8000/` and login with test credentials:

| Role | Email | Password |
|------|-------|----------|
| Manager | manager@niyd.edu.bd | password |
| Driver | driver@niyd.edu.bd | password |
| Trainee | trainee@niyd.edu.bd | password |

---

## 📁 File Structure

```
app/
├── Models/
│   ├── User.php
│   ├── Driver.php
│   ├── Vehicle.php
│   └── Trip.php
├── Http/
│   ├── Controllers/
│   │   └── DashboardController.php
│   └── Middleware/
│       └── RoleMiddleware.php
│
resources/views/
├── layouts/app.blade.php
├── driver/
│   ├── dashboard.blade.php
│   ├── assigned-trips.blade.php
│   └── trip-details.blade.php
├── trainee/
│   ├── dashboard.blade.php
│   ├── my-schedules.blade.php
│   └── trip-notifications.blade.php
├── vehicles/
│   └── index.blade.php
├── dashboard.blade.php
├── drivers.blade.php
├── planning.blade.php
├── reports.blade.php
├── bus-schedule.blade.php
├── live-tracking.blade.php
└── login.blade.php
```

---

## 🔑 Key Features Implemented

### Dashboard Customization
✅ Role-specific dashboards showing relevant data
✅ Real-time statistics and updates
✅ Quick access to frequently used features

### Vehicle Management
✅ Complete vehicle profiles
✅ Insurance and license tracking
✅ Maintenance schedule management
✅ Fleet status monitoring

### Driver Management
✅ Driver profiles and credentials
✅ Availability tracking
✅ Assignment management
✅ Performance monitoring

### Trip Management
✅ Trip scheduling and planning
✅ Route optimization
✅ Real-time status tracking
✅ Driver and vehicle assignment

### Reporting & Analytics
✅ Trip history with filters
✅ Driver performance metrics
✅ Vehicle usage reports
✅ Cost analysis

### Real-time Features
✅ GPS-based tracking
✅ Live trip status updates
✅ Automated notifications

---

## 🛠️ Customization Guide

### Adding New Fields to Driver
Edit `app/Models/Driver.php` and add to `$fillable`:
```php
'new_field' => 'required'
```

### Creating New View
Follow the existing view structure in `resources/views/`:
```blade
@extends('layouts.app')

@section('content')
    <!-- Your content here -->
@endsection
```

### Adding New Controller Method
Add method to `DashboardController`:
```php
public function newMethod() {
    // Your logic here
    return view('view-name', compact('data'));
}
```

---

## 📱 Responsive Design

All views are built with Tailwind CSS and are fully responsive:
- Mobile (mobile-first design)
- Tablet
- Desktop
- Large screens

---

## 🔒 Security Features

✅ Role-based middleware protection
✅ Password hashing with bcrypt
✅ CSRF token protection
✅ Authorization checks for driver-specific data
✅ Soft migrations with foreign key constraints

---

## 🎨 UI/UX Features

✅ Clean, modern interface with Tailwind CSS
✅ Font Awesome icons for visual clarity
✅ Interactive modals for forms
✅ Smooth transitions and hover effects
✅ Color-coded status indicators
✅ Sidebar navigation with role-based menu items
✅ Search and filter functionality
✅ Pagination for large datasets

---

## 📞 Support & Next Steps

### To Further Enhance:

1. **Email Notifications**: Send automated emails for trip updates
2. **SMS Alerts**: Add SMS notifications using Twilio
3. **Push Notifications**: Real-time browser/mobile push
4. **Payment Integration**: Add payment tracking
5. **Document Upload**: Store licenses, insurance docs
6. **Analytics Dashboard**: Advanced reporting with charts
7. **API Development**: Create REST API for mobile apps
8. **Multi-language Support**: Add Bengali/English toggle
9. **Audit Logging**: Track all system changes
10. **Mobile App**: React Native or Flutter app

---

## 🔗 Quick Links

- **Dashboard**: `/dashboard`
- **Vehicle Management**: `/vehicles`
- **Driver Management**: `/driver`
- **Trip Planning**: `/planning`
- **Reports**: `/reports`
- **Driver Dashboard**: `/driver-dashboard`
- **My Trips**: `/assigned-trips`
- **My Schedules**: `/my-schedules`
- **Notifications**: `/trip-notifications`

---

## 📝 Notes

- All migrations include proper rollback procedures
- Views include error handling and empty states
- Forms include validation and error messages
- Responsive design for all screen sizes
- Proper relationship setup for all models
- RESTful routing conventions followed

---

**Last Updated**: February 15, 2026
**Status**: ✅ Core Implementation Complete
**Version**: 1.0
