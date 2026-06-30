@extends('template')
@section('title', 'Asset Tags')
@section('content')

<div class="col-lg-12 grid-margin stretch-card">

    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="card-title mb-0">
                    Asset Tags
                </h4>

            </div>

            <table class="table table-striped">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tag Name</th>
                        <th>Asset</th>
                        <th>Status</th>
                        <th>Used By</th>
                        <th>Incoming Source</th>
                        <th>Last Assigned</th>
                        <th>Assign Count</th>
                        <th>Service Count</th>
                        <th>Created At</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($dataset as $index => $data)

                        <tr style="cursor:pointer;"
                            onclick="window.location='{{ route(auth()->user()->role . '.asset-tags.show', $data->id) }}'">

                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $data->name }}</strong>
                            </td>

                            <td>{{ $data->asset->name ?? '-' }}</td>

                            <td>
                                @if($data->status == 'available')
                                    <span class="badge bg-success">Available</span>

                                @elseif($data->status == 'assign')
                                    <span class="badge bg-warning">Assigned</span>

                                @elseif($data->status == 'in_service')
                                    <span class="badge bg-info">In Service</span>

                                @else
                                    <span class="badge bg-danger">Dispose</span>
                                @endif
                            </td>

                            <td>{{ $data->assetAssignments->first()->workplace->name ?? '-' }}</td>

                            <td>
                                @if($data->incoming)
                                    {{ $data->incoming->name }}
                                @elseif($data->adjustment)
                                    {{ $data->adjustment->name }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ $data->last_assigned_date ?? '-' }}
                            </td>
                            
                            <td>{{ $data->assign_count }}</td>

                            <td>{{ $data->service_count }}</td>

                            <td>{{ $data->created_at->format('Y-m-d H:i') }}</td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center">
                                No Asset Tag Found
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection