@php
    $isLogin = Auth::check();
    $routeName = Route::currentRouteName();
    $routes = ['pageNotFound','changePassword'];
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <title>@yield('page-title', 'Dashboard')</title>
    <meta name="base_url" content="{{ url('/') }}">
    <meta name="csrf_token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('assets/images/favicon/favicon.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon/favicon.png') }}" type="image/x-icon">
    <link href="{{ asset('assets/images/favicon/favicon.ico') }}" rel="icon" type="image/x-icon">
    <link href="{{ asset('assets/images/favicon/apple-touch-icon.png') }}" rel="apple-touch-icon">
    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100;200;300;400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet">
    @include('layout.common-styles')
</head>

<body>
    <!-- tap to top-->
    <div class="tap-top">
        <svg class="feather">
            <use href="{{ asset('assets/svg/feather-sprite.svg#arrow-up') }}"></use>
        </svg>
    </div>
    <!-- loader-->
    <div class="loader-wrapper">
        <div class="loader"></div>
    </div>
    <main class="{{ $isLogin && !in_array($routeName, $routes)?'page-wrapper compact-wrapper':'' }}" id="pageWrapper">
        @if ($isLogin && !in_array($routeName, $routes))
            @include('layout.header')
        @endif
        <div class="page-body-wrapper">
            @if ($isLogin && !in_array($routeName, $routes))
                @include('layout.sidebar')
            @endif
            <div class="page-body">
                @yield('main-content')
            </div>
            @if ($isLogin && !in_array($routeName, $routes))
                @include('layout.footer')
            @endif
        </div>
    </main>
    @include('layout.common-scripts')
    @include('layout.message')
</body>

</html>
