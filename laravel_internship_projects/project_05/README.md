# Project 5: Appointment Booking System

## Overview
An appointment booking system that allows customers to schedule appointments with service providers. The system includes calendar integration, notifications, and resource management features.

## Features
- User authentication for both customers and service providers
- Real-time availability checking
- Calendar integration with Google Calendar
- Email/SMS notifications for appointments
- Multiple service types and pricing
- Resource allocation (rooms, equipment, staff)
- Recurring appointment scheduling
- Payment integration for bookings
- Appointment rescheduling and cancellation
- Staff scheduling management
- Reporting and analytics

## Technologies Used
- Laravel 10.x
- PHP 8.1+
- MySQL database
- Bootstrap 5 for frontend
- FullCalendar.js for calendar UI
- Laravel Notifications for emails/SMS
- Laravel Cashier for payments
- Google Calendar API integration

## Database Schema

### Users Table
```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('customer', 'provider', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Services Table
```sql
CREATE TABLE services (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    duration_minutes INT NOT NULL,
    price DECIMAL(10, 2),
    color VARCHAR(7) DEFAULT '#3498db',
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Providers Table
```sql
CREATE TABLE providers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    bio TEXT,
    specializations JSON,
    work_start_time TIME DEFAULT '09:00:00',
    work_end_time TIME DEFAULT '17:00:00',
    break_start_time TIME NULL,
    break_end_time TIME NULL,
    days_off JSON, -- array of day numbers (0=Sunday, 1=Monday, etc.)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Provider Services Pivot Table
```sql
CREATE TABLE provider_services (
    provider_id BIGINT UNSIGNED,
    service_id BIGINT UNSIGNED,
    PRIMARY KEY (provider_id, service_id),
    FOREIGN KEY (provider_id) REFERENCES providers(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);
```

### Resources Table
```sql
CREATE TABLE resources (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    type ENUM('room', 'equipment', 'vehicle') NOT NULL,
    description TEXT,
    capacity INT,
    status ENUM('available', 'maintenance', 'retired') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Appointments Table
```sql
CREATE TABLE appointments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id BIGINT UNSIGNED NOT NULL,
    provider_id BIGINT UNSIGNED NOT NULL,
    service_id BIGINT UNSIGNED NOT NULL,
    resource_id BIGINT UNSIGNED NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    start_datetime DATETIME NOT NULL,
    end_datetime DATETIME NOT NULL,
    status ENUM('scheduled', 'confirmed', 'completed', 'cancelled', 'no_show') DEFAULT 'scheduled',
    payment_status ENUM('pending', 'paid', 'refunded') DEFAULT 'pending',
    payment_amount DECIMAL(10, 2),
    notes TEXT,
    reminder_sent BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id),
    FOREIGN KEY (provider_id) REFERENCES providers(id),
    FOREIGN KEY (service_id) REFERENCES services(id),
    FOREIGN KEY (resource_id) REFERENCES resources(id)
);
```

### Availability Slots Table
```sql
CREATE TABLE availability_slots (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    provider_id BIGINT UNSIGNED NOT NULL,
    date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (provider_id) REFERENCES providers(id) ON DELETE CASCADE
);
```

### Recurring Appointments Table
```sql
CREATE TABLE recurring_appointments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    base_appointment_id BIGINT UNSIGNED NOT NULL,
    frequency ENUM('daily', 'weekly', 'monthly') NOT NULL,
    interval INT DEFAULT 1,
    end_date DATE,
    occurrences INT, -- Maximum number of occurrences
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (base_appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
);
```

## Models

### Appointment.php
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'customer_id',
        'provider_id',
        'service_id',
        'resource_id',
        'title',
        'description',
        'start_datetime',
        'end_datetime',
        'status',
        'payment_status',
        'payment_amount',
        'notes',
        'reminder_sent'
    ];

    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
        'payment_amount' => 'decimal:2',
        'reminder_sent' => 'boolean'
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }

    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('status', 'scheduled')
                    ->where('start_datetime', '>', now());
    }

    public function scopePast($query)
    {
        return $query->where('start_datetime', '<', now());
    }

    public function isOverlapping($otherAppointment)
    {
        return $this->start_datetime < $otherAppointment->end_datetime &&
               $this->end_datetime > $otherAppointment->start_datetime;
    }
}
```

### User.php (extends default Laravel User)
```php
<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function providerProfile()
    {
        return $this->hasOne(Provider::class, 'user_id');
    }

    public function appointmentsAsCustomer()
    {
        return $this->hasMany(Appointment::class, 'customer_id');
    }

    public function appointmentsAsProvider()
    {
        return $this->hasManyThrough(Appointment::class, Provider::class, 'user_id', 'provider_id');
    }
}
```

## Controllers

### AppointmentController.php
```php
<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\Provider;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointment::with(['customer', 'provider.user', 'service'])
                                  ->where('customer_id', Auth::id())
                                  ->orderBy('start_datetime', 'desc')
                                  ->paginate(10);

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $services = Service::where('active', true)->get();
        $providers = Provider::with('user')->get();
        $resources = Resource::where('status', 'available')->get();

        return view('appointments.create', compact('services', 'providers', 'resources'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'provider_id' => 'required|exists:providers,id',
            'start_datetime' => 'required|date|after:now',
            'notes' => 'nullable|string'
        ]);

        // Get service duration
        $service = Service::findOrFail($validated['service_id']);
        $endTime = Carbon::parse($validated['start_datetime'])->addMinutes($service->duration_minutes);

        // Check availability
        $conflictingAppointments = Appointment::where('provider_id', $validated['provider_id'])
                                              ->where(function($query) use ($validated, $endTime) {
                                                  $query->whereBetween('start_datetime', [$validated['start_datetime'], $endTime])
                                                        ->orWhereBetween('end_datetime', [$validated['start_datetime'], $endTime])
                                                        ->orWhere(function($q) use ($validated, $endTime) {
                                                            $q->where('start_datetime', '<=', $validated['start_datetime'])
                                                              ->where('end_datetime', '>=', $endTime);
                                                        });
                                              })
                                              ->count();

        if ($conflictingAppointments > 0) {
            return redirect()->back()
                            ->withErrors(['start_datetime' => 'The selected time slot is not available.'])
                            ->withInput();
        }

        $appointment = Appointment::create([
            'customer_id' => Auth::id(),
            'provider_id' => $validated['provider_id'],
            'service_id' => $validated['service_id'],
            'title' => $service->name,
            'description' => $service->description,
            'start_datetime' => $validated['start_datetime'],
            'end_datetime' => $endTime,
            'notes' => $validated['notes'],
            'payment_amount' => $service->price
        ]);

        // Send notification
        $appointment->customer->notify(new \App\Notifications\AppointmentCreatedNotification($appointment));

        return redirect()->route('appointments.index')->with('success', 'Appointment booked successfully!');
    }

    public function show(Appointment $appointment)
    {
        $this->authorize('view', $appointment);
        
        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $this->authorize('update', $appointment);
        
        $services = Service::where('active', true)->get();
        $providers = Provider::with('user')->get();
        $resources = Resource::where('status', 'available')->get();

        return view('appointments.edit', compact('appointment', 'services', 'providers', 'resources'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $this->authorize('update', $appointment);
        
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'provider_id' => 'required|exists:providers,id',
            'start_datetime' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        // Get service duration
        $service = Service::findOrFail($validated['service_id']);
        $endTime = Carbon::parse($validated['start_datetime'])->addMinutes($service->duration_minutes);

        // Check availability (excluding current appointment)
        $conflictingAppointments = Appointment::where('provider_id', $validated['provider_id'])
                                              ->where('id', '!=', $appointment->id)
                                              ->where(function($query) use ($validated, $endTime) {
                                                  $query->whereBetween('start_datetime', [$validated['start_datetime'], $endTime])
                                                        ->orWhereBetween('end_datetime', [$validated['start_datetime'], $endTime])
                                                        ->orWhere(function($q) use ($validated, $endTime) {
                                                            $q->where('start_datetime', '<=', $validated['start_datetime'])
                                                              ->where('end_datetime', '>=', $endTime);
                                                        });
                                              })
                                              ->count();

        if ($conflictingAppointments > 0) {
            return redirect()->back()
                            ->withErrors(['start_datetime' => 'The selected time slot is not available.'])
                            ->withInput();
        }

        $appointment->update([
            'provider_id' => $validated['provider_id'],
            'service_id' => $validated['service_id'],
            'title' => $service->name,
            'description' => $service->description,
            'start_datetime' => $validated['start_datetime'],
            'end_datetime' => $endTime,
            'notes' => $validated['notes'],
            'payment_amount' => $service->price
        ]);

        return redirect()->route('appointments.index')->with('success', 'Appointment updated successfully!');
    }

    public function destroy(Appointment $appointment)
    {
        $this->authorize('delete', $appointment);
        
        $appointment->delete();

        return redirect()->route('appointments.index')->with('success', 'Appointment cancelled successfully.');
    }

    public function getAvailableSlots(Request $request)
    {
        $providerId = $request->provider_id;
        $serviceId = $request->service_id;
        $date = $request->date;

        if (!$providerId || !$serviceId || !$date) {
            return response()->json(['slots' => []]);
        }

        $provider = Provider::findOrFail($providerId);
        $service = Service::findOrFail($serviceId);

        // Get work hours
        $workStart = Carbon::parse($provider->work_start_time);
        $workEnd = Carbon::parse($provider->work_end_time);
        
        // Check if provider works on this day
        $dayOfWeek = Carbon::parse($date)->dayOfWeek;
        $daysOff = json_decode($provider->days_off, true) ?: [];
        
        if (in_array($dayOfWeek, $daysOff)) {
            return response()->json(['slots' => []]);
        }

        // Generate available slots
        $availableSlots = [];
        $currentTime = clone $workStart;
        
        while ($currentTime->lt($workEnd)) {
            $slotEnd = clone $currentTime;
            $slotEnd->addMinutes($service->duration_minutes);
            
            // Skip if slot goes beyond work hours
            if ($slotEnd->gt($workEnd)) {
                break;
            }

            // Check if break time
            if ($provider->break_start_time && $provider->break_end_time) {
                $breakStart = Carbon::parse($provider->break_start_time);
                $breakEnd = Carbon::parse($provider->break_end_time);
                
                // If slot overlaps with break time, skip
                if (!($slotEnd->lte($breakStart) || $currentTime->gte($breakEnd))) {
                    $currentTime->addMinutes(15); // Add 15-minute increments
                    continue;
                }
            }

            // Check if slot is already booked
            $isBooked = Appointment::where('provider_id', $providerId)
                                  ->whereDate('start_datetime', $date)
                                  ->whereTime('start_datetime', '>=', $currentTime->format('H:i:s'))
                                  ->whereTime('start_datetime', '<', $slotEnd->format('H:i:s'))
                                  ->exists();

            if (!$isBooked) {
                $startDateTime = Carbon::parse($date . ' ' . $currentTime->format('H:i:s'));
                $endDateTime = Carbon::parse($date . ' ' . $slotEnd->format('H:i:s'));
                
                $availableSlots[] = [
                    'start' => $startDateTime->toISOString(),
                    'end' => $endDateTime->toISOString(),
                    'formatted' => $currentTime->format('h:i A') . ' - ' . $slotEnd->format('h:i A')
                ];
            }

            $currentTime->addMinutes(15); // Add 15-minute increments
        }

        return response()->json(['slots' => $availableSlots]);
    }
}
```

## Routes
In `routes/web.php`:
```php
Route::middleware(['auth'])->group(function () {
    // Appointment routes
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::get('/appointments/{appointment}/edit', [AppointmentController::class, 'edit'])->name('appointments.edit');
    Route::put('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');
    
    // AJAX route for available slots
    Route::get('/available-slots', [AppointmentController::class, 'getAvailableSlots'])->name('available.slots');
    
    // Provider dashboard
    Route::get('/provider/dashboard', [ProviderController::class, 'dashboard'])->name('provider.dashboard');
    
    // Service management (for providers/admins)
    Route::resource('services', ServiceController::class);
});
```

## Installation Instructions
1. Clone the repository
2. Run `composer install`
3. Copy `.env.example` to `.env` and configure database settings
4. Run `php artisan key:generate`
5. Configure Google Calendar API credentials in .env
6. Run `php artisan migrate --seed`
7. Run `npm install` and `npm run build`
8. Set up cron job for reminders: `* * * * * cd /path-to-your-project && php artisan schedule:run`
9. Start the server with `php artisan serve`

## Testing
Run the following command to execute tests:
```
php artisan test
```

## API Endpoints
- GET /api/appointments - Get user's appointments
- POST /api/appointments - Create a new appointment
- GET /api/appointments/{id} - Get a specific appointment
- PUT /api/appointments/{id} - Update an appointment
- DELETE /api/appointments/{id} - Cancel an appointment
- GET /api/available-slots - Get available time slots
- GET /api/providers - Get all service providers
- GET /api/services - Get all services