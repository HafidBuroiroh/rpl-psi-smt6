@extends('template')
@section('title', 'Asset Type')
@section('content')


<div class="col-lg-12 grid-margin stretch-card">

    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="card-title mb-0">
                    Assets Type
                </h4>

                <a href="{{ route(auth()->user()->role . '.assets-type.create') }}"
                   class="btn btn-gradient-primary btn-sm">

                    Create
                </a>

            </div>

            <table class="table table-striped">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($dataset as $index => $data)

                    <tr style="cursor:pointer;"
                        onclick="window.location='{{ route(auth()->user()->role . '.assets-type.show', $data->id) }}'">

                        <td>{{ $index + 1 }}</td>

                        <td>{{ $data->name }}</td>

                        <td>{{ $data->description }}</td>

                        <td>{{ $data->created_at->format('Y-m-d H:i:s') }}</td>

                        <td>
                            @if($data->active)
                                <span class="badge badge-success">
                                    Active
                                </span>
                            @else
                                <span class="badge badge-danger">
                                    Non Active
                                </span>
                            @endif
                        </td>
                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection