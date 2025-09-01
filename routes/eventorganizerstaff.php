<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventOrganizerStaffController;
use App\Models\EventOrganizerStaff;
use App\Http\Controllers\UserController;
use App\Models\EventOrganizer;

Route::group(['middleware' => ['role:Admin|Super Admin']], function () {
Route::resource('eventorganizerstaff', EventOrganizerStaffController::class);

Route::get('eventorganizerstaff/create/{eventorganizer_id}', [EventOrganizerStaffController::class, 'add_eventorganizerstaff'])->name('add_eventorganizerstaff');

Route::get('user/{eventorganizer_id}/assign-role-for-eventorganizerstaff', [UserController::class, 'assign_roles_for_eventorganizerstaff'])
->name('assign_roles');

Route::post('user/{eventorganizer_id}/assign-role-for-eventorganizerstaff/{user_id}', [UserController::class, 'store'])
->name('assign_roles');

Route::delete('eventorganizerstaff/{eventorganizerstaff_id}', [EventOrganizerStaffController::class, 'destroy'])->name('eventorganizerstaff.destroy');

// Route::get('eventorganizerstaff/{user_id}', [UserController::class, 'store_user'])->name('store_user');
// Route::get('user/{eventorganizer_id}/assign-role-for-eventorganizerstaff', [UserController::class, 'store'])
// ->name('store');

});

?>
