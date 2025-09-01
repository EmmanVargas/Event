<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            EventOrganizerStaffs - {{ $eventorganizerstaffs }}
        </h2>
    </x-slot>

@if(session()->has('hello'))
<div class="alert alert-warning" role="alert">
    {{session()->get('hello') }}


</div>
@endif
<!---Event Organizer Staff Table--->
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="table-responsive card-body">
                        <table id="eventorganizerstafftable" class="table table-bordered table-striped table-condensed">
                            <thead class="">
                                <tr>
                                    <th>Action</th>
                                    <th>Event Organizer</th>
                                    <th>Event Organizer Staff</th>
                                    <th>Company Name</th>
                                    <th>Contact Number</th>
                                    <th>Created_at</th>
                                    <th>Created_by</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($eventorganizerstaffs as $eventorgstaff)
                                    <tr>
                                        <td>
                                            <div class="form-d-inline">
                                                @can('edit_eventorganizerstaff')


                                                <a href="{{ route('eventorganizerstaff.edit', $eventorgstaff->id) }}"
                                                    class="btn btn-success btn-sm  "><i class='fas fa-edit'></i></i></a>
                                                    @endcan

                                                    @can('show_eventorganizerstaff')


                                                <a href="{{ route('eventorganizerstaff.show', $eventorgstaff->id) }}"
                                                    class="btn btn-info btn-sm"><i class='fas fa-eye'></i></a>
                                                    @endcan
                                                {{-- <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#exampleModal{{$eventorgstaff->id}}" >
                                                    <i class="fas fa-trash-alt"></i>
                                                </button> --}}
                                                <!-- Modal -->
                                                <div class="modal" id="exampleModal{{$eventorgstaff->id}}"  tabindex="-1"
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
                                                                        {{ $eventorgstaff->firstname }} {{ $eventorgstaff->middlename }} {{ $eventorgstaff->lastname }}</strong></p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Close</button>
                                                                <form
                                                                    action="{{ route('eventorganizerstaff.destroy', $eventorgstaff->id) }}"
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


                                        <td>{{ $eventorgstaff->eventorganizer->users->name }}</td>
                                        <td>{{ $eventorgstaff->name }}</td>
                                        <td>{{ $eventorgstaff->company_name }}</td>
                                        <td>{{ $eventorgstaff->contact_number }}</td>
                                        <td>{{ $eventorgstaff->created_at }}</td>
                                        <td>{{ $eventorgstaff->eventorganizer->users->name }}</td>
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
        new DataTable("#eventorganizerstafftable");
    </script>
</x-app-layout>
