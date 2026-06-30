@extends('template')

@section('title', 'Asset Assignment Detail')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<style>
    /* Styling tambahan agar Tom Select terlihat 'disabled' secara visual sebelum tombol Edit diklik */
    .ts-wrapper.disabled .ts-control {
        background-color: #e9ecef !important;
        opacity: 1;
        cursor: not-allowed;
    }
</style>

<div class="row">

    <div class="col-lg-12 grid-margin stretch-card">

        <div class="card">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card-body">
                <form method="POST"
                      action="{{ route(auth()->user()->role . '.assignment.update', $detaildata->id) }}">

                    @csrf
                    @method('PUT')

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <h4 class="card-title mb-0">
                            Detail Asset Assignment
                        </h4>

                        <div>
                            <button type="button"
                                    id="edit-btn"
                                    class="btn btn-warning btn-sm"
                                    onclick="enableEdit()">
                                Edit
                            </button>

                            <button type="submit"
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

                            <a href="{{ route(auth()->user()->role . '.assignment.index') }}"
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

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Assignment Name</label>
                                <input type="text"
                                       name="name"
                                       value="{{ old('name', $detaildata->name) }}"
                                       class="form-control editable"
                                       readonly
                                       required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Workplace</label>
                                <select name="workplace_id"
                                        class="form-control editable-select"
                                        disabled
                                        required>
                                    @foreach($workplaces as $workplace)
                                        <option value="{{ $workplace->id }}" {{ old('workplace_id', $detaildata->workplace_id) == $workplace->id ? 'selected' : '' }}>
                                            {{ $workplace->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Assigned Date</label>
                                <input type="datetime-local"
                                       name="assigned_date"
                                       value="{{ old('assigned_date', \Carbon\Carbon::parse($detaildata->assigned_date)->format('Y-m-d\TH:i')) }}"
                                       class="form-control editable"
                                       readonly
                                       required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Returned Date</label>
                                <input type="datetime-local"
                                       name="returned_date"
                                       value="{{ old('returned_date', $detaildata->returned_date ? \Carbon\Carbon::parse($detaildata->returned_date)->format('Y-m-d\TH:i') : '') }}"
                                       class="form-control editable"
                                       readonly>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Status</label>
                                <select name="status"
                                        class="form-control editable-select"
                                        disabled
                                        required>
                                    <option value="assign" {{ old('status', $detaildata->status) == 'assign' ? 'selected' : '' }}>
                                        Assign
                                    </option>
                                    <option value="return" {{ old('status', $detaildata->status) == 'return' ? 'selected' : '' }}>
                                        Return
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Is Active</label>
                                <select name="active"
                                        class="form-control editable-select"
                                        disabled
                                        required>
                                    <option value="1" {{ old('active', $detaildata->active) == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="0" {{ old('active', $detaildata->active) == 0 ? 'selected' : '' }}>
                                        Non Active
                                    </option>
                                </select>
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

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Updated At</label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ $detaildata->updated_at->format('Y-m-d H:i:s') }}"
                                       readonly>
                            </div>
                        </div>

                    </div>

                </form>
                <ul class="nav nav-tabs mt-4" id="assignmentTabs" role="tablist">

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
                                        <th>Assign Count</th>
                                        <th>Last Assigned</th>
                                        <th>Action</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach($detaildata->assetTags as $tag)

                                        <tr>

                                            <td>{{ $tag->name }}</td>
                                            <td>{{ $tag->asset->name ?? '-' }}</td>

                                            <td>
                                                <span class="badge bg-primary">
                                                    Assigned
                                                </span>
                                            </td>

                                            <td>{{ $tag->assign_count }}</td>

                                            <td>
                                                {{ $tag->last_assigned_date }}
                                            </td>

                                            <td>

                                                <form method="POST"
                                                    action="{{ route(auth()->user()->role.'.assignment.remove-line', [$detaildata->id, $tag->id]) }}"
                                                    onsubmit="return confirm('Return Asset ?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button class="btn btn-warning btn-sm">
                                                        Return
                                                    </button>

                                                </form>

                                            </td>

                                        </tr>

                                    @endforeach

                                    {{-- Add Line ala Odoo --}}
                                    <tr>

                                        <form method="POST"
                                            action="{{ route(auth()->user()->role.'.assignment.add-line', $detaildata->id) }}">

                                            @csrf

                                            <td>

                                                <select name="asset_tag_id"
                                                        class="form-select"
                                                        required>

                                                    <option value="">
                                                        Add a line...
                                                    </option>

                                                    @foreach($assetTags->where('status','available') as $tag)

                                                        <option value="{{ $tag->id }}">
                                                            {{ $tag->name }}
                                                        </option>

                                                    @endforeach

                                                </select>

                                            </td>

                                            <td colspan="4"></td>

                                            <td>

                                                <button class="btn btn-success btn-sm">
                                                    Add
                                                </button>

                                            </td>

                                        </form>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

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
                <h5 class="modal-title">Delete Confirmation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure want to delete this data?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route(auth()->user()->role . '.assignment.destroy', $detaildata->id) }}"
                      method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    let tomSelectInstance;

    document.addEventListener("DOMContentLoaded", function() {
        // Inisialisasi Tom Select untuk Asset Tags
        tomSelectInstance = new TomSelect("#tag-select", {
            plugins: ['remove_button'],
            create: false,
            sortField: { field: "text", direction: "asc" }
        });

        // Kunci Tom Select di awal (karena ini halaman detail/view)
        tomSelectInstance.disable();
    });

    function enableEdit() {
        // Buka kunci input text dan datetime-local
        document.querySelectorAll('.editable').forEach(el => {
            el.removeAttribute('readonly');
        });

        // Buka kunci select status bawaan (Workplace, Status, Is Active)
        document.querySelectorAll('.editable-select').forEach(el => {
            el.removeAttribute('disabled');
        });

        // Buka kunci dropdown Tom Select untuk data asset tag pivot
        if (tomSelectInstance) {
            tomSelectInstance.enable();
        }

        // Atur visibilitas tombol tindakan
        document.getElementById('edit-btn').style.display = 'none';
        document.getElementById('save-btn').style.display = 'inline-block';
        document.getElementById('discard-btn').style.display = 'inline-block';
    }
</script>

@endsection