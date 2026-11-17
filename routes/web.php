<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicineSearchController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::post('/medicine-searches', [
        MedicineSearchController::class,
        'store'
    ])->name('medicine-searches.store');
});

// Feature 4: Pharmacy Route Finder
Route::get('/pharmacies/route', function () {
    return view('pharmacy-route-demo');
})->name('pharmacy-route');