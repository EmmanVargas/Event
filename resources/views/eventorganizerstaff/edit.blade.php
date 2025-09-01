<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Event Organizer Staff Details') }}
        </h2>
    </x-slot>
    <div class="container mt-4 col-md-9">
        <div class="card" style="border: 1px solid">
                    <div class="card-body" style="padding-top:30px">
                        <form method='POST' action='{{route('eventorganizerstaff.update', $eventorganizerstaff )}}'>
                            @csrf
                            @method('PUT')
                            <div class="row">

                                <div class="col-12 col-md-6">
                                    <label for="event_organizer_id"><strong>event_organizer_id</strong></label>
                                    <input name="event_organizer_id" readonly value="{{ $eventorganizerstaff->id}}"  type="Text" class="form-control text-muted event_organizer_id" id="event_organizer_id">
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="first_name"><strong>First Name</strong></label>
                                    <input name="first_name" value="{{ $eventorganizerstaff->first_name }}"  type="Text" class="form-control text-muted first_name" id="first_name">
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="middle_name"><strong>Middle Name</strong></label>
                                    <input name="middle_name" value="{{ $eventorganizerstaff->middle_name }}"  type="Text" class="form-control text-muted first_name" id="middle_name">
                                </div>


                                <div class="col-12 col-md-6">
                                    <label for="last_name"><strong>Last Name</strong></label>
                                    <input name="last_name" value="{{ $eventorganizerstaff->last_name }}"  type="Text" class="form-control text-muted firstname" id="last_name">
                                </div>


                                <div class="mb-3">
                                    <label for="company_name" class="form-label"><strong>CompanyName</strong></label>
                                    <input name="company_name" value="{{ $eventorganizerstaff->company_name }}" type="text" class="form-control text-muted" id="company_name">
                                </div>

                                <div class="row">
                                    <div class="col-4">
                                        <label for="contact_number"><strong>Contact Number</strong></label>
                                        <input name="contact_number" value="{{ $eventorganizerstaff->contact_number }}" type="text" class="form-control text-muted" id="contact_number">
                                    </div>


                                    <div class="col md-3">
                                        <label for="gender">Gender</label>
                                        <div>
                                            <select class="form-select " aria-label=".form-select-lg example" name="gender" id="gender" >

                                                @php
                                                     $male = "";
                                                     $female = "";
                                                     $others = "";

                                                if ($eventorganizerstaff->gender=="male") {
                                                    $male = "selected" ;
                                                }

                                                elseif ($eventorganizerstaff->gender=="female") {
                                                      $female = "selected" ;
                                                    }
                                               elseif ($eventorganizerstaff->gender=="others") {
                                                      $others = "selected" ;
                                                    }


                                               @endphp



                                                <optgroup label="Select Gender">
                                                    <option {{ $male }} value="Male">Male</option>
                                                    <option   {{ $female }}  value="Female">Female</option>
                                                    <option  {{ $others }} value="Others">Others</option>
                                                </optgroup>



                                                @error('gender')
                                                    <p class="text-danger">{{ $message }}</p>
                                                @enderror
                                                {{-- <select id="location_id" class="form-control @error('location_id') is-invalid @enderror" name="location_id">

                                                    <option value="{{$oneloc->id}}">{{ $oneloc->location_code.' - '.$oneloc->location_name }}</option>

                                                    @foreach($locations as $location)
                                                    <option value="{{ $location->id }}">{{ $location->location_code.' - '.$location->location_name }}</option>
                                                    @endforeach
                                                </select> --}}
                                            </select>
                                        </div>


                                    <div class="col-md-12" style="text-align:right;padding:10px; padding-right:0px;  padding-top:50px ">
                                        <a href="{{route('eventorganizerstaff.index')}}" class="btn btn-danger">Cancel</a>
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </div>
                            </div>



                        </form>
                    </div>
        </div>
    </div>
</x-app-layout>
