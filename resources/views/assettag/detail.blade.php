@extends('template')

@section('title', 'Detail Asset Tag')

@section('content')

<div class="row">

    <div class="col-lg-12 grid-margin stretch-card">

        <div class="card">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4 class="card-title mb-0">
                        Detail Asset Tag
                    </h4>

                    <div class="d-flex gap-2 mt-3">

                        @if(!in_array($detaildata->status,['dispose','in_service']))

                            <button
                                class="btn btn-warning btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#serviceModal">

                                Send To Service

                            </button>

                            <button
                                class="btn btn-danger btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#disposeModal">

                                Dispose Asset

                            </button>

                        @endif

                        <a
                            href="{{ route(auth()->user()->role.'.asset-tags.index') }}"
                            class="btn btn-secondary btn-sm">

                            Back

                        </a>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label>Tag Name</label>

                            <input
                                class="form-control"
                                readonly
                                value="{{ $detaildata->name }}">

                        </div>

                    </div>

                    <div class="col-md-6">

                        <label>Status</label>

                        <div>

                            @switch($detaildata->status)

                                @case('available')

                                    <span class="badge bg-success p-2">

                                        Available

                                    </span>

                                @break

                                @case('assign')

                                    <span class="badge bg-primary p-2">

                                        Assigned

                                    </span>

                                @break

                                @case('in_service')

                                    <span class="badge bg-warning p-2">

                                        In Service

                                    </span>

                                @break

                                @default

                                    <span class="badge bg-danger p-2">

                                        Dispose

                                    </span>

                            @endswitch

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label>Asset Name</label>

                            <input
                                class="form-control"
                                readonly
                                value="{{ $detaildata->asset->name ?? '-' }}">

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label>Asset Code</label>

                            <input
                                class="form-control"
                                readonly
                                value="{{ $detaildata->asset->code_asset ?? '-' }}">

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label>Incoming Source</label>

                            <input
                                class="form-control"
                                readonly
                                value="{{ $detaildata->incoming->name ?? '-' }}">

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label>Purchase Date</label>

                            <input
                                class="form-control"
                                readonly
                                value="{{ $detaildata->purchase_date ?? '-' }}">

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label>Asset Age</label>

                            <input
                                class="form-control"
                                readonly
                                value="{{ $assetAge !== null ? $assetAge.' Years' : '-' }}">

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label>Assignment Count</label>

                            <input
                                class="form-control"
                                readonly
                                value="{{ $detaildata->assign_count }}">

                        </div>

                    </div>

                </div>
                                <div class="row">

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label>Last Assigned Date</label>

                            <input
                                class="form-control"
                                readonly
                                value="{{ $detaildata->last_assigned_date ?? '-' }}">

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label>Last Return Date</label>

                            <input
                                class="form-control"
                                readonly
                                value="{{ $detaildata->last_return_date ?? '-' }}">

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label>Last Service Date</label>

                            <input
                                class="form-control"
                                readonly
                                value="{{ $detaildata->last_service_date ?? '-' }}">

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label>Disposed At</label>

                            <input
                                class="form-control"
                                readonly
                                value="{{ $detaildata->disposed_at ?? '-' }}">

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label>Service Count</label>

                            <input
                                class="form-control"
                                readonly
                                value="{{ $detaildata->service_count }}">

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label>Decision Score</label>

                            <input
                                class="form-control fw-bold"
                                readonly
                                value="{{ number_format($detaildata->decision_score,2) }}">

                        </div>

                    </div>

                </div>

                <hr>

                <h5 class="mb-3">

                    Decision Support System

                </h5>

                <div class="row">

                    <div class="col-md-6">

                        <label>Recommendation</label>

                        <div>

                            @switch($detaildata->recommendation)

                                @case('sangat_layak')

                                    <span class="badge bg-success p-2">

                                        Sangat Layak

                                    </span>

                                @break

                                @case('layak')

                                    <span class="badge bg-primary p-2">

                                        Layak

                                    </span>

                                @break

                                @case('butuh_penggantian')

                                    <span class="badge bg-warning text-dark p-2">

                                        Butuh Penggantian

                                    </span>

                                @break

                                @default

                                    <span class="badge bg-danger p-2">

                                        Dispose

                                    </span>

                            @endswitch

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label>Last Evaluation</label>

                            <input
                                class="form-control"
                                readonly
                                value="{{ $detaildata->evaluation_date ?? '-' }}">

                        </div>

                    </div>

                </div>

                <div class="mb-4">

                    <label class="mb-2">

                        Asset Health Score

                    </label>

                    <div class="progress" style="height:28px;">

                        <div

                            class="progress-bar

                            @if($detaildata->decision_score>=85)

                                bg-success

                            @elseif($detaildata->decision_score>=70)

                                bg-primary

                            @elseif($detaildata->decision_score>=40)

                                bg-warning

                            @else

                                bg-danger

                            @endif"

                            role="progressbar"

                            style="width: {{ $detaildata->decision_score }}%;">

                            {{ number_format($detaildata->decision_score,1) }}%

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <label>Active</label>

                        <div>

                            @if($detaildata->active)

                                <span class="badge bg-success p-2">

                                    Active

                                </span>

                            @else

                                <span class="badge bg-danger p-2">

                                    Inactive

                                </span>

                            @endif

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label>Created At</label>

                            <input
                                class="form-control"
                                readonly
                                value="{{ $detaildata->created_at->format('d M Y H:i') }}">

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection