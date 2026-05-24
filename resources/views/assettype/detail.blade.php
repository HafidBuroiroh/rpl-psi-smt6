@extends('template')
@section('title', 'Asset Type')
@section('content')

<div class="row">

    <div class="col-lg-12 grid-margin stretch-card">

        <div class="card">

            <div class="card-body">
                <form method="POST"
                      action="{{ route(auth()->user()->role . '.assets-type.update', $detaildata->id) }}">

                    @csrf
                    @method('PUT')

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <h4 class="card-title mb-0">
                            Detail Assets Type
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

                            <a href="{{ route(auth()->user()->role . '.assets-type.index') }}"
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

                            <div class="form-group">

                                <label>
                                    Name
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
                                    Status
                                </label>

                                <select name="active"
                                        class="form-control"
                                        disabled>

                                    <option value="1"
                                        {{ $detaildata->active ? 'selected' : '' }}>

                                        Active
                                    </option>

                                    <option value="0"
                                        {{ !$detaildata->active ? 'selected' : '' }}>

                                        Non Active
                                    </option>

                                </select>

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
                                  value="{{ $detaildata->description }}"
                                  readonly>{{ $detaildata->description }}</textarea>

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

                </form>
                @if($detaildata->active)
                    <form action="{{ route(auth()->user()->role . '.assets-type.archive', $detaildata->id) }}"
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

                Are you sure want to delete this data?

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">

                    Cancel
                </button>

                <form action="{{ route(auth()->user()->role . '.assets-type.destroy', $detaildata->id) }}"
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

        document.getElementById('edit-btn').style.display = 'none';

        document.getElementById('save-btn').style.display = 'inline-block';

        document.getElementById('discard-btn').style.display = 'inline-block';
    }


</script>

@endsection