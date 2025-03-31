@extends('main')
@section('page-title', 'Dashboard')
@section('main-content')
    <div class="container-fluid">
        <div class="row page-title">
            <div class="col-sm-6">
                <h3>Dashboard</h3>
            </div>
            <div class="col-sm-6">
                <nav>
                    <ol class="breadcrumb justify-content-sm-end align-items-center">
                        <li class="breadcrumb-item"> <a href="{{ route('dashboard') }}">
                                <svg class="svg-color">
                                    <use href="{{ asset('assets/svg/iconly-sprite.svg#Home') }}"></use>
                                </svg></a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid ecommerce-dashboard">
        <div class="row">
            <div class="col-xl-12">
                <h5>Welcome To ShopMate Admin Panel</h5>
                {{-- <div class="row">
                    <div class="col-md-4">
                        <div class="card progress-items">
                            <div class="card-header">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="d-flex gap-2">
                                            <h5 class="f-18 font-light">Total Family</h5>
                                        </div>
                                        <h3 class="f-26 f-w-600 mt-3">{{ $totalFamily }}</h3>
                                    </div>
                                    <div class="flex-shrink-0 bg-light-tertiary">
                                        <svg class="svg-w-31 fill-tertiary">
                                            <use
                                                href="{{ asset('assets/svg/iconly-sprite.svg#delivery-van') }}">
                                            </use>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card progress-items">
                            <div class="card-header">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="d-flex gap-2">
                                            <h5 class="f-18 font-light">Live Events</h5>
                                        </div>
                                        <h3 class="f-26 f-w-600 mt-3">{{ $totalEvent }}</h3>
                                    </div>
                                    <div class="flex-shrink-0 bg-light-secondary">
                                        <svg class="svg-w-30 fill-secondary">
                                            <use
                                                href="{{ asset('assets/svg/iconly-sprite.svg#order-product') }}">
                                            </use>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card progress-items">
                            <div class="card-header">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="d-flex gap-2">
                                            <h5 class="f-18 font-light">Upcoming Events</h5>
                                        </div>
                                        <h3 class="f-26 f-w-600 mt-3">{{ $totalEvent }}</h3>
                                    </div>
                                    <div class="flex-shrink-0 bg-light-tertiary">
                                        <svg class="svg-w-31 fill-tertiary">
                                            <use
                                                href="{{ asset('assets/svg/iconly-sprite.svg#delivery-van') }}">
                                            </use>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
@endsection
