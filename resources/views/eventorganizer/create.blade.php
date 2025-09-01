<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Event Organizer') }}
        </h2>
    </x-slot>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Event Organizer</title>
</head>
<body>

    <div class="container mt-4 col-md-9">
        <div class="card" style="border: 1px solid">
                    <div class="card-body" style="padding-top:30px">
                        <form method='POST' action='{{route('eventorganizer.store' )}}'>
                            @csrf
                            @method('POST')
                            <div class="row">
        <label for="user_id"><strong>User ID</strong></label>
        <input name="user_id" readonly value="{{$user->id}}"  type="Text" class="form-control text-muted user_id" id="user_id">
        @error('user_id')
                <p class="text-danger">{{ $message }}</p>
            @enderror
    </div>

<div class="input-group flex-nowrap">
    <span class="input-group-text" id="contact_number">Contact Number</span>
    <input name="contact_number" value="{{$user->contact_number}}"type="text" class="form-control" readonly="" aria-label="contact_number" aria-describedby="addon-wrapping">
  </div>

  <div class="input-group flex-nowrap">
    <span class="input-group-text" id="company_name">Company Name</span>
    <input name="company_name" value="{{$user->company_name}}" type="text" class="form-control" readonly="" aria-label="company_name" aria-describedby="addon-wrapping">
  </div>

  <div class="col-12 col-md-6">
    <label for="gender"><strong>Gender</strong></label>
    <div>
        <select name="gender" id="gender">
            <optgroup label="Select Gender">
                <option value="0">Select Gender</option>
                <option value="Male">Male</option>
                <option  value="Female">Female</option>
                <option value="Others">Others</option>
            </optgroup>

        </select>
        @error('gender')
        <p class="text-danger">{{ $message }}</p>
    @enderror
    </div>
</div>

<div class="col-md-12" style="text-align:right;padding:10px; padding-right:0px;  padding-top:50px ">
    <a href="{{route('user.index')}}" class="btn btn-danger">Back</a>
    <button type="submit" class="btn btn-primary">Save</button>
</div>
</form>

</div>
</div>
</div>



</body>
</html>


</x-app-layout>
