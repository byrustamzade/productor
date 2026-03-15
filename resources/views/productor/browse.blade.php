@extends('voyager::master')

@section('page_title', __('voyager::generic.viewing') . ' Accepted packages')

@section('page_header')
    <div class="container-fluid">
        <h1 class="page-title">
            <i class="voyager-barbeque"></i> Accepted packages
        </h1>
        @include('voyager::multilingual.language-selector')
    </div>
@stop

@section('content')
    <div class="page-content browse container-fluid">
        <div class="col-md-12">
            <table id="dataTable" class="table table-hover">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Company</th>
                    <th>Parameters</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($productors as $key => $productor)
                    <tr>
                        <td>{{ $productor->id }}</td>
                        <td>{{ $productor->company->name ?? '' }}</td>
                        <td>
                            <a href="{{route('productors.show', $productor)}}" class="btn btn-primary">
                                Details
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
