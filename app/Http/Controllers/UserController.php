<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Booth;
use App\Models\Exhibitor;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\EventOrganizer;
use App\Models\EventManagement;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Models\EventOrganizerStaff;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;
use Spatie\Permission\Models\Permission;
use Illuminate\Validation\Rules\Password;
use app\Http\Controllers\Auth\RegisteredUserController;


class UserController extends Controller
{

    public function index()
    {

        $users = User::all();

        return view('user.index', compact('users'));
    }

    public function create(User $users, Role $roles)
    {

        $roles = Role::firstOrCreate(['name' => 'Event Organizer'
    ]);

        $users = User::find( $roles->id);

        if ($users) {
            $users->givePermissionTo('edit_eventorganizer');
            // $users->assignRole("Sales");
         }

        $roles = Role::pluck('name', 'name')->all();
        $users = User::all();
        return view('user.create',['roles' => $roles, 'users' => $users])->with('hello', 'User Successfully added Role');



    }

    public function create_eventorganizer($user_id)
    {
        // $eventorganizer = EventOrganizer::all();
        // $user = User::find($user_id);
        $user = User::find(1);
        $role = Role::findByName('Super Admin');

        $user->assignRole($role);
        return view('eventorganizer.index', compact('eventorganizer', 'user'));
    }

    // multiple functions for creating a user, eventorganizerstaff and assign role to user
    public function store(Request $request,$user_id,$eventorganizer_id)
    {

       // Validate the incoming request data


       $user = User::find($user_id);
       $eventorganizer = EventOrganizer::find($eventorganizer_id);



    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|max:255|unique:users,email',
        'contact_number' => 'required|string|max:255',
        'company_name' => 'required|string|max:255',
        'eventorganizer_id' => 'required|integer',
        'user_id' => 'required|integer',
    //
    //     // 'password' => ['required',Password::defaults()],
    ]);


    // Create the user
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'company_name' => $request->company_name,
        'contact_number' => $request->contact_number,
        'password' => Hash::make($request->password),



    ]);


        EventOrganizerStaff::create([
        'eventorganizer_id' => $request->eventorganizer_id,
        'user_id' => $user->id,
        'name' => $request->name,
        'company_name' => $request->company_name,
        'contact_number' => $request->contact_number,
        'email' => $request->email,
        'password'=> Hash::make($request->password),


    ]);




    // Assign roles to the user

    $user->assignRole( $request->role );


    $user->syncRoles( $request->role );
    // Redirect with a success message
    return redirect()->route('eventorganizer.show', [$request->eventorganizer_id])->with('hello','Data successfully added');







    }

    public function exhibitor_store(Request $request)
    {
       // Validate the incoming request data
    $data = $request->validate([
        'name' => 'required |string |max:20',
        'company_name' => 'required | string | max:50',
        'contact_number' => 'required | string | max:20',
        'email' => 'required | string | email | max:50 | lowercase',
        'gender' => 'required | not_in:0',
        'boothno' => 'nullable',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'company_name' => $request->company_name,
        'contact_number' => $request->contact_number,
        'password' => Hash::make($request->password),
    ]);

    $exhibitor = new Exhibitor;

    $exhibitor->eventmanagement_id = $request->eventmanagement_id;
    $exhibitor->user_id = $user->id;
    $exhibitor->name = $request->name;
    $exhibitor->company_name = $request->company_name;
    $exhibitor->contact_number = $request->contact_number;
    $exhibitor->email = $request->email;
    $exhibitor->gender = $request->gender;
    $exhibitor->password = Hash::make($request->password);

    $exhibitor->save();

    //!--function for multiple saving
    $booths = Booth::whereIn('id', $request->boothno)->update(['exhibitor_id' => $exhibitor->id]);

    // Assign roles to the user
    $user->assignRole( $request->role );
    $user->syncRoles( $request->role );

    return redirect()->route('eventmanagement.show', [$request->eventmanagement_id])->with('status', 'Exhibitor Successfully added');

    }

    public function show()
    {




    }

    public function edit()

    {





    }

    public function update()
    {




    }

    public function destroy(User $user, EventOrganizerStaff $eventorganizerstaff,$user_id)
    {

        if (!$eventorganizerstaff) {
            return redirect()->back()->with('success', 'Event Organizer Staff not found.');
        }

        if (!$user) {
            return redirect()->back()->with('success', 'User  not found.');
        }

        // Attempt to delete the user
        if (!$user->delete()) {
            return redirect()->back()->with('success', 'Failed to delete User.');
        }


        // Attempt to delete the event organizer staff
        if (!$eventorganizerstaff->delete()) {
            return redirect()->back()->with('success', 'Failed to delete Event Organizer Staff.');
        }

        // Redirect with a success message
        return redirect()->route('eventorganizer.show', [$eventorganizerstaff->eventorganizer_id])
                         ->with('success', 'Data successfully deleted');



    }

    public function assign_roles($userID)
    {

        $roles = Role::all();
        $permissions = Permission::get();
        $user = User::findOrFail($userID);
        // $userRole = DB::table('model_has_roles')
        //                             ->where('model_has_roles.role_id', $users->id)
        //                             ->pluck('model_has_roles.model_id', 'model_has_roles.model_id')
        //                             ->all();




        return view('user.assign-role', [
            'user' => $user,
            'roles' => $roles
        ]);


    }

    // This is where you can assingn and update a User to a Role
    public function updateRoles(Request $request, $userID)
    {

         $request->validate([
            'role' => 'required'
         ]);

         $user = User::findOrFail($userID);

         $user->assignRole($request->role);
         $user->syncRoles($request->role);

         return redirect()->back()->with('success', 'user successfully assign to role');

        }

        public function assign_roles_for_eventorganizerstaff (Request $request, $eventorganizerstaff_id)
    {

        $roles = Role::all();

        $user = User::findOrFail($eventorganizerstaff_id);

        $user->assignRole( $request->role );

        $user->assignRole( $request->role );






        $eventorganizer = EventOrganizer::find($eventorganizerstaff_id);
        $eventorganizerstaff = EventorganizerStaff::where('eventorganizer_id', $eventorganizer->id)->get();

        return view ('eventorganizerstaff.create', compact('eventorganizer', 'roles', 'user'));
    }

    public function assign_roles_for_exhibitor (Request $request, $event_id)
    {

        $roles = Role::all();
        $booths = Booth::all();
        $eventmanagement = EventManagement::find($event_id);

        $user = User::findOrFail($event_id);

        $user->assignRole( $request->role );

        $user->assignRole( $request->role );

        // $exhibitor = Exhibitor::find($eventorganizerstaff_id);
        $exhibitor = Exhibitor::where('eventmanagement_id', $eventmanagement->id)->get();

        return view ('exhibitor.create', compact( 'roles', 'user', 'eventmanagement', 'exhibitor', 'booths'));
    }

    public function add_roles_for_eventorganizerstaff ($eventorganizerstaff_id, Request $request)
    {

        $data = $request->validate([
            'name' => ['required', 'string', 'max:20'],
            'company_name' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:20'],
            'gender' => ['required', 'string', 'max:20', 'not_in:0'],
            'email' => ['required', 'string', 'email', 'max:255', 'not_in:0'], // Changed max to 255
            'role' => ['required', 'string'], // Ensure role is validated
        ]);

        // Create a new EventOrganizerStaff
        $eventorgstaff = new EventOrganizerStaff;
        $eventorgstaff->eventorganizer_id = $eventorganizerstaff_id; // Use the passed ID
        $eventorgstaff->name = $data['name'];
        $eventorgstaff->company_name = $data['company_name'];
        $eventorgstaff->contact_number = $data['contact_number'];
        $eventorgstaff->gender = $data['gender'];
        $eventorgstaff->email = $data['email'];
        $eventorgstaff->save();

        // Find the user
        $user = User::findOrFail($eventorganizerstaff_id); // Ensure this is the correct ID

        // Check if the role exists
        $role = Role::findByName($request->role); // Use findByName to get the role

        if ($role) {
            // Assign the role to the user
            $user->assignRole($role);
        } else {
            return redirect()->back()->withErrors(['role' => 'Role does not exist.']);
        }

        // Redirect with success message
        return view('user.assign-role-for-eventorganizerstaff', [
            'role' => $role,
            'user' => $user
        ]);

    }


}

