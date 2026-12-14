
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MultiMedicineFinderController;
use App\Http\Controllers\PharmacyAddressValidationController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Authentication routes (kept for future integration)
Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Home
Route::get('/', function () {
    return redirect()->route('module1.finder');
});

// Module 1 - Multi-Medicine Finder
Route::get('/module1/finder', [
    MultiMedicineFinderController::class,
    'index'
])->name('module1.finder');

Route::post('/module1/finder', [
    MultiMedicineFinderController::class,
    'search'
])->name('module1.finder.search');

// Pharmacy Map and Route
Route::get('/pharmacies/route', function () {
    return view('pharmacy-route-demo');
})->name('pharmacy-route');

Route::get('/pharmacies/map', function () {
    return view('pharmacy-map');
})->name('pharmacy-map');


/*
|--------------------------------------------------------------------------
| Module 2 - Pharmacy Address Validation
|--------------------------------------------------------------------------
| Temporarily accessible without login for local development.
*/

Route::get('/staff/address-validation', [
    PharmacyAddressValidationController::class,
    'index',
])->name('staff.address-validation');

Route::post('/staff/address-validation/lookup', [
    PharmacyAddressValidationController::class,
    'lookup',
])->middleware('throttle:6,1')
  ->name('staff.address-validation.lookup');

Route::post('/staff/address-validation/save', [
    PharmacyAddressValidationController::class,
    'save',
])->middleware('throttle:20,1')
  ->name('staff.address-validation.save');


/*
|--------------------------------------------------------------------------
| Module 1 - Inventory Alerts
|--------------------------------------------------------------------------
| Temporarily public for local development and demonstration.
*/

Route::get('/inventory-alerts', function () {
    return view('inventory-alerts');
})->name('inventory-alerts');


// Module 3: Customer Availability and Pickup Requests

// Customer Dashboard
Route::get('/customer/dashboard', [\App\Http\Controllers\CustomerDashboardController::class, 'index'])
    ->name('customer.dashboard');

Route::get('/customer/availability-requests/create', [\App\Http\Controllers\CustomerDashboardController::class, 'createAvailabilityRequest'])
    ->name('customer.availability-requests.create');

Route::post('/customer/availability-requests', [\App\Http\Controllers\CustomerDashboardController::class, 'storeAvailabilityRequest'])
    ->middleware('throttle:10,1')
    ->name('customer.availability-requests.store');

Route::get('/customer/availability-requests', [\App\Http\Controllers\CustomerDashboardController::class, 'myAvailabilityRequests'])
    ->name('customer.availability-requests.index');

// Customer Pickup Requests
Route::get('/customer/pickup-requests/create', [\App\Http\Controllers\CustomerPickupRequestController::class, 'create'])
    ->name('customer.pickup-requests.create');

Route::post('/customer/pickup-requests', [\App\Http\Controllers\CustomerPickupRequestController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('customer.pickup-requests.store');

Route::get('/customer/pickup-requests', [\App\Http\Controllers\CustomerPickupRequestController::class, 'index'])
    ->name('customer.pickup-requests.index');

// Customer Notifications
Route::get('/customer/notifications', [\App\Http\Controllers\CustomerDashboardController::class, 'notificationsIndex'])
    ->name('customer.notifications.index');

Route::post('/customer/notifications/{id}/read', [\App\Http\Controllers\CustomerDashboardController::class, 'markNotificationRead'])
    ->whereNumber('id')
    ->middleware('throttle:30,1')
    ->name('customer.notifications.read');

// Staff Dashboard and Requests
Route::get('/staff/dashboard', [\App\Http\Controllers\Staff\StaffDashboardController::class, 'index'])
    ->name('staff.dashboard');

Route::get('/staff/inventory-search', [\App\Http\Controllers\Staff\InventorySearchController::class, 'index'])
    ->name('staff.inventory-search.index');

Route::get('/staff/availability-requests', [\App\Http\Controllers\Staff\AvailabilityRequestController::class, 'index'])
    ->name('staff.availability-requests.index');

Route::post('/staff/availability-requests/{id}/match', [\App\Http\Controllers\Staff\AvailabilityRequestController::class, 'match'])
    ->whereNumber('id')
    ->middleware('throttle:20,1')
    ->name('staff.availability-requests.match');

Route::get('/staff/notifications', [
    \App\Http\Controllers\Staff\StaffNotificationController::class,
    'index'
])->name('staff.notifications.index');

Route::post('/staff/notifications/{id}/read', [
    \App\Http\Controllers\Staff\StaffNotificationController::class,
    'markAsRead'
])->whereNumber('id')
    ->name('staff.notifications.read');

// Staff Pickup Request Management
Route::middleware(['auth', 'role:pharmacy_staff'])->group(function () {
    Route::get('/staff/pickup-requests', [\App\Http\Controllers\Staff\PickupRequestController::class, 'index'])
        ->name('staff.pickup-requests.index');

    Route::get('/staff/pickup-requests/{id}', [\App\Http\Controllers\Staff\PickupRequestController::class, 'show'])
        ->whereNumber('id')
        ->name('staff.pickup-requests.show');

    Route::post('/staff/pickup-requests/{id}/status', [\App\Http\Controllers\Staff\PickupRequestController::class, 'update'])
        ->whereNumber('id')
        ->middleware('throttle:20,1')
        ->name('staff.pickup-requests.update');
});
/*
|--------------------------------------------------------------------------
| Protected Dashboard Routes
|--------------------------------------------------------------------------
| Authentication will be fully integrated later.
*/

Route::middleware('auth')->group(function () {

    Route::middleware('role:admin')->get('/admin/dashboard', function () {
        return view('dashboard', ['role' => 'Admin']);
    })->name('admin.dashboard');

    Route::middleware('role:pharmacy_owner')->get('/owner/dashboard', function () {
        return view('dashboard', ['role' => 'Pharmacy Owner']);
    })->name('owner.dashboard');



});
