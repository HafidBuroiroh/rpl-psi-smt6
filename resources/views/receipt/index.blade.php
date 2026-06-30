@extends('template')
@section('title', 'Receipt')
@section('content')


<div class="col-lg-12 grid-margin stretch-card">

    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="card-title mb-0">
                    Receipts
                </h4>

            </div>

            <table class="table table-striped">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Receipt Number</th>
                        <th>Incoming Number</th>
                        <th>Asset</th>
                        <th>Vendor</th>
                        <th>Quantity</th>
                        <th>Receiver</th>
                        <th>Receive Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($dataset as $index => $data)

                        @php
                            $remaining = ($data->incoming_qty ?? 0) - ($data->qty ?? 0);
                        @endphp

                        <tr style="cursor:pointer;"
                            onclick="window.location='{{ route(auth()->user()->role . '.receipt.show', $data->id) }}'">

                            <td>{{ $index + 1 }}</td>

                            <td>{{ $data->name }}</td>

                            <td>{{ $data->incoming->name }}</td>

                            <td>{{ $data->asset->name ?? '-' }}</td>

                            <td>{{ $data->incoming->vendor ?? '-' }}</td>

                            <td>{{ $data->qty ?? 0 }}</td>

                            <td>{{ $data->receiver->name ?? '-' }}</td>

                            <td>{{ $data->receive_date ?? '-' }}</td>

                            <td>
                                @if($data->status == 'waiting')
                                    <span class="badge badge-warning">Waiting</span>
                                @elseif($data->status == 'done')
                                    <span class="badge badge-success">Done</span>
                                @else
                                    <span class="badge badge-danger">Cancel</span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center">
                                No Receipt Found
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection