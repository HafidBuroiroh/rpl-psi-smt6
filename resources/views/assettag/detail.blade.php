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
                        @if(!in_array($detaildata->status, ['in_service', 'dispose']))
                            <button type="button"
                                    class="btn btn-warning btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#serviceModal">
                                Send to Service
                            </button>

                            <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#disposeModal">
                                Dispose Asset
                            </button>

                        @endif

                        <a href="{{ route(auth()->user()->role . '.asset-tags.index') }}"
                        class="btn btn-secondary btn-sm">
                            Back
                        </a>

                    </div>

                </div>

                {{-- MAIN FORM --}}
                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group mb-3">

                            <label>Tag Name</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->name }}"
                                   readonly>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group mb-3">

                            <label>Status</label>
                            <div>
                                @if($detaildata->status == 'available')
                                    <span class="badge bg-success p-2">Available</span>

                                @elseif($detaildata->status == 'assign')
                                    <span class="badge bg-info p-2">Assigned</span>

                                @elseif($detaildata->status == 'in_service')
                                    <span class="badge bg-warning p-2">In Service</span>

                                @else
                                    <span class="badge bg-danger p-2">Dispose</span>
                                @endif
                            </div>

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group mb-3">

                            <label>Asset</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->asset->name ?? '-' }}"
                                   readonly>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group mb-3">

                            <label>Code Asset</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->asset->code_asset ?? '-' }}"
                                   readonly>

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group mb-3">

                            <label>Incoming Source</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->incoming->name ?? '-' }}"
                                   readonly>

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group mb-3">

                            <label>Last Assigned Date</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->last_assigned_date ?? '-' }}"
                                   readonly>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group mb-3">

                            <label>Last Service Date</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->last_service_date ?? '-' }}"
                                   readonly>

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group mb-3">

                            <label>Service Count</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->service_count }}"
                                   readonly>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group mb-3">

                            <label>Disposed At</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->disposed_at ?? '-' }}"
                                   readonly>

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group mb-3">

                            <label>Active</label>
                            <div>
                                @if($detaildata->active)
                                    <span class="badge bg-success p-2">Active</span>
                                @else
                                    <span class="badge bg-danger p-2">Inactive</span>
                                @endif
                            </div>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group mb-3">

                            <label>Created At</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $detaildata->created_at->format('Y-m-d H:i:s') }}"
                                   readonly>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="modal fade" id="serviceModal" tabindex="-1">
    <div class="modal-dialog">

        <form method="POST"
              enctype="multipart/form-data"
              action="{{ route(auth()->user()->role . '.asset-tags.service', $detaildata->id) }}">

            @csrf

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Send To Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Reason</label>
                        <textarea name="reason" class="form-control" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Cost</label>
                        <input type="number" name="cost_service" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Condition Asset</label>
                        <input type="file" name="condition_asset" class="form-control" accept="image/*">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-warning">Send</button>
                </div>

            </div>

        </form>

    </div>
</div>

<div class="modal fade" id="disposeModal" tabindex="-1">
    <div class="modal-dialog">

        <form method="POST"
              enctype="multipart/form-data"
              action="{{ route(auth()->user()->role . '.asset-tags.dispose', $detaildata->id) }}">

            @csrf

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Dispose Asset</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Reason</label>
                        <textarea name="reason" class="form-control" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Condition Asset</label>
                        <input type="file" name="condition_asset" class="form-control" accept="image/*">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger">Dispose</button>
                </div>

            </div>

        </form>

    </div>
</div>
@endsection