<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Event Organizer') }}
        </h2>
    </x-slot>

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



    <style>
        table {
            min-witdh: max-content;
        }

        table th {
            position: sticky;
            top: 0px;
            text-align: center;
        }
    </style>


<!---- Event Organizer Table ---->
   <div class="container mt-2">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="table-responsive card-body">
                    <table id="eventorganizertable" class="table table-bordered table-striped table-condensed">
                        <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Organizer</th>
                                    <th>Gender</th>
                                    <th>Contact Number</th>
                                    <th>Company Name</th>
                                    <th>created_at</th>


                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($eventorganizer as $eventorg)
                                    <tr>
                                        <td>
                                            <div class="form-d-inline">






                                                <a href="{{ route('eventorganizer.edit', $eventorg->id) }}"
                                                    class="btn btn-success btn-sm  "><i class='fas fa-edit'></i></i></a>


                                                <a href="{{ route('eventorganizer.show', $eventorg->id) }}"
                                                    class="btn btn-info btn-sm"><i class='fas fa-eye'></i></a>

                                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#exampleModal{{$eventorg->id}}" >
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                                <!-- Modal -->
                                                <div class="modal" id="exampleModal{{$eventorg->id}}"  tabindex="-1"
                                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel"><strong>Delete
                                                                        EventOrganizer</strong></h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                    aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p  class="text-danger text-center"><strong>Are you sure you want to delete this data?
                                                                        {{ $eventorg->firstname }} {{ $eventorg->middlename }} {{ $eventorg->lastname }}</strong></p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Close</button>

                                                                <form
                                                                     action="{{ route('eventorganizer.destroy', $eventorg->id) }}"
                                                                    method="POST" class='d-inline'>
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger">Delete
                                                                    </button>

                                                                </form>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $eventorg->users->name}}</td>
                                        <td>{{ $eventorg->gender}}</td>
                                        <td>{{ $eventorg->contact_number}}</td>
                                        <td>{{ $eventorg->company_name}}</td>
                                        <td>{{ $eventorg->created_at}}</td>

                                @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>
    <script>
        new DataTable("#eventorganizertable");
    </script>
</x-app-layout>
