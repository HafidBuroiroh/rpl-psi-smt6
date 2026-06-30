@extends('template')

@section('title', 'Detail Asset')

@section('content')

<div class="row">

    <div class="col-lg-12 grid-margin stretch-card">

        <div class="card">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4 class="card-title mb-0">
                        Detail Asset
                    </h4>

                    <div class="d-flex gap-2">

                        @if(auth()->user()->role != 'staff')

                            <button type="button"
                                    id="edit-btn"
                                    class="btn btn-warning btn-sm"
                                    onclick="enableEdit()">
                                Edit
                            </button>

                            <button type="button"
                                    class="btn btn-primary btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#incomingModal">
                                Generate Incoming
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

                            @if($detaildata->active)
                                <form action="{{ route(auth()->user()->role . '.assets.archive', $detaildata->id) }}"
                                    method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Archive
                                    </button>
                                </form>
                            @else
                                <button type="button"
                                        class="btn btn-danger btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal">
                                    Delete
                                </button>
                            @endif

                        @endif

                        <a href="{{ route(auth()->user()->role . '.assets.index') }}"
                           class="btn btn-secondary btn-sm">

                            Back
                        </a>

                    </div>

                </div>

                @if ($errors->any())

                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            @foreach ($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                <form id="update-form"
                      method="POST"
                      enctype="multipart/form-data"
                      action="{{ route(auth()->user()->role . '.assets.update', $detaildata->id) }}">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-4">

                            <div class="text-center mb-4">

                                @if($detaildata->image_assets)

                                    <img src="{{ asset('storage/' . $detaildata->image_assets) }}"
                                         class="img-fluid rounded border"
                                         style="height:300px; width:100%; object-fit:cover;"
                                         id="preview-image">

                                @else

                                    <div class="bg-light rounded d-flex align-items-center justify-content-center border"
                                         style="height:300px;">

                                        <i class="mdi mdi-package-variant"
                                           style="font-size:80px;"></i>

                                    </div>

                                @endif

                            </div>

                            <div class="form-group">

                                <label>
                                    Change Image
                                </label>

                                <input type="file"
                                       name="image_assets"
                                       class="form-control editable-file"
                                       disabled>

                            </div>

                        </div>

                        <div class="col-md-8">

                            <div class="row">

                                <div class="col-md-6">

                                    <div class="form-group">

                                        <label>
                                            Asset Name
                                        </label>

                                        <input type="text"
                                               name="name"
                                               value="{{ $detaildata->name }}"
                                               class="form-control editable"
                                               readonly>

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="form-group">

                                        <label>
                                            Asset Code
                                        </label>

                                        <input type="text"
                                               name="code_asset"
                                               value="{{ $detaildata->code_asset }}"
                                               class="form-control"
                                               readonly>

                                    </div>

                                </div>

                            </div>

                            <div class="form-group">

                                <label>
                                    Asset Type
                                </label>

                                <select name="type_id"
                                        class="form-control editable-select"
                                        disabled>

                                    @foreach($assettypes as $type)

                                        <option value="{{ $type->id }}"
                                            {{ $detaildata->type_id == $type->id ? 'selected' : '' }}>

                                            {{ $type->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="form-group">

                                <label>
                                    Description
                                </label>

                                <textarea name="description"
                                          rows="5"
                                          class="form-control editable"
                                          readonly>{{ $detaildata->description }}</textarea>

                            </div>

                            <div class="row">

                                <div class="col-md-6">

                                    <div class="form-group">

                                        <label>
                                            Status
                                        </label>

                                        <input type="text"
                                               class="form-control"
                                               value="{{ $detaildata->active ? 'Active' : 'Archived' }}"
                                               readonly>

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="form-group">

                                        <label>
                                            Created By
                                        </label>

                                        <input type="text"
                                               class="form-control"
                                               value="{{ $detaildata->creator->name ?? '-' }}"
                                               readonly>

                                    </div>

                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6">

                                    <div class="form-group">

                                        <label>
                                            Created At
                                        </label>

                                        <input type="text"
                                               class="form-control"
                                               value="{{ $detaildata->created_at->format('Y-m-d H:i:s') }}"
                                               readonly>

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="form-group">

                                        <label>
                                            Updated At
                                        </label>

                                        <input type="text"
                                               class="form-control"
                                               value="{{ $detaildata->updated_at->format('Y-m-d H:i:s') }}"
                                               readonly>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </form>
                <ul class="nav nav-tabs" role="tablist">

                    <li class="nav-item">
                        <button class="nav-link active"
                                data-bs-toggle="tab"
                                data-bs-target="#tag-tab"
                                type="button">
                            Asset Tags ({{ $detaildata->tag->count() }})
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link"
                                data-bs-toggle="tab"
                                data-bs-target="#incoming-tab"
                                type="button">
                            Incoming
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link"
                                data-bs-toggle="tab"
                                data-bs-target="#receipt-tab"
                                type="button">
                            Receipts
                        </button>
                    </li>

                </ul>
                <div class="tab-content border border-top-0 p-3">
                    <div class="tab-pane fade" id="receipt-tab">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Receipt</th>
                                    <th>Qty</th>
                                    <th>Status</th>
                                    <th>Receiver</th>
                                    <th>Date</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($detaildata->receipt->where('status', 'waiting')->sortByDesc('id') as $i => $receipt)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $receipt->name }}</td>
                                        <td>{{ $receipt->qty }}</td>

                                        <td>
                                            <span class="badge bg-warning">Waiting</span>
                                        </td>

                                        <td>{{ $receipt->receiver->name ?? '-' }}</td>
                                        <td>{{ $receipt->receive_date ?? '-' }}</td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No Waiting Receipt</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                    </div>
                    <div class="tab-pane fade show active" id="tag-tab">

                        <div class="mb-3 p-2 bg-light border rounded">
                            <strong>Total Tag:</strong> {{ $detaildata->tag->count() }}
                        </div>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tag Name</th>
                                    <th>Status</th>
                                    <th>Active</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($detaildata->tag->sortByDesc('id') as $i => $tag)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $tag->name }}</td>

                                        <td>
                                            @if($tag->status == 'available')
                                                <span class="badge bg-success">Available</span>
                                            @elseif($tag->status == 'assign')
                                                <span class="badge bg-primary">Assign</span>
                                            @elseif($tag->status == 'in_service')
                                                <span class="badge bg-warning">Service</span>
                                            @else
                                                <span class="badge bg-danger">Dispose</span>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="badge {{ $tag->active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $tag->active ? 'Yes' : 'No' }}
                                            </span>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No Tag Found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                    </div>
                    <div class="tab-pane fade" id="incoming-tab">

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Incoming</th>
                                    <th>Qty</th>
                                    <th>Status</th>
                                    <th>Vendor</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($detaildata->incoming->sortByDesc('id')->whereIn('status', ['draft', 'waiting']) as $i => $in)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $in->name }}</td>
                                        <td>{{ $in->qty }}</td>

                                        <td>
                                            <span class="badge bg-info">
                                                {{ ucfirst($in->status) }}
                                            </span>
                                        </td>

                                        <td>{{ $in->vendor ?? '-' }}</td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No Active Incoming</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

<div class="modal fade"
     id="deleteModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Delete Confirmation
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                Are you sure want to delete this asset?

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">

                    Cancel
                </button>

                <form action="{{ route(auth()->user()->role . '.assets.destroy', $detaildata->id) }}"
                      method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger">

                        Delete
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<div class="modal fade"
     id="incomingModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog">

        <div class="modal-content">

            <form method="POST"
                  action="{{ route(auth()->user()->role . '.assets.generate-incoming', $detaildata->id) }}">

                @csrf

                <div class="modal-header">

                    <h5 class="modal-title">
                        Generate Incoming Asset
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <input type="hidden"
                           name="asset_id"
                           value="{{ $detaildata->id }}">

                    <div class="mb-3">

                        <label class="form-label">
                            Asset
                        </label>

                        <input type="text"
                               class="form-control"
                               value="{{ $detaildata->name }}"
                               readonly>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Qty
                        </label>

                        <input type="number"
                               name="qty"
                               min="1"
                               value="1"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Vendor
                        </label>

                        <input type="text"
                               name="vendor"
                               value="{{ old('vendor') }}"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Cost
                        </label>

                        <input type="number"
                               name="cost"
                               min="1"
                               value="{{ old('cost') }}"
                               class="form-control"
                               required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                        Cancel
                    </button>

                    <button type="submit"
                            class="btn btn-success">

                        Generate
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

    function enableEdit() {

        document.querySelectorAll('.editable').forEach(el => {
            el.removeAttribute('readonly');
        });

        document.querySelectorAll('.editable-select').forEach(el => {
            el.removeAttribute('disabled');
        });

        document.querySelectorAll('.editable-file').forEach(el => {
            el.removeAttribute('disabled');
        });

        document.getElementById('edit-btn').style.display = 'none';

        document.getElementById('save-btn').style.display = 'inline-block';

        document.getElementById('discard-btn').style.display = 'inline-block';
    }

</script>

@endsection