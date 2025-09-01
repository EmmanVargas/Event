<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Auth\Access\Gate;
use Illuminate\Routing\Controller;
use Spatie\Permission\Models\Role;
use Illuminate\Http\RedirectResponse;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\RolePermission;


class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:add/edit_permission', ['only'=> ['destroy','update']]);
        $this->middleware('permission:edit_role', ['only'=> ['update']]);
        $this->middleware('role:Admin|Super Admin', ['only'=> ['show','index']]);
    }


    public function index()

    {

        $permissions = Permission::all();
        $roles = Role::all();
        return view("permission.index", compact("permissions","roles"));



    }

    public function create()
    {

        $permissions = Permission::all();
        $roles = Role::all();
        return view("permission.create", compact("permissions"));





    }
    public function create_permission($user_id)
    {

        $users = User::find($user_id);

        // $users = User::where('user_id', $user->id)->get();

        return view('permission.create', compact('users'));
    }

    public function store(Request $request)
        {

            $request->validate([

                'name' => ['required', 'string', 'unique:roles,name']
           ]);

            Permission::create([
                'name' => $request->name
            ]);


           return redirect('permission')->with('success','Permission Successfully Created');

        }

        public function edit(Permission $permission)

        {
            return view('permission.edit', compact('permission'));




        }

        public function update(Request $request, Permission $permission)

        {

            $request->validate([

                'name' => ['required', 'string', 'unique:roles,name']
           ]);

            $permission->update([
                'name' => $request->name
            ]);

            return redirect('permission')->with('success','Data Successfully Edited');
        //     $request->validate([

        //         'name' => ['required', 'string', 'unique:roles,name']
        //    ]);

        //     $permission->updated([
        //         'name' => $request->name
        //     ]);

        //     return redirect('permission')->with('success','Data Successfully Edited');



        }


        public function destroy(Permission $permission, Role $role)
        {
            $permission->delete();

            return redirect('permission')->with('success','Data Deleted Successfully');

        }

        public function addRole($permissionId)
        {

            $roles = Role::get();
            $permission = Permission::findOrFail($permissionId);


            return view('permission.add-role', [
                'roles' => $roles,
                'permissions' => $permission
            ]);





        }




}
