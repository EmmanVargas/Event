<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create Event Organizer Staff Details') }}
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
                <form method='POST' action='{{ url('user/'.$eventorganizer->id.'/assign-role-for-eventorganizerstaff/'.$user->id) }}'>
                    @csrf
                    @method('POST')
                    <div class="row">

                        <div class="">
                            <label for="eventorganizer_id" class="form-label"><strong></strong></label>
                            <input name='eventorganizer_id' type="hidden" readonly value=" {{ $eventorganizer->id }}"
                                class="form-control" id="eventorganizer_id">
                        </div>

                        <div class="">
                            <label for="user_id" class="form-label"><strong></strong></label>
                            <input name='user_id' type="hidden" readonly value=" {{ $user->id }}"
                                class="form-control" id="user_id">
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="name"><strong>Name</strong></label>
                            <input name="name" type="Text" class="form-control text-muted name"
                                id="name">
                            @error('name')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="company_name" class="form-label"><strong>Company Name</strong></label>
                            <input name="company_name" value="{{old('company_name')}}" type="text" class="form-control text-muted" id="company_name">
                            @error('company_name')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <label for="contact_number"><strong>Contact Number</strong></label>
                                <input name="contact_number" type="text" class="form-control text-muted"
                                    id="contact_number" autocomplete="contact_number">
                                @error('contact_number')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="email"><strong>Email</strong></label>
                                <input name="email" type="Text" class="form-control text-muted firstname"
                                    id="email">
                                @error('email')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="password"><strong>Password</strong></label>
                                <input name="password" type="password" class="form-control text-muted firstname"
                                    id="password" required>
                                @error('password')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- <div class="col-12 col-md-6">
                                <label for="type"><strong>Tag</strong></label>
                                <input name="type" type="Text" class="form-control text-muted firstname"
                                    id="type" required>
                                @error('type')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div> --}}

                            <div class="col-12 col-md-6">
                                {{-- <label for="gender"><strong>Gender</strong></label>
                                <div>
                                    <select name="gender" id="gender">
                                        <optgroup label="Select Gender">
                                            <option value="0">Select Gender</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            <option value="Others">Others</option>
                                        </optgroup>

                                    </select>
                                    @error('gender')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div> --}}



                                <form method="POST">
                                    @csrf
                                    @method('POST')
                                    <strong>  <label for="Role">Role</label></strong>
                                    <div class="row">
                                        <div class="col-12 col-md-6">
                                            @error('role')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror

                                            @foreach ($roles as $role)
                                            @if (!in_array($role->name, ['Super Admin', 'Admin', 'Event Organizer'])) <!-- Check if the role is not in the excluded list -->
                                                <label for="">
                                                    <strong></strong>
                                                    <input name="role[]" value="{{ $role->name }}" type="checkbox"
                                                        @if ($user->hasRole($role)) checked @endif />
                                                    {{ $role->name }}
                                                </label>
                                                <br>
                                            @endif
                                        @endforeach

                                        </div>

                                    </div>








                                    <div class="col-md-12"
                                        style="text-align:right;padding:10px; padding-right:0px;  padding-top:50px ">
                                        <a href="{{ route('eventorganizer.index') }}" class="btn btn-danger">Back</a>
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>



                                </form>



                            </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
