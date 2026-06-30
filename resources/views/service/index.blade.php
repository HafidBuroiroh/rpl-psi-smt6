@extends('template')

@section('title', 'Asset Service')

@section('content')

<div class="col-lg-12 grid-margin stretch-card">

    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="card-title mb-0">
                    Asset Services
                </h4>

            </div>

            <table class="table table-striped">

                <thead>

                    <tr>
                        <th>No.</th>
                        <th>Service Number</th>
                        <th>Asset Tag</th>
                        <th>Asset</th>
                        <th>Service Cost</th>
                        <th>Service Date</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($dataset as $index => $data)

                        <tr style="cursor:pointer;"
                            onclick="window.location='{{ route(auth()->user()->role . '.service.show', $data->id) }}'">

                            <td>{{ $index + 1 }}</td>

                            <td>{{ $data->name }}</td>

                            <td>{{ $data->assetTag->name ?? '-' }}</td>

                            <td>{{ $data->assetTag->asset->name ?? '-' }}</td>

                            <td>
                                Rp {{ number_format($data->cost_service, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $data->service_date }}
                            </td>

                            <td>

                                @if($data->status == 'draft')

                                    <span class="badge badge-secondary">
                                        Draft
                                    </span>

                                @elseif($data->status == 'in_service')

                                    <span class="badge badge-warning">
                                        In Service
                                    </span>

                                @elseif($data->status == 'done_service')

                                    <span class="badge badge-success">
                                        Done
                                    </span>

                                @else

                                    <span class="badge badge-danger">
                                        Cancel
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="10"
                                class="text-center">

                                No Service Found

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection