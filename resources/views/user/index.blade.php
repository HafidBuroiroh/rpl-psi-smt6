@extends('template')

@section('title', 'Users')

@section('content')

<div class="col-lg-12 grid-margin stretch-card">

    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="card-title mb-0">
                    Users
                </h4>

                <a href="{{ route(auth()->user()->role . '.users.create') }}"
                   class="btn btn-primary btn-sm">
                    + Add User
                </a>

            </div>

            <table class="table table-striped">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($dataset as $index => $data)

                        <tr style="cursor:pointer;"
                            onclick="window.location='{{ route(auth()->user()->role . '.users.show', $data->id) }}'">

                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $data->name }}</strong>
                            </td>

                            <td>{{ $data->email }}</td>

                            <td>{{ $data->phone_number }}</td>

                            <td>
                                @switch($data->role)
                                    @case('admin')
                                        <span class="badge bg-danger">Admin</span>
                                        @break

                                    @case('pic')
                                        <span class="badge bg-primary">PIC</span>
                                        @break

                                    @case('staff')
                                        <span class="badge bg-info">Staff</span>
                                        @break

                                    @case('guest')
                                        <span class="badge bg-secondary">Guest</span>
                                        @break
                                @endswitch
                            </td>

                            <td>
                                @if($data->status == 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Non Active</span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                No User Found
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection