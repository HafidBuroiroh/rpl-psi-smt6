@extends('template')

@section('title', 'Detail Receipt')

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
                        Detail Receipt
                    </h4>

                    <div class="d-flex gap-2">

                        @if($detaildata->status == 'waiting')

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
                                  action="{{ route(auth()->user()->role . '.receipt.confirm', $detaildata->id) }}">

                                @csrf

                                <button type="submit"
                                        class="btn btn-primary btn-sm">

                                    Validate
                                </button>

                            </form>

                            <form method="POST"
                                action="{{ route(auth()->user()->role . '.receipt.cancel', $detaildata->id) }}">

                                @csrf

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Cancel this receipt?')">

                                    Cancel
                                </button>

                            </form>

                        @endif

                        <a href="{{ route(auth()->user()->role . '.receipt.index') }}"
                           class="btn btn-secondary btn-sm">

                            Back
                        </a>

                    </div>

                </div>

                {{-- FORM --}}
                <form id="update-form"
                      method="POST"
                      enctype="multipart/form-data"
                      action="{{ route(auth()->user()->role . '.receipt.update', $detaildata->id) }}">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>Receipt Number</label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ $detaildata->name }}"
                                       readonly>

                            </div>

                        </div>

                        <div class="col-md-6">

                    <div class="form-group mb-3">

                        <label>Status</label>
                        <div>
                            @if($detaildata->status == 'waiting')
                                <span class="badge bg-info p-2">Draft</span>

                            @elseif($detaildata->status == 'done')
                                <span class="badge bg-success p-2">Done</span>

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

                                <label>Receipt Qty</label>

                                <input type="number"
                                       name="qty"
                                       class="form-control editable"
                                       value="{{ $detaildata->qty }}"
                                       readonly>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>Incoming Reference</label>

                                <input type="text"
                                       class="form-control"
                                       value="{{ $detaildata->incoming->name ?? '-' }}"
                                       readonly>

                            </div>

                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>Incoming Qty</label>

                                <input type="text"
                                       class="form-control"
                                       value="{{ $detaildata->incoming->qty }}"
                                       readonly>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>Receive Document</label>

                                <input type="file"
                                    name="receive_doc"
                                    class="form-control editable"
                                    accept="image/*,application/pdf"
                                    disabled>

                                @if($detaildata->receive_doc)

                                    <div class="mt-2">

                                        @php
                                            $file = $detaildata->receive_doc;
                                            $ext = pathinfo($file, PATHINFO_EXTENSION);
                                        @endphp

                                        @if(in_array(strtolower($ext), ['jpg','jpeg','png','webp']))

                                            <img src="{{ asset('storage/' . $file) }}"
                                                class="img-fluid rounded border mt-2"
                                                style="max-height:200px;">

                                        @elseif(strtolower($ext) == 'pdf')

                                            <a href="{{ asset('storage/' . $file) }}"
                                            target="_blank"
                                            class="btn btn-sm btn-danger mt-2">
                                                View PDF
                                            </a>

                                        @else

                                            <a href="{{ asset('storage/' . $file) }}"
                                            target="_blank"
                                            class="btn btn-sm btn-info mt-2">
                                                Download File
                                            </a>

                                        @endif

                                    </div>

                                @endif
                            </div>

                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>Receiver</label>

                                <input type="text"
                                       class="form-control"
                                       value="{{ $detaildata->receiver->name ?? '-' }}"
                                       readonly>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>Receive Date</label>

                                <input type="text"
                                       class="form-control"
                                       value="{{ $detaildata->receive_date ?? '-' }}"
                                       readonly>

                            </div>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>Created At</label>

                                <input type="text"
                                       class="form-control"
                                       value="{{ $detaildata->created_at->format('Y-m-d H:i:s') }}"
                                       readonly>

                            </div>

                        </div>

                    </div>

                </form>

                {{-- SUMMARY --}}
                @php
                    $incomingQty = $detaildata->incoming->qty ?? 0;
                    $totalReceipt = $detaildata->qty;
                    $remaining = $incomingQty - $totalReceipt;
                @endphp

                <div class="mt-3 p-3 border rounded bg-light text-end">

                    <strong>Incoming Qty:</strong> {{ $incomingQty }}
                    <span class="mx-2">|</span>

                    <strong>Receipt Qty:</strong> {{ $totalReceipt }}
                    <span class="mx-2">|</span>

                    <strong>Remaining:</strong> {{ $remaining }}

                </div>
                @if($detaildata->status == 'done')

                    <hr>

                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active h4"
                                    data-bs-toggle="tab"
                                    data-bs-target="#asset-tag-tab"
                                    type="button">
                                Asset Tags
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content border border-top-0 p-3">

                        <div class="tab-pane fade show active" id="asset-tag-tab">

                            @php
                                $assetTags = \App\Models\AssetTag::where('incoming_source', $detaildata->incoming_id)->get();
                                $totalTags = $assetTags->count();
                            @endphp

                            <div class="table-responsive">

                                <table class="table table-bordered">

                                    <thead>
                                        <tr>
                                            <th>Tag Name</th>
                                            <th>Asset</th>
                                            <th>Status</th>
                                            <th>Current User</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @forelse($assetTags as $tag)

                                            <tr>
                                                <td>{{ $tag->name }}</td>

                                                <td>{{ $tag->asset->name ?? '-' }}</td>

                                                <td>
                                                    @if($tag->status == 'available')
                                                        <span class="badge bg-success">Available</span>
                                                    @elseif($tag->status == 'assign')
                                                        <span class="badge bg-warning">Assigned</span>
                                                    @elseif($tag->status == 'in_service')
                                                        <span class="badge bg-info">In Service</span>
                                                    @else
                                                        <span class="badge bg-danger">Dispose</span>
                                                    @endif
                                                </td>

                                                <td>{{ $tag->current_user->name ?? '-' }}</td>

                                                <td>{{ $tag->created_at }}</td>
                                            </tr>

                                        @empty

                                            <tr>
                                                <td colspan="5" class="text-center">
                                                    No Asset Tags Found
                                                </td>
                                            </tr>

                                        @endforelse

                                    </tbody>

                                </table>

                            </div>

                            <div class="mt-3 p-3 border rounded bg-light text-end">

                                <strong>Total Asset Tags:</strong> {{ $totalTags }}

                            </div>

                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

<script>
function enableEdit()
{
    document.querySelectorAll('.editable').forEach(el => {
        el.removeAttribute('readonly');
        el.removeAttribute('disabled');
    });

    document.getElementById('edit-btn').style.display = 'none';
    document.getElementById('save-btn').style.display = 'inline-block';
    document.getElementById('discard-btn').style.display = 'inline-block';
}
</script>

@endsection