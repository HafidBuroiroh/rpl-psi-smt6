@extends('template')

@section('title', 'Adjustments')

@section('content')

<div class="col-lg-12 grid-margin stretch-card">

    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="card-title mb-0">
                    Adjustments
                </h4>

                @if(auth()->user()->role != 'staff')
                    <a href="{{ route(auth()->user()->role . '.adjustment.create') }}"
                       class="btn btn-primary btn-sm">
                        + Create Adjustment
                    </a>
                @endif

            </div>

            <table class="table table-striped">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Asset</th>
                        <th>Type</th>
                        <th>Qty</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($dataset as $index => $data)

                        <tr style="cursor:pointer;"
                            onclick="window.location='{{ route(auth()->user()->role . '.adjustment.show', $data->id) }}'">

                            <td>
                                {{ $index + 1 }}
                            </td>

                            <td>
                                <strong>{{ $data->name }}</strong>
                            </td>

                            <td>
                                {{ $data->asset->name ?? '-' }}
                            </td>

                            <td>
                                @if($data->type == 'in')
                                    <span class="badge bg-success">
                                        Stock In
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Stock Out
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ number_format($data->qty) }}
                            </td>

                            <td>
                                @if($data->status == 'draft')
                                    <span class="badge bg-warning text-dark">
                                        Draft
                                    </span>
                                @elseif($data->status == 'done')
                                    <span class="badge bg-success">
                                        Done
                                    </span>
                                @elseif($data->status == 'cancel')
                                    <span class="badge bg-danger">
                                        Cancel
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center">
                                No Adjustment Found
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection