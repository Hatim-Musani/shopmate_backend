@extends('main')
@section('page-title', 'Page not found')
@section('main-content')
    <div class="error-wrapper">
        <div class="container">
            <div class="col-md-8 offset-md-2">
                <h3>Oops! This Page is Not Found.</h3>
                <p class="sub-content">The page you are attempting to reach is currently not available. This may be because the page does not exist or has been moved.</p>
                <a class="btn btn-primary" href="{{ url()->previous() }}">BACK TO PREVIOUS PAGE</a>
                <a class="btn btn-primary ms-2" href="{{ route('dashboard') }}">GO TO DASHBOARD</a>
            </div>
        </div>
    </div>
@endsection
