<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BloodController;
use App\Models\Blood;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard with blood summary
Route::get('/dashboard', function () {
    $totalRecords = Blood::count();
    $totalBags = Blood::sum('bags');
    $available = Blood::where('status', 'available')->sum('bags');
    $used = Blood::where('status', 'used')->sum('bags');
    $expired = Blood::where('status', 'expired')->sum('bags');
    
    return view('dashboard', compact('totalRecords', 'totalBags', 'available', 'used', 'expired'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::resource('blood', BloodController::class);
    Route::get('/report', [BloodController::class, 'report'])->name('report');
    Route::get('/report/pdf', [BloodController::class, 'pdf'])->name('report.pdf');
    Route::get('/report/excel', [BloodController::class, 'excel'])->name('report.excel');
});

require __DIR__.'/auth.php';