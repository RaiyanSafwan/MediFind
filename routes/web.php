<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MultiMedicineFinderController;

Route::get('/', function () {
    return redirect()->route('module1.finder');
});

Route::get('/module1/finder', [MultiMedicineFinderController::class, 'index'])->name('module1.finder');
Route::post('/module1/finder', [MultiMedicineFinderController::class, 'search'])->name('module1.finder.search');