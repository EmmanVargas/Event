<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;


class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:delete_role', ['only'=> ['destroy','update']]);
        $this->middleware('permission:edit_role', ['only'=> ['update']]);
    }

    public function index()
    {
        $users = User::all();
        $roles = Role::all();

        return view("role.index", compact("roles","users"));
    }

    public function create()
    {
        $roles = Role::all();

        return view("role.create", compact("roles"));





    }

    public function store(Request $request)

    {
        $request->validate([

            'name' => ['required', 'string', 'unique:roles,name']
       ]);

        Role::create([
            'name' => $request->name
        ]);

        return redirect('role')->with('success','Data Successfully Edited');




    }

    public function edit(Role $role)

    {


        return view('role.edit', compact('role'));






    }

    public function update(Request $request, Role $role)

    {

        $request->validate([

            'name' => ['required', 'string', 'unique:roles,name']
       ]);

        $role->update([
            'name' => $request->name
        ]);

        return redirect('role')->with('success','Data Successfully Edited');




    }

    public function destroy(Role $role)

    {
        $role->delete();

        return redirect('role')->with('success','Data Deleted Successfully');



    }

    public function addPermision($RoleId)

    {

        $permissions = Permission::get();
        $role = Role::findOrFail($RoleId);
        $rolePermissions = DB::table('role_has_permissions')
                                    ->where('role_has_permissions.role_id', $role->id)
                                    ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
                                    ->all();


        return view('role.add-permission', [
            'role' => $role,
            'permissions' => $permissions,
            'rolePermissions' => $rolePermissions
        ]);




    }

    public function updatePermission(Request $request, $RoleId)

    {

        $request->validate([
            'permission' => 'required'

        ]);

        $role = Role::findOrFail($RoleId);
        $role->syncPermissions($request->permission);
        // $role->givePermissionTo($request->permission);

        return redirect()->back()->with('success', 'Permissions added to Role');
    }






}
