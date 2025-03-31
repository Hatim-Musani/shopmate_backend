<div class="overlay"></div>
<aside class="page-sidebar" data-sidebar-layout="stroke-svg">
    <div class="left-arrow" id="left-arrow">
        <svg class="feather">
            <use href="{{ asset('assets/svg/feather-sprite.svg#arrow-left') }}"></use>
        </svg>
    </div>
    <div id="sidebar-menu">
        <div class="mobile-logo">
            <a href="{{ route('dashboard') }}">
                <img class="for-light" src="{{ asset('assets/images/logo/logo.png') }}" alt="logo">
                <img class="for-dark" src="{{ asset('assets/images/logo/dark-logo.png') }}" alt="logo">
            </a>
        </div>
        <ul class="sidebar-menu" id="simple-bar">
            <li class="sidebar-list">
                <a class="sidebar-link {{ request()->is('dashboard/*') ? 'active' : '' }}"
                    href="{{ route('dashboard') }}">
                    <svg class="stroke-icon">
                        <use href="{{ asset('assets/svg/iconly-sprite.svg#Home') }}"></use>
                    </svg><span>Dashboard</span>
                </a>
            </li>
            <li class="sidebar-list">
                <a class="sidebar-link {{ request()->is('home-slider/*') ? 'active' : '' }}"
                    href="{{ route('home_slider.index') }}">
                    <svg class="stroke-icon">
                        <use href="{{ asset('assets/svg/iconly-sprite.svg#Gallery') }}"></use>
                    </svg><span>Home Slider</span>
                </a>
            </li>
            <li class="sidebar-list">
                <a class="sidebar-link {{ request()->is('category/*') ? 'active' : '' }}"
                    href="{{ route('category.index') }}">
                    <svg class="stroke-icon">
                        <use href="{{ asset('assets/svg/iconly-sprite.svg#Pie') }}"></use>
                    </svg><span>Category</span>
                </a>
            </li>
            <li class="sidebar-list">
                @php
                    $isProduct = false;
                    $targets = ['product/*','product'];

                    if (collect($targets)->contains(fn($route) => request()->is($route))) {
                        $isProduct = true;
                    }

                    $subMenu = '';
                    if($isProduct){
                        if(request()->is('product/upload-stock')){
                            $subMenu = 'excel';
                        }else if(request()->is('product/upload-images')){
                            $subMenu = 'images';
                        }else if(request()->is('product/media')){
                            $subMenu = 'gallery';
                        }else if(request()->is('product/upload-log')){
                            $subMenu = 'logs';
                        }else{
                            $subMenu = 'manage';
                        }
                    }
                @endphp
                <a class="sidebar-link {{ $isProduct ? 'active':'' }}" href="javascript:void(0)">
                    <svg class="stroke-icon">
                        <use href="{{ asset('assets/svg/iconly-sprite.svg#Bag') }}"></use>
                    </svg><span>Product</span>
                    <svg class="feather">
                        <use href="{{ asset('assets/svg/feather-sprite.svg#chevron-right') }}"></use>
                    </svg></a>
                <ul class="sidebar-submenu" style="display: {{ $isProduct ? 'block':'none' }}">
                    <li class="{{ $subMenu == 'manage' ? 'active' : '' }}">
                        <a class="{{ $subMenu == 'manage' ? 'active' : '' }}" href="{{ route('product.index') }}">
                            <svg class="svg-menu">
                                <use href="{{ asset('assets/svg/iconly-sprite.svg#right-3') }}"></use>
                            </svg>Product</a>
                    </li>
                    <li class="{{ $subMenu == 'gallery' ? 'active' : '' }}">
                        <a class="{{ $subMenu == 'gallery' ? 'active' : '' }}" href="{{ route('product.gallery') }}">
                            <svg class="svg-menu">
                                <use href="{{ asset('assets/svg/iconly-sprite.svg#right-3') }}"></use>
                            </svg>Gallery</a>
                    </li>
                    <li class="{{ $subMenu == 'excel' ? 'active' : '' }}">
                        <a class="{{ $subMenu == 'excel' ? 'active' : '' }}" href="{{ route('product.uploadStockForm') }}">
                            <svg class="svg-menu">
                                <use href="{{ asset('assets/svg/iconly-sprite.svg#right-3') }}"></use>
                            </svg>Upload Excel</a>
                    </li>
                    <li class="{{ $subMenu == 'images' ? 'active' : '' }}">
                        <a class="{{ $subMenu == 'images' ? 'active' : '' }}" href="{{ route('product.uploadImagesForm') }}">
                            <svg class="svg-menu">
                                <use href="{{ asset('assets/svg/iconly-sprite.svg#right-3') }}"></use>
                            </svg>Upload Images</a>
                    </li>
                    <li class="{{ $subMenu == 'logs' ? 'active' : '' }}">
                        <a class="{{ $subMenu == 'logs' ? 'active' : '' }}" href="{{ route('uploadLog.index') }}">
                            <svg class="svg-menu">
                                <use href="{{ asset('assets/svg/iconly-sprite.svg#right-3') }}"></use>
                            </svg>Uploading Logs</a>
                    </li>
                </ul>
            </li>
            <li class="sidebar-list">
                @php
                    $isMaster = false;
                    $targets = ['brand/*','attributes/*'];

                    if (collect($targets)->contains(fn($route) => request()->is($route))) {
                        $isMaster = true;
                    }
                @endphp
                <a class="sidebar-link {{ $isMaster ? 'active':'' }}" href="javascript:void(0)">
                    <svg class="stroke-icon">
                        <use href="{{ asset('assets/svg/iconly-sprite.svg#Category') }}"></use>
                    </svg><span>Master</span>
                    <svg class="feather">
                        <use href="{{ asset('assets/svg/feather-sprite.svg#chevron-right') }}"></use>
                    </svg></a>
                <ul class="sidebar-submenu" style="display: {{ $isMaster ? 'block':'none' }}">
                    <li class="{{ request()->is('brand/*') ? 'active' : '' }}">
                        <a class="{{ request()->is('brand/*') ? 'active' : '' }}" href="{{ route('brand.index') }}">
                            <svg class="svg-menu">
                                <use href="{{ asset('assets/svg/iconly-sprite.svg#right-3') }}"></use>
                            </svg>Brand & Models</a>
                    </li>
                    <li class="{{ request()->is('attributes/*') ? 'active' : '' }}">
                        <a class="{{ request()->is('attributes/*') ? 'active' : '' }}" href="{{ route('attribute.index') }}">
                            <svg class="svg-menu">
                                <use href="{{ asset('assets/svg/iconly-sprite.svg#right-3') }}"></use>
                            </svg>Attributes</a>
                    </li>
                    <li class="{{ request()->is('shipping-charge/*') ? 'active' : '' }}">
                        <a class="{{ request()->is('shipping-charge/*') ? 'active' : '' }}" href="{{ route('shipping_charge.index') }}">
                            <svg class="svg-menu">
                                <use href="{{ asset('assets/svg/iconly-sprite.svg#right-3') }}"></use>
                            </svg>Shipping Charges</a>
                    </li>
                </ul>
            </li>
            <li class="sidebar-list">
                @php
                    $isMaster = false;
                    $targets = ['company-policy/*','company-details/*','shipping-details/*'];

                    if (collect($targets)->contains(fn($route) => request()->is($route))) {
                        $isMaster = true;
                    }
                @endphp
                <a class="sidebar-link {{ $isMaster ? 'active':'' }}" href="javascript:void(0)">
                    <svg class="stroke-icon">
                        <use href="{{ asset('assets/svg/iconly-sprite.svg#Work') }}"></use>
                    </svg><span>Company</span>
                    <svg class="feather">
                        <use href="{{ asset('assets/svg/feather-sprite.svg#chevron-right') }}"></use>
                    </svg></a>
                <ul class="sidebar-submenu" style="display: {{ $isMaster ? 'block':'none' }}">
                    <li class="{{ request()->is('company-details/*') ? 'active' : '' }}">
                        <a class="{{ request()->is('company-details/*') ? 'active' : '' }}" href="{{ route('company_details.index') }}">
                            <svg class="svg-menu">
                                <use href="{{ asset('assets/svg/iconly-sprite.svg#right-3') }}"></use>
                            </svg>Basic Details</a>
                    </li>
                    <li class="{{ request()->is('shipping-details/*') ? 'active' : '' }}">
                        <a class="{{ request()->is('shipping-details/*') ? 'active' : '' }}" href="{{ route('shipping_details.index') }}">
                            <svg class="svg-menu">
                                <use href="{{ asset('assets/svg/iconly-sprite.svg#right-3') }}"></use>
                            </svg>Shipping Details</a>
                    </li>
                    <li class="{{ request()->is('company-policy/*') ? 'active' : '' }}">
                        <a class="{{ request()->is('company-policy/*') ? 'active' : '' }}" href="{{ route('company_policy.index') }}">
                            <svg class="svg-menu">
                                <use href="{{ asset('assets/svg/iconly-sprite.svg#right-3') }}"></use>
                            </svg>Policies</a>
                    </li>
                </ul>
            </li>
            <li class="sidebar-list">
                @php
                    $isOrder = false;
                    $targets = ['orders/*','refund/*','shipment/*'];

                    if (collect($targets)->contains(fn($route) => request()->is($route))) {
                        $isOrder = true;
                    }
                @endphp
                <a class="sidebar-link {{ $isOrder ? 'active':'' }}" href="javascript:void(0)">
                    <svg class="stroke-icon">
                        <use href="{{ asset('assets/svg/iconly-sprite.svg#Work') }}"></use>
                    </svg><span>Sales</span>
                    <svg class="feather">
                        <use href="{{ asset('assets/svg/feather-sprite.svg#chevron-right') }}"></use>
                    </svg></a>
                <ul class="sidebar-submenu" style="display: {{ $isOrder ? 'block':'none' }}">
                    <li class="{{ request()->is('orders/*') ? 'active' : '' }}">
                        <a class="{{ request()->is('orders/*') ? 'active' : '' }}" href="{{ route('orders.index') }}">
                            <svg class="svg-menu">
                                <use href="{{ asset('assets/svg/iconly-sprite.svg#right-3') }}"></use>
                            </svg>Orders</a>

                        <a class="{{ request()->is('shipment/*') ? 'active' : '' }}" href="{{ route('shipment.index') }}">
                            <svg class="svg-menu">
                                <use href="{{ asset('assets/svg/iconly-sprite.svg#right-3') }}"></use>
                            </svg>Shipments</a>

                        <a class="{{ request()->is('refund/*') ? 'active' : '' }}" href="{{ route('refund.index') }}">
                            <svg class="svg-menu">
                                <use href="{{ asset('assets/svg/iconly-sprite.svg#right-3') }}"></use>
                            </svg>Refunds</a>
                    </li>
                </ul>
            </li>
            <li class="sidebar-list">
                <a class="sidebar-link {{ request()->is('customer/*') ? 'active' : '' }}"
                    href="{{ route('customer.index') }}">
                    <svg class="stroke-icon">
                        <use href="{{ asset('assets/svg/iconly-sprite.svg#Profile') }}"></use>
                    </svg><span>Customers</span>
                </a>
            </li>
            <li class="sidebar-list">
                <a class="sidebar-link {{ request()->is('testimonial/*') ? 'active' : '' }}"
                    href="{{ route('testimonial.index') }}">
                    <svg class="stroke-icon">
                        <use href="{{ asset('assets/svg/iconly-sprite.svg#Chat') }}"></use>
                    </svg><span>Testimonial</span>
                </a>
            </li>
            <li class="sidebar-list">
                <a class="sidebar-link {{ request()->is('coupon/*') ? 'active' : '' }}"
                    href="{{ route('discount_coupon.index') }}">
                    <svg class="stroke-icon">
                        <use href="{{ asset('assets/svg/iconly-sprite.svg#Ticket-star') }}"></use>
                    </svg><span>Discount Coupon</span>
                </a>
            </li>
        </ul>
    </div>
    <div class="right-arrow" id="right-arrow">
        <svg class="feather">
            <use href="{{ asset('assets/svg/feather-sprite.svg#arrow-right') }}"></use>
        </svg>
    </div>
</aside>
