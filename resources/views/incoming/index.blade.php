@extends('template')
@section('title', 'Incoming Asset')
@section('content')


<div class="col-lg-12 grid-margin stretch-card">

    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="card-title mb-0">
                    Incoming Asset
                </h4>

            </div>

            <table class="table table-striped">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Assets</th>
                        <th>Vendor</th>
                        <th>Quantity</th>
                        <th>Cost</th>
                        <th>Note</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($dataset as $index => $data)

                    <tr style="cursor:pointer;"
                        onclick="window.location='{{ route(auth()->user()->role . '.incoming.show', $data->id) }}'">

                        <td>{{ $index + 1 }}</td>

                        <td>{{ $data->name }}</td>

                        <td>{{ $data->asset->name }}</td>

                        <td>{{ $data->vendor }}</td>

                        <td>{{ $data->qty }}</td>

                        <td>Rp {{ number_format($data->cost, 0, ',', '.') }}</td>

                        <td>{{ $data->note }}</td>

                        <td>
                            @if($data->status == 'draft')
                                <span class="badge badge-secondary">
                                    Draft
                                </span>
                            @elseif($data->status == 'confirmed')
                                <span class="badge badge-info">
                                    Confirm
                                </span>
                            @elseif($data->status == 'partial')
                                <span class="badge badge-info">
                                    Partial
                                </span>
                            @elseif($data->status == 'done')
                                <span class="badge badge-info">
                                    Done
                                </span>
                            @else
                                <span class="badge badge-danger">
                                    Cancel
                                </span>
                            @endif
                        </td>
                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection