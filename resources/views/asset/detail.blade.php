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
                                               class="form-control editable"
                                               readonly>

                                    </div>

                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6">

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

                                </div>

                                <div class="col-md-6">

                                    <div class="form-group">

                                        <label>
                                            Purchase Price
                                        </label>

                                        <input type="number"
                                               name="purchase_price"
                                               value="{{ $detaildata->purchase_price }}"
                                               class="form-control editable"
                                               readonly>

                                    </div>

                                </div>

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