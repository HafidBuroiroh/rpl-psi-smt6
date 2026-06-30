@extends('template')

@section('title', 'Create Adjustment')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">

<div class="row">

    <div class="col-lg-12 grid-margin stretch-card">

        <div class="card">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4 class="card-title mb-0">
                        Create Adjustment
                    </h4>

                    <a href="{{ route(auth()->user()->role . '.adjustment.index') }}"
                       class="btn btn-secondary btn-sm">
                        Back
                    </a>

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

                <form method="POST"
                      action="{{ route(auth()->user()->role . '.adjustment.store') }}">

                    @csrf

                    <div class="row">

                        <div class="col-md-6">
                            <label class="form-label">
                                Type
                            </label>

                            <select name="type"
                                    class="form-select"
                                    required>

                                <option value="">
                                    Select Type
                                </option>

                                <option value="in"
                                    {{ old('type') == 'in' ? 'selected' : '' }}>
                                    Stock In
                                </option>

                                <option value="out"
                                    {{ old('type') == 'out' ? 'selected' : '' }}>
                                    Stock Out
                                </option>

                            </select>
                        </div>

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label class="form-label">
                                    Asset
                                </label>

                                <select name="asset_id"
                                        id="asset-select"
                                        class="form-select"
                                        required>

                                    <option value="">
                                        Search asset...
                                    </option>

                                    @foreach($assets as $asset)

                                        <option value="{{ $asset->id }}"
                                            {{ old('asset_id') == $asset->id ? 'selected' : '' }}>

                                            {{ $asset->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label class="form-label">
                                    Quantity
                                </label>

                                <input type="number"
                                       min="1"
                                       name="qty"
                                       class="form-control"
                                       value="{{ old('qty') }}"
                                       required>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label class="form-label">
                                    Cost
                                </label>

                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="cost"
                                       class="form-control"
                                       value="{{ old('cost', 0) }}"
                                       required>

                            </div>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-12">

                            <div class="form-group mb-3">

                                <label class="form-label">
                                    Reason
                                </label>

                                <textarea name="reason"
                                          rows="4"
                                          class="form-control"
                                          required>{{ old('reason') }}</textarea>

                            </div>

                        </div>

                    </div>

                    <div class="mt-4">

                        <button type="submit"
                                class="btn btn-primary">
                            Save
                        </button>

                        <a href="{{ route(auth()->user()->role . '.adjustment.index') }}"
                           class="btn btn-light">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function() {

    new TomSelect("#asset-select", {
        create: false,
        sortField: {
            field: "text",
            direction: "asc"
        }
    });

});

</script>

@endsection