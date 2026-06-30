@extends('template')

@section('title', 'Detail Asset Dispose')

@section('content')

<div class="row">

    <div class="col-lg-12 grid-margin stretch-card">

        <div class="card">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4 class="card-title mb-0">
                        {{ $detaildata->name }}
                    </h4>

                    <div class="d-flex gap-2">

                        @if($detaildata->status == 'draft')

                            <a href="{{ route(auth()->user()->role.'.dispose.edit',$detaildata->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#cancelModal">
                                Cancel
                            </button>

                            <form method="POST"
                                  action="{{ route(auth()->user()->role.'.dispose.done',$detaildata->id) }}">

                                @csrf

                                <button class="btn btn-danger btn-sm">
                                    Dispose Asset
                                </button>

                            </form>

                        @endif

                        <a href="{{ route(auth()->user()->role.'.dispose.index') }}"
                           class="btn btn-secondary btn-sm">
                            Back
                        </a>

                    </div>

                </div>

                {{-- STATUS BAR --}}

                <div class="mb-4">

                    @if($detaildata->status == 'draft')

                        <span class="badge bg-secondary p-2">
                            Draft
                        </span>

                    @elseif($detaildata->status == 'done')

                        <span class="badge bg-success p-2">
                            Disposed
                        </span>

                    @else

                        <span class="badge bg-danger p-2">
                            Cancelled
                        </span>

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

                    <label>Reason Dispose</label>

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
                                   value="{{ $detaildata->requester->name}}"
                                   readonly>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group mb-3">

                            <label>Approved By</label>

                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->disposer->name ?? '-' }}"
                                   readonly>

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group mb-3">

                            <label>Dispose By</label>

                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->disposer->name ?? '-' }}"
                                   readonly>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group mb-3">

                            <label>Dispose Date</label>

                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->dispose_date ?? '-' }}"
                                   readonly>

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group mb-3">

                            <label>Created At</label>

                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->created_at }}"
                                   readonly>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group mb-3">

                            <label>Updated At</label>

                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->updated_at }}"
                                   readonly>

                        </div>

                    </div>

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

@if($detaildata->status == 'draft')

<div class="modal fade"
     id="cancelModal">

    <div class="modal-dialog">

        <form method="POST"
              action="{{ route(auth()->user()->role.'.dispose.cancel',$detaildata->id) }}">

            @csrf

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Cancel Dispose
                    </h5>

                </div>

                <div class="modal-body">

                    <div class="form-group">

                        <label>Reason Cancel</label>

                        <textarea class="form-control"
                                  name="reason_cancel"
                                  rows="4"
                                  required></textarea>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Close
                    </button>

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