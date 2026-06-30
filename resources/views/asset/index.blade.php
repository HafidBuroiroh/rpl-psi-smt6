@extends('template')

@section('title', 'Asset')

@section('content')

<div class="row mb-3">

    <div class="col-lg-12">

        <div class="d-flex justify-content-between align-items-center">

            <h4 class="mb-0">
                Assets
            </h4>

            @if(auth()->user()->role != 'staff')
                <a href="{{ route(auth()->user()->role . '.assets.create') }}"
                class="btn btn-gradient-primary btn-sm">
                    Create
                </a>
            @endif

        </div>

    </div>

</div>

<div class="row">

    @foreach($dataset as $data)

        <div class="col-xl-3 col-lg-4 col-md-6 grid-margin">

            <div class="card shadow-sm border-0 h-100"
                 style="cursor:pointer;"
                 onclick="window.location='{{ route(auth()->user()->role . '.assets.show', $data->id) }}'">

                <div class="card-body">

                    <div class="text-center mb-3">

                        @if($data->image_assets)

                            <img src="{{ asset('storage/' . $data->image_assets) }}"
                                 class="img-fluid rounded"
                                 style="height:180px; object-fit:cover; width:100%;">

                        @else

                            <div class="bg-light d-flex align-items-center justify-content-center rounded"
                                 style="height:180px;">

                                <i class="mdi mdi-package-variant"
                                   style="font-size:60px;"></i>

                            </div>

                        @endif

                    </div>

                    <div class="d-flex justify-content-between align-items-start mb-2">

                        <div>

                            <h5 class="mb-1">

                                {{ $data->name }}

                            </h5>

                            <small class="text-muted">

                                {{ $data->code_asset }}

                            </small>

                        </div>

                        @if($data->active)

                            <span class="badge badge-success">
                                Active
                            </span>

                        @else

                            <span class="badge badge-danger">
                                Archived
                            </span>

                        @endif

                    </div>

                    <div class="mb-2">

                        <small class="text-muted d-block">
                            Asset Type
                        </small>

                        <span>

                            {{ $data->assetType->name ?? '-' }}

                        </span>

                    </div>

                    <div class="mb-2">

                        <small class="text-muted d-block">
                            Brand
                        </small>

                        <span>

                            {{ $data->brand }}

                        </span>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">

                        <small class="text-muted">

                            {{ $data->created_at->format('Y-m-d') }}

                        </small>

                        <small class="text-muted">

                            {{ $data->creator->name ?? '-' }}

                        </small>

                    </div>

                </div>

            </div>

        </div>

    @endforeach

</div>

@endsection