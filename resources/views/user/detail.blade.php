@extends('template')

@section('title', 'Detail User')

@section('content')

<div class="row">

    <div class="col-lg-12 grid-margin stretch-card">

        <div class="card">

            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4 class="card-title mb-0">
                        Detail User
                    </h4>

                    <div class="d-flex gap-2">

                        <button
                            id="edit-btn"
                            class="btn btn-warning btn-sm"
                            onclick="enableEdit()">

                            Edit

                        </button>

                        <button
                            form="update-form"
                            id="save-btn"
                            class="btn btn-primary btn-sm"
                            style="display:none">

                            Save

                        </button>

                        <button
                            id="discard-btn"
                            class="btn btn-light btn-sm"
                            style="display:none"
                            onclick="window.location.reload()">

                            Discard

                        </button>

                        <button
                            class="btn btn-info btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#passwordModal">

                            Change Password

                        </button>

                        <form
                            action="{{ route(auth()->user()->role.'.users.toggleStatus',$detaildata->id) }}"
                            method="POST">

                            @csrf

                            <button
                                class="btn btn-{{ $detaildata->status == 'active' ? 'danger' : 'success' }} btn-sm"
                                onclick="return confirm('Are you sure?')">

                                {{ $detaildata->status == 'active' ? 'Inactive' : 'Activate' }}

                            </button>

                        </form>

                        <a
                            href="{{ route(auth()->user()->role.'.users.index') }}"
                            class="btn btn-secondary btn-sm">

                            Back

                        </a>

                    </div>

                </div>

                <form
                    id="update-form"
                    method="POST"
                    action="{{ route(auth()->user()->role.'.users.update',$detaildata->id) }}">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-6">

                            <div class="mb-3">

                                <label>Name</label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control editable"
                                    value="{{ $detaildata->name }}"
                                    readonly>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="mb-3">

                                <label>Email</label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control editable"
                                    value="{{ $detaildata->email }}"
                                    readonly>

                            </div>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="mb-3">

                                <label>Phone Number</label>

                                <input
                                    type="text"
                                    name="phone_number"
                                    class="form-control editable"
                                    value="{{ $detaildata->phone_number }}"
                                    readonly>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="mb-3">

                                <label>Role</label>

                                <select
                                    name="role"
                                    class="form-select editable-select"
                                    disabled>

                                    <option value="admin" {{ $detaildata->role=='admin'?'selected':'' }}>Admin</option>

                                    <option value="pic" {{ $detaildata->role=='pic'?'selected':'' }}>PIC</option>

                                    <option value="staff" {{ $detaildata->role=='staff'?'selected':'' }}>Staff</option>

                                    <option value="guest" {{ $detaildata->role=='guest'?'selected':'' }}>Guest</option>

                                </select>

                            </div>

                        </div>

                    </div>

                    <hr>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="mb-3">

                                <label>Status</label>

                                <div>

                                    @if($detaildata->status=='active')

                                        <span class="badge bg-success">

                                            Active

                                        </span>

                                    @else

                                        <span class="badge bg-danger">

                                            Non Active

                                        </span>

                                    @endif

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="mb-3">

                                <label>Created At</label>

                                <input
                                    class="form-control"
                                    value="{{ $detaildata->created_at->format('Y-m-d H:i:s') }}"
                                    readonly>

                            </div>

                        </div>

                    </div>

                    <div class="mb-3">

                        <label>Workplaces</label>

                        <div>

                            @forelse($detaildata->workplaces as $workplace)

                                <span class="badge bg-primary me-1">

                                    {{ $workplace->name }}

                                </span>

                            @empty

                                -

                            @endforelse

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- Password Modal -->

<div
    class="modal fade"
    id="passwordModal">

    <div class="modal-dialog">

        <div class="modal-content">

            <form
                method="POST"
                action="{{ route(auth()->user()->role.'.users.changePassword',$detaildata->id) }}">

                @csrf

                <div class="modal-header">

                    <h5>

                        Change Password

                    </h5>

                    <button
                        class="btn-close"
                        data-bs-dismiss="modal">

                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label>New Password</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label>Confirm Password</label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        class="btn btn-primary">

                        Save

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

function enableEdit()
{
    document.querySelectorAll('.editable').forEach(function(item){

        item.removeAttribute('readonly');

    });

    document.querySelectorAll('.editable-select').forEach(function(item){

        item.removeAttribute('disabled');

    });

    document.getElementById('edit-btn').style.display='none';

    document.getElementById('save-btn').style.display='inline-block';

    document.getElementById('discard-btn').style.display='inline-block';
}

</script>

@endsection