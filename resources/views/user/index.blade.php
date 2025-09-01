<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Users') }}

            <a href="{{ route('role.index') }}" class="btn btn-primary">Role</a>
            <a href="{{ route('user.create') }}" class="btn btn-primary float-end">Create Model has Roles</a>
            <a href="{{ route('permission.index') }}" class="btn btn-primary">Permission</a>
        </h2>
    </x-slot>

    @if(session()->has('hello'))
        <div class="alert alert-warning" role="alert">
            {{ session()->get('hello') }}
        </div>
    @endif

    <style>
        table {
            min-width: max-content;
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
                                    <th>User ID</th>
                                    <th>Email</th>
                                    <th>Contact Number</th>
                                    <th>Company Name</th>
                                    <th>Created At</th>
                                    <th>Role</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>
                                            <a href="{{ route('create_eventorganizer', $user->id) }}">
                                                <button type="button" class="btn btn-outline-primary">Make Event Organizer</button>
                                            </a>
                                            <a href="{{ url('user/'.$user->id.'/assign-role') }}">
                                                <button type="button" class="btn btn-outline-primary">Assign Roles to User</button>
                                            </a>
                                        </td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->contact_number }}</td>
                                        <td>{{ $user->company_name }}</td>
                                        <td>{{ $user->created_at }}</td>
                                        <td>
                                            @foreach ($user->getRoleNames() as $role)
                                                <span class="badge bg-secondary">{{ $role }}</span>
                                            @endforeach
                                        </td>
                                    </tr>
                                @endforeach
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
