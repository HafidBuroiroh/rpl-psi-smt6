@extends('template')

@section('title', 'Create Work Team')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">

<div class="row">

    <div class="col-lg-12 grid-margin stretch-card">

        <div class="card">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4 class="card-title mb-0">
                        Create Work Team
                    </h4>

                    <a href="{{ route(auth()->user()->role . '.workplace.index') }}"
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
                      action="{{ route(auth()->user()->role . '.workplace.store') }}">

                    @csrf

                    <div class="form-group mb-3">

                        <label>Work Team Name</label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               required>

                    </div>

                    <div class="form-group mb-3">

                        <label>Description</label>

                        <textarea name="description"
                                  rows="4"
                                  class="form-control">{{ old('description') }}</textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Users</label>

                        <select name="user_ids[]" 
                                id="user-select"
                                class="form-select"
                                multiple 
                                autocomplete="off"
                                placeholder="Select users...">

                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ in_array($user->id, old('user_ids', [])) ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <div class="mt-4">

                        <button type="submit"
                                class="btn btn-primary">
                            Save
                        </button>

                        <a href="{{ route(auth()->user()->role . '.workplace.index') }}"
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
    // Langsung eksekusi tanpa bergantung pada jQuery template luar
    document.addEventListener("DOMContentLoaded", function() {
        new TomSelect("#user-select", {
            plugins: ['remove_button'], // Menambahkan tombol silang (x) untuk menghapus pilihan dengan mudah
            create: false,
            sortField: {
                field: "text",
                direction: "asc"
            }
        });
    });
</script>

@endsection