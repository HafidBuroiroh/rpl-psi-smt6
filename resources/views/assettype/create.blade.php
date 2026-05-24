@extends('template')
@section('title', 'Asset Type')
@section('content')

<div class="row">

    <div class="col-lg-12 grid-margin stretch-card">

        <div class="card">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4 class="card-title mb-0">
                        Create Assets Type
                    </h4>

                    <a href="{{ route(auth()->user()->role . '.assets-type.index') }}"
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
                      action="{{ route(auth()->user()->role . '.assets-type.store') }}">

                    @csrf

                    <div class="form-group">

                        <label>
                            Name
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               required>

                    </div>

                    <div class="form-group">

                        <label>
                            Description
                        </label>

                        <textarea name="description"
                                  rows="5"
                                  class="form-control">{{ old('description') }}</textarea>

                    </div>

                    <div class="mt-4">

                        <button type="submit"
                                class="btn btn-gradient-primary me-2">

                            Save
                        </button>

                        <a href="{{ route(auth()->user()->role . '.assets-type.index') }}"
                           class="btn btn-light">

                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection