
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MultiMedicineFinderController;

// Homepage: Module 1
Route::get('/', function () {
    return redirect()->route('module1.finder');
});

// Module 1: Multi-Medicine Availability Finder
Route::get('/module1/finder', [
    MultiMedicineFinderController::class,
    'index'
])->name('module1.finder');

Route::post('/module1/finder', [
    MultiMedicineFinderController::class,
    'search'
])->name('module1.finder.search');

// Feature 4: Pharmacy Location and Route Finder
Route::get('/pharmacies/route', function () {
    return view('pharmacy-route-demo');
})->name('pharmacy-route');

// Module 2 Feature 4: Pharmacy Branch Map
Route::get('/pharmacies/map', function () {
    return view('pharmacy-map');
})->name('pharmacy-map');

// Feature 01: Inventory Alerts Dashboard
Route::view('/inventory-alerts', 'inventory-alerts')->name('inventory-alerts');
