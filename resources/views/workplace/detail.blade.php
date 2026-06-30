@extends('template')

@section('title', 'Work Team Detail')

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

            <div class="card-body">
                <form method="POST"
                      action="{{ route(auth()->user()->role . '.workplace.update', $detaildata->id) }}">

                    @csrf
                    @method('PUT')

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <h4 class="card-title mb-0">
                            Detail Work Team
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

                            <a href="{{ route(auth()->user()->role . '.workplace.index') }}"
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
                                <label>Work Team Name</label>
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
                                <label>Status</label>
                                <select name="active"
                                        class="form-control editable-select"
                                        disabled>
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

                    <div class="form-group mb-3">
                        <label>Description</label>
                        <textarea name="description"
                                  rows="4"
                                  class="form-control editable"
                                  readonly>{{ old('description', $detaildata->description) }}</textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label>Users</label>
                        @php
                            $selectedUsers = old('user_ids', $detaildata->users->pluck('id')->toArray());
                        @endphp
                        <select name="user_ids[]" 
                                id="user-select"
                                class="form-select"
                                multiple 
                                autocomplete="off"
                                placeholder="Select users...">
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ in_array($user->id, $selectedUsers) ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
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

                <div class="mt-2">
                    @if($detaildata->active)
                        <form action="{{ route(auth()->user()->role . '.workplace.archive', $detaildata->id) }}"
                              method="POST" 
                              class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">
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
                <form action="{{ route(auth()->user()->role . '.workplace.destroy', $detaildata->id) }}"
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
        // Inisialisasi Tom Select
        tomSelectInstance = new TomSelect("#user-select", {
            plugins: ['remove_button'],
            create: false,
            sortField: { field: "text", direction: "asc" }
        });

        // Kunci Tom Select di awal (karena ini halaman detail/view)
        tomSelectInstance.disable();
    });

    function enableEdit() {
        // Buka kunci input text dan textarea
        document.querySelectorAll('.editable').forEach(el => {
            el.removeAttribute('readonly');
        });

        // Buka kunci select status bawaan
        document.querySelectorAll('.editable-select').forEach(el => {
            el.removeAttribute('disabled');
        });

        // Buka kunci dropdown Tom Select untuk data user pivot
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