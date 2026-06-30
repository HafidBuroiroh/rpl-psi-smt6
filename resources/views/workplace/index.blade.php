@extends('template')

@section('title', 'Work Teams')

@section('content')

<div class="col-lg-12 grid-margin stretch-card">

    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="card-title mb-0">
                    Work Teams
                </h4>

                <a href="{{ route(auth()->user()->role . '.workplace.create') }}"
                   class="btn btn-primary btn-sm">
                    + Add Work Teams
                </a>

            </div>

            <table class="table table-striped">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Work Team Name</th>
                        <th>Description</th>
                        <th>Users</th>
                        <th>Status</th>
                        <th>Created At</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($dataset as $index => $data)

                        <tr style="cursor:pointer;"
                            onclick="window.location='{{ route(auth()->user()->role . '.workplace.show', $data->id) }}'">

                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $data->name }}</strong>
                            </td>

                            <td>
                                {{ \Illuminate\Support\Str::limit($data->description, 60) }}
                            </td>

                            <td>
                                @forelse($data->users as $user)
                                    <span class="badge bg-primary me-1">
                                        {{ $user->name }}
                                    </span>
                                @empty
                                    <span class="text-muted">-</span>
                                @endforelse
                            </td>

                            <td>
                                @if($data->active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                {{ $data->created_at->format('Y-m-d H:i') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                No Work Team Found
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection