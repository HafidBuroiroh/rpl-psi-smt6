@extends('template')
@section('title', 'Dashboard')
@section('content')

<div class="row">

    <div class="col-md-3 grid-margin stretch-card">
        <div class="card bg-gradient-primary text-white">
            <div class="card-body">
                <h4>Total Asset</h4>
                <h2>{{ $totalAssets }}</h2>
                <small>Master Asset</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 grid-margin stretch-card">
        <div class="card bg-gradient-success text-white">
            <div class="card-body">
                <h4>Total Asset Tag</h4>
                <h2>{{ $totalAssetTags }}</h2>
                <small>Physical Asset</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 grid-margin stretch-card">
        <div class="card bg-gradient-warning text-white">
            <div class="card-body">
                <h4>Incoming Draft</h4>
                <h2>{{ $incomingDraft }}</h2>
                <small>Waiting Confirm</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 grid-margin stretch-card">
        <div class="card bg-gradient-info text-white">
            <div class="card-body">
                <h4>Receipt Waiting</h4>
                <h2>{{ $receiptWaiting }}</h2>
                <small>Waiting Receive</small>
            </div>
        </div>
    </div>

</div>

<div class="row">

    <div class="col-md-3 grid-margin stretch-card">
        <div class="card bg-gradient-secondary text-white">
            <div class="card-body">
                <h4>Incoming Partial</h4>
                <h2>{{ $incomingPartial }}</h2>
                <small>Partially Received</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 grid-margin stretch-card">
        <div class="card bg-gradient-success text-white">
            <div class="card-body">
                <h4>Incoming Done</h4>
                <h2>{{ $incomingDone }}</h2>
                <small>Fully Received</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 grid-margin stretch-card">
        <div class="card bg-gradient-dark text-white">
            <div class="card-body">
                <h4>Assigned Asset</h4>
                <h2>{{ $assetAssigned }}</h2>
                <small>Used By Employee</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 grid-margin stretch-card">
        <div class="card bg-gradient-danger text-white">
            <div class="card-body">
                <h4>In Service</h4>
                <h2>{{ $assetService }}</h2>
                <small>Maintenance</small>
            </div>
        </div>
    </div>

</div>

@endsection