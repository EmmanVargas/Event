<x-app-layout>
    <x-slot name="header">



        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Roles') }}


            {{-- @can('go_to_permission') --}}
            <a href=" {{route('role.create')}}" class="btn btn-primary float-end">Create</a>

            <a href=" {{route('permission.index')}}" class="btn btn-primary ">Permission</a>

            <a href=" {{route('user.index')}}" class="btn btn-primary ">User</a>
            {{-- @endcan --}}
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
   <div class="container mt-2">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="table-responsive card-body">
                    <table id="usertable" class="table table-bordered table-striped table-condensed">
                        <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Created At</th>


                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($roles as $role)
                                    <tr>
                                        <td>



                                             <a href="{{ url('role/'.$role->id.'/give-permissions') }}"
                                                class="btn btn-success btn-sm  ">Add/Edit Role Permission</a>




                                            <a href="{{ route('role.edit', $role->id) }}"
                                                class="btn btn-success btn-sm  "><i class='fas fa-edit'></i></i></a>

                                                <button
                                                type="button"
                                                class="btn btn-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#exampleModal{{$role->id}}" >
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                            <!-- Modal -->
                                            <div class="modal" id="exampleModal{{$role->id}}"  tabindex="-1"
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
                                                                    </strong></p>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Close</button>



                                                            <form

                                                                 action="{{ route('role.destroy', $role->id) }}"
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
                                                    </div>
                                                </div>
                                            </div>
                                        </td>


                                        <td>{{ $role->id }}</td>
                                        <td>{{ $role->name}}</td>
                                        <td> {{ $role->created_at }}</td>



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
        new DataTable("#usertable");
    </script>
</x-app-layout>
