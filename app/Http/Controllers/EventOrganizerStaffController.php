<?php

namespace App\Http\Controllers;

use Log;
use Illuminate\Http\Request;
use App\Models\EventOrganizer;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Models\EventOrganizerStaff;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreEventOrganizerStaffRequest;
use App\Http\Requests\UpdateEventOrganizerStaffRequest;

class EventOrganizerStaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct()
    {
        $this->middleware("auth");

    }
    public function index()
    {
        $eventorganizerstaffs = EventOrganizerStaff::count();

        $eventorganizerstaffs = EventOrganizerStaff::where('eventorganizer_id', Auth::user()->id)->get();

        $eventorganizerstaffs = EventOrganizerStaff::all();

        return view('eventorganizerstaff.index')->with('eventorganizerstaffs', $eventorganizerstaffs);




    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(EventOrganizer $eventorganizer)
    {

        $eventorganizer = EventOrganizer::all();

        return view('eventorganizerstaff.create', compact('eventorganizer'));



    }
    // new function for multiple saving and delete function
    public function add_eventorganizerstaff(Request $request, $eventorganizer_id)
    {

        $roles = Role::all();

        $user = User::findOrFail($eventorganizer_id);







        $eventorganizer = EventOrganizer::find($eventorganizer_id);
        $eventorganizerstaff = EventorganizerStaff::where('eventorganizer_id', $eventorganizer->id)->get();

        return view ('eventorganizerstaff.create', compact('eventorganizer', 'roles', 'user'));

    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEventOrganizerStaffRequest $request , $eventorganizer_id, $eventorganizerstaff_id,$user_id)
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
        $eventorgstaff->eventorganizer_id = $eventorganizer_id;// Use the passed ID
        $eventorgstaff->user_id = $user_id;
        $eventorgstaff->name = $request['name'];
        $eventorgstaff->company_name = $request['company_name'];
        $eventorgstaff->contact_number = $request['contact_number'];
        $eventorgstaff->email = $request['email'];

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
        return redirect()->route('eventorganizer.show', [$eventorganizer_id])->with('hello', 'Data successfully added');



    }

    /**
     * Display the specified resource.
     */
    public function show(EventOrganizerStaff $eventorganizerstaff)
    {
        return view ('eventorganizerstaff.show', compact('eventorganizerstaff'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EventOrganizerStaff $eventorganizerstaff)
    {
        return view('eventorganizerstaff.edit')->with('eventorganizerstaff', $eventorganizerstaff);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEventOrganizerStaffRequest $request, EventOrganizerStaff $eventorganizerstaff)
    {
        // $eventorganizerstaff->event_organizers_id=$request->event_organizers_id;


        $eventorganizerstaff->name=$request->name;
        $eventorganizerstaff->contact_number=$request->contact_number;
        $eventorganizerstaff->email = $request->email;
        $eventorganizerstaff->gender=$request->gender;
        $eventorganizerstaff->company_name=$request->company_name;

        $eventorganizerstaff->update();
        return redirect('eventorganizerstaff')->with('hello', 'Data Successfully Edited');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($eventorganizerstaff_id)
    {


        $eventorganizerstaff = EventOrganizerStaff::find($eventorganizerstaff_id);
        // dd($eventorganizerstaff->id);
        $user = User::find($eventorganizerstaff->user_id);
        // dd($user->id);






        // Check if both records exist
        if (!$eventorganizerstaff || !$user) {
            return redirect()->back()->with('success', 'One or both records not found.');
        }

        // Attempt to delete the user
        if (!$user->delete()) {
            return redirect()->back()->with('success', 'Failed to delete User.');
        }

        // Attempt to delete the event organizer staff
        if (!$eventorganizerstaff->delete()) {
            return redirect()->back()->with('success', 'Failed to delete Event Organizer Staff.');
        }

        // Redirect back with success message
        return redirect()->route('eventorganizer.show', [$eventorganizerstaff->eventorganizer_id])
                         ->with('success', 'Data successfully deleted');


    }

}
