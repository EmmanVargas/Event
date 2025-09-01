<?php

namespace App\Http\Controllers;

use App\Models\EventOrganizer;
use App\Models\Role;
use App\Models\User;
use illuminate\Http\Request;
use Illuminate\Auth\Access\Gate;
use Illuminate\Routing\Controller;
use App\Models\EventOrganizerStaff;
use Illuminate\support\Facades\Auth;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Middleware\RoleMiddleware;
use App\Http\Requests\StoreEventOrganizerRequest;
use App\Http\Requests\UpdateEventOrganizerRequest;



class EventOrganizerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('Super Admin')) {
        // ->where('id', Auth::id())->exists())
            // If the user is a super admin, get all event organizers
            $eventorganizer = EventOrganizer::all();
        } else {
            // If the user is not a super admin, get event organizers for the authenticated user
            $eventorganizer = EventOrganizer::where('user_id', Auth::id())->get();
        }







        return view('eventorganizer.index')->with('eventorganizer', $eventorganizer);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $eventorganizer = EventOrganizer::all();
        $user = User::all();


        return view('eventorganizer.create', compact( 'eventorganizer', 'user'));
    }

    public function create_eventorganizer($user_id, Request $request)
    {

        $user = User::find($user_id);
        $user->assignRole( $request->role );

        return view('eventorganizer.create', compact('user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEventOrganizerRequest $request, EventOrganizer $eventorganizer, User $user)
    {
        $data = $request->validate([
            'gender' => ['required', 'string', 'max:20','not_in:0'],
            'contact_number' => ['required', 'string', 'max:20'],
            'company_name' => ['required', 'string', 'max:255'],
        ]);

        $user->assignRole($request->role);

    $user->syncRoles($request->role);

    $eventorg = new EventOrganizer;

        $eventorg->user_id = $request->user_id;

        $eventorg->gender = $request->gender;
        $eventorg->contact_number = $request->contact_number;
        $eventorg->company_name = $request->company_name;
        $eventorg->save();

        return redirect('eventorganizer')->with('success','Data successfully added');
    }

    /**
     * Display the specified resource.
     */
    public function show(EventOrganizer $eventorganizer)
    {

        $eventorganizerstaffs = EventOrganizerStaff::where('eventorganizer_id', $eventorganizer->id)->get();

        return view ('eventorganizer.show', compact('eventorganizer', 'eventorganizerstaffs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EventOrganizer $eventorganizer)
    {


        return view ('eventorganizer.edit')->with('eventorganizer', $eventorganizer)->with('success', 'Data successfully edited');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEventOrganizerRequest $request, EventOrganizer $eventorganizer, User $user)
    {
        // if ($request->user()->cannot('update_eventorganizer', $eventorganizer)) {
        //     abort(403,'Bawal yan kapatid');
        // }
        $data = $request->validate([

            'gender' => ['required', 'string', 'max:20', 'not_in:0'],
            'contact_number' => ['required', 'string', 'max:20'],
            'company_name' => ['required', 'string', 'max:255'],

    ]);
        $eventorganizer->gender = $request->gender;
        $eventorganizer->contact_number = $request->contact_number;
        $eventorganizer->company_name = $request->company_name;

        $eventorganizer->update();
        return redirect()->route('eventorganizer.index')->with('success', 'Data successfully Edited');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EventOrganizer $eventorganizer)
    {

        if ($eventorganizer->eventorgstaff()->count()) {
            return back()->withErrors(['error' => 'Cannot delete, eventorganizer has eventorganizerstaff ']);
        }

        // if ($eventorganizer->eventmanagements()->count()) {
        //     return back()->withErrors(['error' => 'Cannot delete, eventorganizer has events ']);
        // }

        $eventorganizer->delete();

        return redirect('eventorganizer')->with('hello', 'Event Deleted Successfully');



    }
}
