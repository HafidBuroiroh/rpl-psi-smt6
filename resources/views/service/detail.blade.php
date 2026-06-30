@extends('template')

@section('title', 'Detail Asset Service')

@section('content')

<div class="row">

    <div class="col-lg-12 grid-margin stretch-card">

        <div class="card">

            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        {{ session('error') }}

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                                aria-label="Close"></button>
                    </div>
                @endif

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4 class="card-title mb-0">
                        {{ $detaildata->name }}
                    </h4>

                    <div class="d-flex gap-2">

                        @if($detaildata->status == 'draft')

                            <a href="{{ route(auth()->user()->role.'.service.edit',$detaildata->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form method="POST"
                                action="{{ route(auth()->user()->role.'.service.confirm',$detaildata->id) }}"
                                class="d-inline">

                                @csrf

                                <button type="submit" class="btn btn-success btn-sm">
                                    Confirm
                                </button>

                            </form>

                            <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#cancelModal">
                                Cancel
                            </button>

                        @endif

                        @if($detaildata->status == 'in_service')

                            <form method="POST"
                                  action="{{ route(auth()->user()->role.'.service.done',$detaildata->id) }}">

                                @csrf

                                <button class="btn btn-success btn-sm">
                                    Done Service
                                </button>

                            </form>

                        @endif

                        <a href="{{ route(auth()->user()->role.'.service.index') }}"
                           class="btn btn-secondary btn-sm">
                            Back
                        </a>

                    </div>

                </div>

                <div class="mb-4">

                    @if($detaildata->status == 'draft')
                        <span class="badge bg-secondary p-2">Draft</span>
                    @elseif($detaildata->status == 'in_service')
                        <span class="badge bg-warning p-2">In Service</span>
                    @elseif($detaildata->status == 'done_service')
                        <span class="badge bg-success p-2">Done Service</span>
                    @else
                        <span class="badge bg-danger p-2">Cancelled</span>
                    @endif

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group mb-3">
                            <label>Asset Tag</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->assetTag->name ?? '-' }}"
                                   readonly>
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group mb-3">
                            <label>Asset</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->assetTag->asset->name ?? '-' }}"
                                   readonly>
                        </div>

                    </div>

                </div>

                <div class="form-group mb-3">

                    <label>Reason</label>

                    <textarea class="form-control"
                              rows="4"
                              readonly>{{ $detaildata->reason }}</textarea>

                </div>

                <div class="form-group mb-3">

                    <label>Condition Asset</label>

                    <div>

                        @if($detaildata->condition_asset)

                            <a href="{{ asset('storage/'.$detaildata->condition_asset) }}"
                               target="_blank">

                                <img src="{{ asset('storage/'.$detaildata->condition_asset) }}"
                                     class="img-thumbnail"
                                     style="max-height:300px;">

                            </a>

                        @else

                            <span class="text-muted">
                                No Image
                            </span>

                        @endif

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group mb-3">
                            <label>Request By</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->requester->name ?? '-' }}"
                                   readonly>
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group mb-3">
                            <label>Approved By</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->approver->name ?? '-' }}"
                                   readonly>
                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group mb-3">
                            <label>Service Date</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->service_date }}"
                                   readonly>
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group mb-3">
                            <label>End Service Date</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->end_service_date ?? '-' }}"
                                   readonly>
                        </div>

                    </div>

                </div>

                <div class="form-group mb-3">

                    <label>Cost Service</label>

                    <input type="text"
                           class="form-control"
                           value="Rp {{ number_format($detaildata->cost_service,0,',','.') }}"
                           readonly>

                </div>

                @if($detaildata->status == 'cancel')

                    <div class="form-group">

                        <label>Reason Cancel</label>

                        <textarea class="form-control"
                                  rows="4"
                                  readonly>{{ $detaildata->reason_cancel }}</textarea>

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

@if($detaildata->status != 'done_service')

<div class="modal fade" id="cancelModal">

    <div class="modal-dialog">

        <form method="POST"
              action="{{ route(auth()->user()->role.'.service.cancel',$detaildata->id) }}">

            @csrf

            <div class="modal-content">

                <div class="modal-header">
                    <h5>Cancel Service</h5>
                </div>

                <div class="modal-body">

                    <textarea class="form-control"
                              name="reason_cancel"
                              required></textarea>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-danger">
                        Confirm Cancel
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endif

@endsection