@extends('voyager.master')

@section('content')
    @routes
    <div id="main-app">
        <div class="page-content browse container-fluid">
            @inertia
        </div>
    </div>
@endsection
