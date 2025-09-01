<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Event Organizer Details') }}
        </h2>
    </x-slot>
    <marquee behavior="alternate" direction="right">
        Please Visit our Website for more Info at
        <a href="https://vtechbarcode.com" target="_blank" style="color: inherit; text-decoration: underline;">
            https://vtechbarcode.com
        </a>
    </marquee>
    <div class="container mt-4 col-md-9">
        <div class="card" style="border: 1px solid">
                    <div class="card-body" style="padding-top:30px">
                        <form method='POST' action='{{route('eventorganizer.update', $eventorganizer )}}'>
                            @csrf
                            @method('PUT')
                            <div class="row">


                                <div class="col-12 col-md-6">
                                    <label for="user_id"><strong>User ID</strong></label>
                                    <input name="user_id"  readonly value="{{$eventorganizer->id}}" type="Text" class="form-control text-muted user_id" id="user_id">
                                    @error('user_id')
                                            <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                </div>

                                <div class="col md-3">
                                    <label for="gender">Gender</label>
                                    @error('gender')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                    <div>
                                        <select class="form-select " aria-label=".form-select-lg example" name="gender" id="gender" >

                                            @php
                                                 $male = "";
                                                 $female = "";
                                                 $others = "";

                                            if ($eventorganizer->gender=="male") {
                                                $male = "selected" ;
                                            }

                                            elseif ($eventorganizer->gender=="female") {
                                                  $female = "selected" ;
                                                }
                                           elseif ($eventorganizer->gender=="others") {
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
                                </div>




                                <div class="row">
                                    <div class="col-4">
                                        <label for="contact_number"><strong>Contact Number</strong></label>
                                        <input name="contact_number" value="{{ $eventorganizer->contact_number }}" type="text" class="form-control text-muted" id="contact_number">
                                        @error('contact_number')
                                            <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="company_name" class="form-label"><strong>CompanyName</strong></label>
                                        <input name="company_name" value="{{ $eventorganizer->company_name }}" type="text" class="form-control text-muted" id="company_name" placeholder="Description...">
                                        @error('company_name')
                                                <p class="text-danger">{{ $message }}</p>
                                            @enderror
                                    </div>

                                    <div class="col-md-12" style="text-align:right;padding:10px; padding-right:0px;  padding-top:50px ">
                                        <a href="{{route('eventorganizer.index')}}" class="btn btn-danger">Cancel</a>
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                            </div>



                        </form>
                    </div>
        </div>
    </div>
</x-app-layout>