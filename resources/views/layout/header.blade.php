<header class="page-header row">
    <div class="logo-wrapper d-flex align-items-center col-auto">
        <a href="{{ route('dashboard') }}" class="logo-btn">
            <img class="for-light" src="{{ asset('assets/images/logo/logo.png') }}" alt="logo">
            <img class="for-dark" src="{{ asset('assets/images/logo/dark-logo.png') }}" alt="logo">
        </a>
        <a class="close-btn"
            href="javascript:void(0)">
            <div class="toggle-sidebar">
                <div class="line"></div>
                <div class="line"></div>
                <div class="line"></div>
            </div>
        </a></div>
    <div class="page-main-header col">
        <div class="header-left d-lg-block d-none">
            <form class="search-form mb-0">
                <div class="input-group"><span class="input-group-text pe-0">
                        <svg class="search-bg svg-color">
                            <use href="{{ asset('assets/svg/iconly-sprite.svg#Search') }}"></use>
                        </svg></span>
                    <input class="form-control" type="text" placeholder="Search anything...">
                </div>
            </form>
        </div>
        <div class="nav-right">
            <ul class="header-right">
                <li class="modes d-flex">
                    <a class="dark-mode">
                        <svg class="svg-color">
                            <use href="{{ asset('assets/svg/iconly-sprite.svg#Sun') }}"></use>
                        </svg>
                        <svg class="svg-color">
                            <use href="{{ asset('assets/svg/iconly-sprite.svg#Moon') }}"></use>
                        </svg>
                    </a>
                </li>
                <li class="serchinput d-lg-none d-flex"><a class="search-mode">
                        <svg class="svg-color">
                            <use href="{{ asset('assets/svg/iconly-sprite.svg#Search') }}"></use>
                        </svg></a>
                    <div class="form-group search-form">
                        <input type="text" placeholder="Search here...">
                    </div>
                </li>
                <!-- Notification menu-->
                <li class="custom-dropdown"><a href="javascript:void(0)">
                        <svg class="svg-color circle-color">
                            <use href="{{ asset('assets/svg/iconly-sprite.svg#Bell') }}"></use>
                        </svg></a><span class="badge rounded-pill badge-secondary">3</span>
                    <div class="custom-menu notification-dropdown py-0 overflow-hidden">
                        <h5 class="title bg-primary-light">Notifications <a href="javascript:;"><span
                                    class="font-primary">View</span></a></h5>
                        <ul class="activity-update">
                            <li class="d-flex align-items-center b-l-primary">
                                <div class="flex-grow-1"> <span>Just Now</span><a href="javascript:;">
                                        <h5>What`s the project report update?</h5>
                                    </a>
                                    <h6>Rick Novak</h6>
                                </div>
                                <div class="flex-shrink-0"> <img class="b-r-15 img-40"
                                        src="{{ asset('assets/images/avatar/10.jpg') }}" alt=""></div>
                            </li>
                            <li class="d-flex align-items-center b-l-secondary">
                                <div class="flex-grow-1"> <span>12:47 am</span><a href="javascript:;">
                                        <h5>James created changelog page</h5>
                                    </a>
                                    <h6>Susan Connor</h6>
                                </div>
                                <div class="flex-shrink-0"> <img class="b-r-15 img-40"
                                        src="{{ asset('assets/images/avatar/4.jpg') }}" alt=""></div>
                            </li>
                            <li class="d-flex align-items-center b-l-tertiary">
                                <div class="flex-grow-1"> <span>06:10 pm</span><a href="javascript:;">
                                        <h5>Polly edited Contact page</h5>
                                    </a>
                                    <h6>Roger Lum</h6>
                                </div>
                                <div class="flex-shrink-0"> <img class="b-r-15 img-40"
                                        src="{{ asset('assets/images/avatar/1.jpg') }}" alt=""></div>
                            </li>
                            <li class="mt-3 d-flex justify-content-center">
                                <div class="button-group"><a class="btn btn-secondary" href="javascript:;">All
                                        Notification</a></div>
                            </li>
                        </ul>
                    </div>
                </li>
                @php
                    $userData = getUserInfo();
                @endphp
                <li class="profile-dropdown custom-dropdown">
                    <div class="d-flex align-items-center"><img src="{{ asset('assets/images/profile.png') }}" alt="">
                        <div class="flex-grow-1">
                            <h5>{{ $userData['username'] }}</h5><span>{{ $userData['role'] }}</span>
                        </div>
                    </div>
                    <div class="custom-menu overflow-hidden">
                        <ul>
                            <li class="d-flex">
                                <svg class="svg-color">
                                    <use href="{{ asset('assets/svg/iconly-sprite.svg#Setting') }}"></use>
                                </svg><a class="ms-2" href="{{ route('changePassword') }}">Change Password</a>
                            </li>
                            <li class="d-flex">
                                <svg class="svg-color">
                                    <use href="{{ asset('assets/svg/iconly-sprite.svg#Login') }}"></use>
                                </svg><a class="ms-2" href="javascript:;" data-bs-toggle="modal" data-bs-target="#tooltipmodal">Log Out</a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</header>
