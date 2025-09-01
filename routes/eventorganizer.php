<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventOrganizerController;
use App\Models\EventOrganizer;
use App\Http\Controllers\EventOrganizerStaffController;
use App\Http\Controllers\UserController;
use App\Models\User;
use App\Http\Controllers\PermissionController;



// Route::get('eventorganizerstaff.create/eventorganizerstaff{id}', [EventOrganizerStaffController::class, 'create'])->name('eventorganizerstaff.create');
// Route::post('eventorganizerstaff/eventorganizerstaff{id}', [EventOrganizerStaffController::class, 'store'])->name('eventorganizerstaff.store');

// Only Admin,Super Admin and Event Organizer can Access this route
Route::group(['middleware' => ['role:Admin|Super Admin|Event Organizer']], function () {
Route::resource('eventorganizer', EventOrganizerController::class);
// ->middleware('role:Admin|super_admin|event_organizer');
Route::get('eventorganizer/create/{user_id}', [EventOrganizerController::class, 'create_eventorganizer'])->name('create_eventorganizer');

Route::resource('user', UserController::class);


// Route::post('user.create', [EventOrganizerController::class, 'create'])->name('eventorganizer.create');

// Route::post('user/user{id}', [UserController::class, 'create'])->name('create');
// Route::group(['middleware' => 'auth'], function () {
//     Route::resource('eventorganizer',
//     \App\Http\Controllers\EventOrganizerController::class);
Route::middleware(['auth'])->group(function () {
    Route::resource('eventorganizer', EventOrganizerController::class);
});

});














?>
