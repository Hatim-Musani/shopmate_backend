@extends('main')
@section('page-title', 'Change Password')
@section('main-content')
    <div class="container-fluid p-0">
        <div class="row m-0">
            <div class="col-12 p-0">
                <div class="login-card login-dark">
                    <div>
                        <div class="login-main">
                            <div class="logo">
                                <img class="img-fluid for-light" src="{{ asset('assets/images/logo/logo.png') }}" alt="looginpage">
                                <img class="img-fluid for-dark m-auto" src="{{ asset('assets/images/logo/dark-logo.png') }}" alt="logo">
                            </div>
                            <form class="theme-form default_form" action="{{ route('changePassword.perform') }}" method="POST">
                                @csrf
                                <h2 class="text-center mb-2">Reset Your Password</h2>
                                <div class="form-group">
                                    <label class="col-form-label">Old Password <span class="text-danger">*</span></label>
                                    <div class="form-input position-relative">
                                        <input class="form-control no-icon" type="password" name="old_password" id="old_password" placeholder="*********">
                                        <div class="invalid-feedback"></div>
                                        <div class="show-hide"><span class="show"> </span></div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label">New Password <span class="text-danger">*</span></label>
                                    <div class="form-input position-relative">
                                        <input class="form-control no-icon" type="password" name="new_password" id="new_password" placeholder="*********">
                                        <div class="invalid-feedback"></div>
                                        <div class="show-hide"><span class="show"> </span></div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label">Confirm New Password <span class="text-danger">*</span></label>
                                    <div class="form-input position-relative">
                                        <input class="form-control no-icon" type="password" name="confirm_password" id="confirm_password" placeholder="*********">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="form-group mb-0 checkbox-checked">
                                    <div class="text-end mt-3">
                                        <button class="btn btn-primary btn-block w-100 text-white" type="submit">Submit </button>
                                    </div>
                                </div>
                                <p class="mt-4 mb-0"><a class="ms-2" href="{{ route('dashboard') }}">Go to dashboard</a></p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
