@extends('template')

@section('title', 'Create Asset')

@section('content')

<div class="row">

    <div class="col-lg-12 grid-margin stretch-card">

        <div class="card">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4 class="card-title mb-0">
                        Create Asset
                    </h4>

                    <a href="{{ route(auth()->user()->role . '.assets.index') }}"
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
                      action="{{ route(auth()->user()->role . '.assets.store') }}"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Asset Name
                                </label>

                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       value="{{ old('name') }}"
                                       required>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Asset Code
                                </label>

                                <input type="text"
                                       name="code_asset"
                                       class="form-control"
                                       value="{{ old('code_asset') }}"
                                       required>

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
                                        class="form-control"
                                        required>

                                    <option value="">
                                        Select Type
                                    </option>

                                    @foreach($assettypes as $type)

                                        <option value="{{ $type->id }}"
                                            {{ old('type_id') == $type->id ? 'selected' : '' }}>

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
                                       class="form-control"
                                       value="{{ old('purchase_price') }}"
                                       required>

                            </div>

                        </div>

                    </div>

                    <div class="form-group">

                        <label>
                            Asset Image
                        </label>

                        <input type="file"
                               name="image_assets"
                               class="form-control">

                    </div>

                    <div class="form-group">

                        <label>
                            Description
                        </label>

                        <textarea name="description"
                                  rows="5"
                                  class="form-control">{{ old('description') }}</textarea>

                    </div>

                    <div class="text-right">

                        <button type="submit"
                                class="btn btn-gradient-primary">

                            Save
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection