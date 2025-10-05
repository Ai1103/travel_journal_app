<?php

use App\Models\Trip;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\StayController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\WaypointController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'update'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

//ログイン後のページ
Route::middleware('auth')->group(function (){
    Route::resource('trips', TripController::class)->only(['index', 'show','create', 'store', 'edit', 'update', 'destroy']);

    Route::prefix('trips/{trip}')->middleware('auth')->group(function(){
        Route::resource('waypoints', WaypointController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('expenses', ExpenseController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('stays', StayController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('visits', VisitController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('photos', PhotoController::class)->only(['create', 'store', 'destroy']);

    });

});
