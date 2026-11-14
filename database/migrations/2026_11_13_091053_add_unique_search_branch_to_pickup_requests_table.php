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