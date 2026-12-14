<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MultiMedicineFinderController;
use App\Http\Controllers\MedicinePriceComparisonController;
use App\Http\Controllers\PharmacyAddressValidationController;
use App\Http\Controllers\MedicineCatalogController;
use App\Http\Controllers\PharmacyDirectoryController;
use App\Http\Controllers\MedicineAvailabilityController;
use App\Http\Controllers\StockFreshnessSettingsController;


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

// Module 2: Medicine Price & Availability Comparison
Route::get('/module2/price-comparison', [
    MedicinePriceComparisonController::class,
    'index'
])->name('module2.price-comparison');

// Module 3: Local Medicine Catalog Search, Intelligent Suggestions & RxNorm Lookup
Route::get('/module3/catalog', [
    MedicineCatalogController::class,
    'index'
])->name('module3.catalog');

// Pharmacy Map and Route
Route::get('/pharmacies/route', function () {
    return view('pharmacy-route-demo');
})->name('pharmacy-route');

Route::get('/pharmacies/map', function () {
    return view('pharmacy-map');
})->name('pharmacy-map');

// Module 3: Pharmacy Directory and Medicine Availability Filters
Route::get('/pharmacies', [
    PharmacyDirectoryController::class,
    'index'
])->name('directory.index');

Route::get('/pharmacies/{branch}', [
    PharmacyDirectoryController::class,
    'show'
])->whereNumber('branch')->name('directory.show');

Route::get('/medicines/availability', [
    MedicineAvailabilityController::class,
    'index'
])->name('availability.index');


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

    Route::middleware('role:customer')->get('/customer/dashboard', function () {
        return view('dashboard', ['role' => 'Customer']);
    })->name('customer.dashboard');



});


/*
|--------------------------------------------------------------------------
| Module 3 - Stock Freshness Settings (Admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {

    Route::get('/stock-freshness', [
        StockFreshnessSettingsController::class,
        'edit'
    ])->name('admin.stock-freshness.edit');

    Route::put('/stock-freshness', [
        StockFreshnessSettingsController::class,
        'update'
    ])->name('admin.stock-freshness.update');

});


Route::get('/favicon.ico', function () {
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><rect width="32" height="32" rx="8" fill="#0f6b4a"/><path fill="#ffffff" d="M14 8h4v6h6v4h-6v6h-4v-6H8v-4h6z"/></svg>';
    return response($svg, 200, ['Content-Type' => 'image/svg+xml']);
});
