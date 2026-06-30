@extends('template')

@section('title', 'Asset Dispose')

@section('content')

<div class="col-lg-12 grid-margin stretch-card">

    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="card-title mb-0">
                    Asset Disposals
                </h4>

            </div>

            <table class="table table-striped">

                <thead>

                    <tr>
                        <th>No.</th>
                        <th>Dispose Number</th>
                        <th>Asset Tag</th>
                        <th>Asset</th>
                        <th>Requested By</th>
                        <th>Dispose Date</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($dataset as $index => $data)

                        <tr style="cursor:pointer;"
                            onclick="window.location='{{ route(auth()->user()->role . '.dispose.show', $data->id) }}'">

                            <td>{{ $index + 1 }}</td>

                            <td>{{ $data->name }}</td>

                            <td>{{ $data->assetTag->name ?? '-' }}</td>

                            <td>{{ $data->assetTag->asset->name ?? '-' }}</td>

                            <td>{{ $data->requester->name ?? '-' }}</td>

                            <td>{{ $data->dispose_date ?? '-' }}</td>

                            <td>

                                @if($data->status == 'draft')

                                    <span class="badge badge-secondary">
                                        Draft
                                    </span>

                                @elseif($data->status == 'done')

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

                                No Dispose Found

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection