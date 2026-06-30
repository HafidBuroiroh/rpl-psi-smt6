@extends('template')

@section('title', 'Asset Assignments')

@section('content')

<div class="col-lg-12 grid-margin stretch-card">

    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="card-title mb-0">
                    Asset Assignments
                </h4>

                <a href="{{ route(auth()->user()->role . '.assignment.create') }}"
                   class="btn btn-primary btn-sm">
                    + Assign Asset
                </a>

            </div>

            <table class="table table-striped">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Assignment Name</th>
                        <th>Asset Tags</th>
                        <th>Use By</th>
                        <th>Assigned Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($dataset as $index => $data)

                        <tr style="cursor:pointer;"
                            onclick="window.location='{{ route(auth()->user()->role . '.assignment.show', $data->id) }}'">

                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $data->name }}</strong>
                            </td>

                            <td>
                                @forelse($data->assetTags as $tag)
                                    <span class="badge bg-primary text-monospace me-1">
                                        {{ $tag->name }}
                                    </span>
                                @empty
                                    <span class="text-muted">-</span>
                                @endforelse
                            </td>

                            <td>{{ $data->workplace->name ?? '-' }}</td>

                            <td>
                                {{ $data->assigned_date ? \Carbon\Carbon::parse($data->assigned_date)->format('Y-m-d H:i') : '-' }}
                            </td>

                            <td>
                                @if($data->status == 'assign')
                                    <span class="badge bg-success">Active / Assigned</span>
                                @elseif($data->status == 'return')
                                    <span class="badge bg-secondary">Returned</span>
                                @else
                                    <span class="badge bg-info">{{ $data->status }}</span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                No Asset Assignment Found
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection