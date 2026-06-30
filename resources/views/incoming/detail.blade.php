@extends('template')

@section('title', 'Detail Incoming')

@section('content')

<div class="row">

    <div class="col-lg-12 grid-margin stretch-card">

        <div class="card">

            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        {{ session('error') }}

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                                aria-label="Close"></button>
                    </div>
                @endif

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4 class="card-title mb-0">
                        Detail Incoming
                    </h4>

                    <div class="d-flex gap-2">

                        @if($detaildata->status == 'draft')

                            <button type="button"
                                    id="edit-btn"
                                    class="btn btn-warning btn-sm"
                                    onclick="enableEdit()">

                                Edit
                            </button>

                            <button type="submit"
                                    form="update-form"
                                    id="save-btn"
                                    class="btn btn-primary btn-sm"
                                    style="display:none;">

                                Save
                            </button>

                            <button type="button"
                                    id="discard-btn"
                                    class="btn btn-light btn-sm"
                                    style="display:none;"
                                    onclick="window.location.reload()">

                                Discard
                            </button>

                            <form method="POST"
                                  action="{{ route(auth()->user()->role . '.incoming.confirm', $detaildata->id) }}">

                                @csrf

                                <button type="submit"
                                        class="btn btn-success btn-sm">

                                    Confirm
                                </button>

                            </form>
                        @endif
                        @if(!in_array($detaildata->status, ['done', 'cancel']))

                            <form method="POST"
                                action="{{ route(auth()->user()->role . '.incoming.cancel', $detaildata->id) }}">

                                @csrf

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Cancel this incoming?')">

                                    Cancel
                                </button>

                            </form>

                        @endif

                        <a href="{{ route(auth()->user()->role . '.incoming.index') }}"
                           class="btn btn-secondary btn-sm">

                            Back
                        </a>

                    </div>

                </div>

                <form id="update-form"
                      method="POST"
                      action="{{ route(auth()->user()->role . '.incoming.update', $detaildata->id) }}">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>
                                    Incoming Number
                                </label>

                                <input type="text"
                                       class="form-control"
                                       value="{{ $detaildata->name }}"
                                       readonly>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>
                                    Status
                                </label>

                                <label>Status</label>
                                <div>
                                    @if($detaildata->status == 'draft')
                                        <span class="badge bg-info p-2">Draft</span>

                                    @elseif($detaildata->status == 'confirmed')
                                        <span class="badge bg-info p-2">Confirm</span>

                                    @elseif($detaildata->status == 'done')
                                        <span class="badge bg-success p-2">Done</span>

                                    @elseif($detaildata->status == 'partial')
                                        <span class="badge bg-info p-2">Partial</span>

                                    @else
                                        <span class="badge bg-danger p-2">Cancel</span>
                                    @endif
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>
                                    Asset
                                </label>

                                <select name="asset_id"
                                        class="form-control editable-select"
                                        disabled>

                                    @foreach($asset as $row)

                                        <option value="{{ $row->id }}"
                                            {{ $detaildata->asset_id == $row->id ? 'selected' : '' }}>

                                            {{ $row->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>
                                    Vendor
                                </label>

                                <input type="text"
                                       name="vendor"
                                       class="form-control editable"
                                       value="{{ $detaildata->vendor }}"
                                       readonly>

                            </div>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>
                                    Qty
                                </label>

                                <input type="number"
                                       name="qty"
                                       class="form-control editable"
                                       value="{{ $detaildata->qty }}"
                                       readonly>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>
                                    Cost
                                </label>

                                <input type="number"
                                       name="cost"
                                       class="form-control editable"
                                       value="{{ $detaildata->cost }}"
                                       readonly>

                            </div>

                        </div>

                    </div>

                    <div class="form-group mb-3">

                        <label>
                            Note
                        </label>

                        <textarea name="note"
                                  rows="4"
                                  class="form-control editable"
                                  readonly>{{ $detaildata->note }}</textarea>

                    </div>

                    <hr>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>
                                    Created By
                                </label>

                                <input type="text"
                                       class="form-control"
                                       value="{{ $detaildata->creator->name ?? '-' }}"
                                       readonly>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>
                                    Created At
                                </label>

                                <input type="text"
                                       class="form-control"
                                       value="{{ $detaildata->created_at->format('Y-m-d H:i:s') }}"
                                       readonly>

                            </div>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>
                                    Confirmed By
                                </label>

                                <input type="text"
                                       class="form-control"
                                       value="{{ $detaildata->confirmer->name ?? '-' }}"
                                       readonly>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>
                                    Confirmed At
                                </label>

                                <input type="text"
                                       class="form-control"
                                       value="{{ $detaildata->confirmed_at ? \Carbon\Carbon::parse($detaildata->confirmed_at)->format('Y-m-d H:i:s') : '-' }}"
                                       readonly>

                            </div>

                        </div>

                    </div>

                </form>
                @if($detaildata->receipt->count() > 0)

                <hr>

                <ul class="nav nav-tabs" id="incomingTabs" role="tablist">

                    <li class="nav-item">
                        <button class="nav-link active h4"
                                data-bs-toggle="tab"
                                data-bs-target="#receipt-tab"
                                type="button">
                            Receipts
                        </button>
                    </li>

                </ul>

                <div class="tab-content border border-top-0 p-3">

                    <div class="tab-pane fade show active"
                        id="receipt-tab">

                        <div class="table-responsive">

                            <table class="table table-bordered">

                                <thead>

                                    <tr>
                                        <th>Receipt Number</th>
                                        <th>Receipt Qty</th>
                                        <th>Incoming Qty</th>
                                        <th>Remaining Qty</th>
                                        <th>Status</th>
                                        <th>Received By</th>
                                        <th>Receive Date</th>
                                        <th>Action</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    @forelse($detaildata->receipt as $receipt)

                                        <tr>

                                            <td>{{ $receipt->name }}</td>

                                            <td>{{ $receipt->qty }}</td>

                                            <td>{{ $detaildata->qty }}</td>

                                            <td>{{ $detaildata->qty - $receipt->qty}}</td>

                                            <td>

                                                @if($receipt->status == 'waiting')

                                                    <span class="badge bg-warning">
                                                        Waiting
                                                    </span>

                                                @elseif($receipt->status == 'done')

                                                    <span class="badge bg-success">
                                                        Done
                                                    </span>

                                                @else

                                                    <span class="badge bg-danger">
                                                        Cancel
                                                    </span>

                                                @endif

                                            </td>

                                            <td>
                                                {{ $receipt->receiver->name ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $receipt->receive_date ?? '-' }}
                                            </td>

                                            <td>

                                                <a href="{{ route(auth()->user()->role . '.receipt.show', $receipt->id) }}"
                                                class="btn btn-info btn-sm">

                                                    View

                                                </a>

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="6" class="text-center">
                                                No Receipt Found
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>
                            @php
                                $totalReceipt = $detaildata->receipt->sum('qty');
                                $remainingTotal = ($detaildata->qty ?? 0) - $totalReceipt;
                            @endphp

                            <div class="mt-3 p-3 border rounded bg-light">
                                <strong>Total Receipt:</strong> {{ $totalReceipt ?? 0 }} |
                                <strong>Total Incoming:</strong> {{ $detaildata->qty ?? 0 }} |
                                <strong>Remaining:</strong> {{ $remainingTotal }}
                            </div>

                        </div>

                    </div>

                </div>

                @endif

            </div>

        </div>

    </div>

</div>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: '{{ session('success') }}',
        confirmButtonText: 'OK'
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: '{{ session('error') }}',
        confirmButtonText: 'OK'
    });
</script>
@endif

<script>

function enableEdit()
{
    document.querySelectorAll('.editable').forEach(el => {
        el.removeAttribute('readonly');
    });

    document.querySelectorAll('.editable-select').forEach(el => {
        el.removeAttribute('disabled');
    });

    document.getElementById('edit-btn').style.display = 'none';
    document.getElementById('save-btn').style.display = 'inline-block';
    document.getElementById('discard-btn').style.display = 'inline-block';
}

</script>

@endsection