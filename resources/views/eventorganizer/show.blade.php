<x-app-layout>
    <x-slot name="header">
        <!-- this should be the current page -->
        <h2 class="font-semibold text-lg text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('EventOrganizer Details') }}
            <a href=" {{route('eventorganizer.index')}}" class="btn btn-secondary float-end">Back</a>
        </h2>


        <!-- breadcrumb -->
        @can('view_eventorganizerstaff')


        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('eventorganizerstaff.index')}}">Event Organizerstaff</a></li>
                <li class="breadcrumb-item">Event Organizer</li>

            </ol>
        </nav>

        @endcan
    </x-slot>
    <marquee behavior="alternate" direction="right">
        Please Visit our Website for more Info at
        <a href="https://vtechbarcode.com" target="_blank" style="color: inherit; text-decoration: underline;">
            https://vtechbarcode.com
        </a>
    </marquee>


    @if(session()->has('hello'))
    <div class="alert alert-success" role="alert">
      {{ session()->get('hello') }}
    </div>
    @endif


    @if(session()->has('success'))
    <div class="alert alert-success" role="alert">
      {{ session()->get('success') }}
    </div>
    @endif

    <div class="container">
        <div class="row">
            <div class="col col-md-3 p-2">
                <div class="card">
                    <div class="container text-center">
                    <div class="card-body">
                        <h4 class="card-title" style="text-align:center">{{ $eventorganizer->company_name }}</h4>
                        <small class="text-body-secondary">Company Name</small>
                        <hr>
                        <div class="mb-0 row">

                                <div class="row justify-content-md-center">
                                    <!-- event details -->
                                    <div class="row">
                                        <div class="col">
                                            <h6><strong>{{ $eventorganizer->users->name }}</strong></h6>
                                            <small class="text-body-secondary">Event Organizer</small>
                                        </div>
                                    </div>
                                    <hr>


                                    <div class="row">
                                        <div class="col">
                                            <h6>{{ $eventorganizer->contact_number }}</h6>
                                            <small class="text-body-secondary">Contact Number</small>
                                        </div>
                                    </div>
                                </div>
                                <hr>

                            </div>
                        </div>


                    </div>
                </div>
            </div>
            <div class="col col-md-9 p-2">
                <div class="card">
                    <div class="card-header">
                        <strong>Eventorganizerstaff</strong>

                        <a href='{{url('user/'.$eventorganizer->id.'/assign-role-for-eventorganizerstaff')}}' class="btn btn-primary btn-sm float-end">Create Eventorganizerstaff Record</i></a>

                    </div>
                    <div class="card-body">
                        <div class="overflow-auto">
                            <table id="eventorganizertable" class="table table-striped table-bordered table-responsive style=width:100%">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>Event Organizer</th>
                                        <th>Event Organizer Staff</th>
                                        <th>Company Name</th>
                                        <th>Contact Number</th>
                                        <th>created_at</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($eventorganizerstaffs as $eventorganizerstaff)
                                        <tr>
                                            <td>
                                                <div class="form-d-inline">

                                                    <form action="{{ route('eventorganizerstaff.destroy', ['eventorganizerstaff_id' => $eventorganizerstaff->id]) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')



                                                        <button type="button" value="Delete" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal{{$eventorganizerstaff->id}}">
                                                            <i class='fas fa-trash-alt'></i>
                                                        </button>

                                                    <!-- Modal -->
                                                        <div class="modal fade" id="exampleModal{{$eventorganizerstaff->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="exampleModalLabel">Delete</h5>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <p class="text-danger text-center">Do you want to delete?</p>
                                                                    </div>
                                                                    <div class="modal-footer">

                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                                                                        <button type="submit" value="Delete" class="btn btn-danger">Yes</button>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </td>
                                            <td>{{ $eventorganizerstaff->eventorganizer->users->name}}</td>
                                            <td>{{ $eventorganizerstaff->name}}</td>
                                            <td>{{ $eventorganizerstaff->company_name }}</td>
                                            <td>{{ $eventorganizerstaff->contact_number }}</td>
                                            <td>{{ $eventorganizerstaff->created_at }}</td>
                                    </tr>
                                 @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>
    <script>
        new DataTable('#eventorganizertable');
    </script>

</x-app-layout>
