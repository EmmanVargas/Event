<?php

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\Route;
use App\Http\Requests\Request;

use App\Http\Controllers\PermissionController;

Route::group(['middleware' => ['role:Admin|Super Admin']], function () {
Route::resource('permission', PermissionController::class);

// Route::get('permission/create/{user_id}', [PermissionController::class, 'create_permission'])->name('create_permission');
Route::get('permission/{permissionId}/give-role', [PermissionController::class, 'addRole'])
->middleware('permission:add/edit_permission');


});
