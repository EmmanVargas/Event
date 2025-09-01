<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create Permissions') }}

            <a href=" {{route('permission.index')}}" class="btn btn-primary float-end">Back</a>
        </h2>
    </x-slot>
    <div class="container mt-6 col-md-5">
        <div class="card" style="border: 1px solid">
                    <div class="card-body" style="padding-top:30px">
                        <form method='POST' action='{{route('permission.store' )}}'>
                            @csrf
                            @method('POST')





                                <div class="col-12 col-md-6">
                                    <label for="name"><strong>Name </strong></label>
                                    <input name="name"  type="Text" class="form-control text-muted" id="name">
                                    @error('name')
                                            <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                </div>







                                <div class="col-md-12" style="text-align:right;padding:10px; padding-right:0px;  padding-top:50px ">
                                    <a href="{{route('permission.index')}}" class="btn btn-danger">Back</a>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>



                        </form>
                    </div>
        </div>
    </div>
</x-app-layout>
