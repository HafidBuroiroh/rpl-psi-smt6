@extends('template')

@section('title', 'Detail Adjustment')

@section('content')

<div class="row">

    <div class="col-lg-12 grid-margin stretch-card">

        <div class="card">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4 class="card-title mb-0">
                        Detail Adjustment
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
                                  action="{{ route(auth()->user()->role . '.adjustment.confirm', $detaildata->id) }}">

                                @csrf

                                <button type="submit"
                                        class="btn btn-success btn-sm">
                                    Confirm
                                </button>

                            </form>

                        @endif

                        @if(!in_array($detaildata->status, ['done', 'cancel']))

                            <form method="POST"
                                  action="{{ route(auth()->user()->role . '.adjustment.cancel', $detaildata->id) }}">

                                @csrf

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Cancel this adjustment?')">
                                    Cancel
                                </button>

                            </form>

                        @endif

                        <a href="{{ route(auth()->user()->role . '.adjustment.index') }}"
                           class="btn btn-secondary btn-sm">
                            Back
                        </a>

                    </div>

                </div>

                <form id="update-form"
                      method="POST"
                      action="{{ route(auth()->user()->role . '.adjustment.update', $detaildata->id) }}">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>
                                    Adjustment Number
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

                                <div>

                                    @if($detaildata->status == 'draft')

                                        <span class="badge bg-warning p-2">
                                            Draft
                                        </span>

                                    @elseif($detaildata->status == 'done')

                                        <span class="badge bg-success p-2">
                                            Done
                                        </span>

                                    @else

                                        <span class="badge bg-danger p-2">
                                            Cancel
                                        </span>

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

                                    @foreach($assets as $asset)

                                        <option value="{{ $asset->id }}"
                                            {{ $detaildata->asset_id == $asset->id ? 'selected' : '' }}>

                                            {{ $asset->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label>
                                    Type
                                </label>

                                <select name="type"
                                        class="form-control editable-select"
                                        disabled>

                                    <option value="in"
                                        {{ $detaildata->type == 'in' ? 'selected' : '' }}>
                                        Stock In
                                    </option>

                                    <option value="out"
                                        {{ $detaildata->type == 'out' ? 'selected' : '' }}>
                                        Stock Out
                                    </option>

                                </select>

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
                            Reason
                        </label>

                        <textarea name="reason"
                                  rows="4"
                                  class="form-control editable"
                                  readonly>{{ $detaildata->reason }}</textarea>

                    </div>

                    @if($detaildata->status == 'cancel' && $detaildata->reason_cancel)

                        <div class="form-group mb-3">

                            <label>
                                Cancel Reason
                            </label>

                            <textarea class="form-control"
                                      rows="3"
                                      readonly>{{ $detaildata->reason_cancel }}</textarea>

                        </div>

                    @endif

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

                    <div class="tab-pane fade show active"
                        id="asset-tag-tab">

                        <div class="table-responsive">

                            <table class="table table-bordered">

                                <thead>

                                    <tr>

                                        <th>Asset Tag</th>
                                        <th>Asset</th>
                                        <th>Status</th>
                                        <th>Type</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @forelse($detaildata->assetTag as $tag)

                                        <tr>

                                            <td>
                                                {{ $tag->name }}
                                            </td>

                                            <td>
                                                {{ $tag->asset->name ?? '-' }}
                                            </td>

                                            <td>

                                                @if($tag->status == 'available')

                                                    <span class="badge bg-success">
                                                        Available
                                                    </span>

                                                @elseif($tag->status == 'assigned')

                                                    <span class="badge bg-primary">
                                                        Assigned
                                                    </span>

                                                @elseif($tag->status == 'dispose')

                                                    <span class="badge bg-danger">
                                                        Dispose
                                                    </span>

                                                @else

                                                    <span class="badge bg-secondary">
                                                        {{ ucfirst($tag->status) }}
                                                    </span>

                                                @endif

                                            </td>

                                            <td>

                                                @if($detaildata->type == 'in')

                                                    <span class="badge bg-success">
                                                        Stock In
                                                    </span>

                                                @else

                                                    <span class="badge bg-danger">
                                                        Stock Out
                                                    </span>

                                                @endif

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="4"
                                                class="text-center">

                                                No Asset Tag Found

                                            </td>

                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                            <div class="mt-3 p-3 border rounded bg-light">

                                <strong>Total Asset Tags:</strong>
                                {{ $detaildata->assetTag->count() }}

                                |

                                <strong>Adjustment Qty:</strong>
                                {{ $detaildata->qty }}

                                |

                                <strong>Type:</strong>

                                @if($detaildata->type == 'in')
                                    Stock In
                                @else
                                    Stock Out
                                @endif

                            </div>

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