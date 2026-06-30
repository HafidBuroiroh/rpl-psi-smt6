@extends('template')

@section('title', 'Assign Asset')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">

<div class="row">

    <div class="col-lg-12 grid-margin stretch-card">

        <div class="card">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4 class="card-title mb-0">
                        Create Asset Assignment
                    </h4>

                    <a href="{{ route(auth()->user()->role . '.assignment.index') }}"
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
                      action="{{ route(auth()->user()->role . '.assignment.store') }}">

                    @csrf

                    <div class="row">
                        
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Asset Tags</label>
                                <select name="asset_tag_id[]" id="asset-tag-select" class="form-select" multiple required>
                                    @foreach($assetTags as $tag)
                                        <option value="{{ $tag->id }}" {{ in_array($tag->id, old('asset_tag_id', [])) ? 'selected' : '' }}>
                                            {{ $tag->name }} {{ isset($tag->asset) ? '('.$tag->asset->name.')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Work Team</label>
                                <select name="workplace_id" id="workplace-select" class="form-select" required>
                                    <option value="">Search workplace...</option>
                                    @foreach($workplaces as $workplace)
                                        <option value="{{ $workplace->id }}" {{ old('workplace_id') == $workplace->id ? 'selected' : '' }}>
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
                                <label class="form-label">Assigned Date</label>
                                <input type="text" 
                                    class="form-control" 
                                    value="{{ now()->format('Y-m-d H:i') }}" 
                                    readonly>
                                
                                <input type="hidden" 
                                    name="assigned_date" 
                                    value="{{ old('assigned_date', now()->format('Y-m-d H:i:s')) }}">
                            </div>
                        </div>

                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            Save
                        </button>
                        <a href="{{ route(auth()->user()->role . '.assignment.index') }}"
                           class="btn btn-light">
                            Cancelx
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
        // Inisialisasi dropdown pencarian Asset Tag (Ditambahkan plugin remove_button)
        new TomSelect("#asset-tag-select", {
            plugins: ['remove_button'],
            create: false,
            sortField: { field: "text", direction: "asc" }
        });

        // Inisialisasi dropdown pencarian Workplace
        new TomSelect("#workplace-select", {
            create: false,
            sortField: { field: "text", direction: "asc" }
        });
    });
</script>

@endsection