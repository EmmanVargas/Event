<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PermissionController;
use App\Models\User;
use App\Http\Controllers\EventOrganizerController;

// Only Admin and Super Admin can Access this route
Route::group(['middleware' => ['role:Admin|Super Admin']], function () {
    Route::resource('user', UserController::class);


Route::resource('role', RoleController::class);

Route::get('role/{RoleID}/give-permissions', [RoleController::class, 'addPermision']);
// ->middleware('permission:add/edit_role');;

Route::put('role/{RoleID}/give-permissions', [RoleController::class, 'updatePermission']);
// ->middleware('permission:add/edit_role');

Route::get('user/{userID}/assign-role', [UserController::class, 'assign_roles'])->name('assign_roles');

Route::put('user/{userID}/assign-role', [UserController::class, 'updateRoles'])->name('updateRoles');



});

// Route::get('/forbidden', function () {
//     return "You do not have permission to access this page.";
// });


















