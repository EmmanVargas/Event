<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Add/Edit Role Permission') }}


        </h2>
    </x-slot>
    <div class="container mt-4 col-md-9">
        <div class="card" style="border: 1px solid">
            <h4>Role : {{ $user->name}}</h4>
                    <div class="card-body" style="padding-top:30px">

                        @if(session()->has('success'))
    <div class="alert alert-success" role="alert">
      {{ session()->get('success') }}
    </div>
    @endif

                        <form method='POST' action='{{url('user/'.$user->id.'/assign-role')}}' method="POST">
                            @csrf
                            @method('PUT')

                                <div class="col-12 col-md-6">
                                    @error('role')
                                    <span class="text-danger">{{ $message }}</span>

                                    @enderror
                                    @foreach ($roles as $role)
                                    @if ($user->hasRole($role))



                                    <label for=""><strong></strong>
                                        <input name="role[]" value="{{ $role->name }}" type="checkbox" checked/>
                                        {{ $role->name }}
                                    </label>

                                    @else
                                    <label for=""><strong></strong>
                                        <input name="role[]" value="{{ $role->name }}" type="checkbox"/>
                                        {{ $role->name }}
                                    </label>



                                    @endif
                                    <br>
                                        @endforeach



                                </div>








                                <div class="col-md-12" style="text-align:right;padding:10px; padding-right:0px;  padding-top:50px ">
                                    <a href="{{route('user.index')}}" class="btn btn-danger">Back</a>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>



                        </form>
                    </div>
        </div>
    </div>








</x-app-layout>
