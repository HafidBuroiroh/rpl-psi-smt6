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
                        <th>Recommendation</th>
                        <th>Score</th>
                        <th>Asset Age</th>
                        <th>Used By</th>
                        <th>Incoming Source</th>
                        <th>Assign</th>
                        <th>Service</th>
                        <th>Created At</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($dataset as $index => $data)

                        <tr style="cursor:pointer;"
                            onclick="window.location='{{ route(auth()->user()->role.'.asset-tags.show',$data->id) }}'">

                            <td>{{ $index+1 }}</td>

                            <td>
                                <strong>{{ $data->name }}</strong>
                            </td>

                            <td>{{ $data->asset->name ?? '-' }}</td>

                            <td>

                                @switch($data->status)

                                    @case('available')
                                        <span class="badge bg-success">Available</span>
                                    @break

                                    @case('assign')
                                        <span class="badge bg-primary">Assigned</span>
                                    @break

                                    @case('in_service')
                                        <span class="badge bg-warning">In Service</span>
                                    @break

                                    @default
                                        <span class="badge bg-danger">Dispose</span>

                                @endswitch

                            </td>

                            <td>

                                @switch($data->recommendation)

                                    @case('sangat_layak')
                                        <span class="badge bg-success">
                                            Sangat Layak
                                        </span>
                                    @break

                                    @case('layak')
                                        <span class="badge bg-primary">
                                            Layak
                                        </span>
                                    @break

                                    @case('butuh_penggantian')
                                        <span class="badge bg-warning text-dark">
                                            Butuh Penggantian
                                        </span>
                                    @break

                                    @default
                                        <span class="badge bg-danger">
                                            Dispose
                                        </span>

                                @endswitch

                            </td>

                            <td>

                                <strong>

                                    {{ number_format($data->decision_score,1) }}

                                </strong>

                            </td>

                            <td>

                                @if($data->purchase_date)

                                    {{ \Carbon\Carbon::parse($data->purchase_date)->diffInYears(now()) }} Tahun

                                @else

                                    -

                                @endif

                            </td>

                            <td>

                                {{ $data->assetAssignments->first()->workplace->name ?? '-' }}

                            </td>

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

                                {{ $data->assign_count }}

                            </td>

                            <td>

                                {{ $data->service_count }}

                            </td>

                            <td>

                                {{ $data->created_at->format('d M Y') }}

                            </td>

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