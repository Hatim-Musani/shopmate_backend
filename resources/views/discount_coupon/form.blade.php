@extends('main')
@section('page-title',$title)
@section('main-content')
    <div class="container-fluid">
        <div class="row page-title">
            <div class="col-md-6">
                <h3>{{ $title }}</h3>
            </div>
            <div class="col-md-6">
                <nav>
                    <ol class="breadcrumb justify-content-sm-end align-items-center">
                        <li class="breadcrumb-item"> <a href="{{ route('dashboard') }}">
                                <svg class="svg-color">
                                    <use href="{{ asset('assets/svg/iconly-sprite.svg#Home') }}"></use>
                                </svg></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('discount_coupon.index') }}">Coupons</a></li>
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="default_form" action="{{ route('discount_coupon.save') }}" method="POST" enctype="multipart/form-data">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="ID" id="ID" value="{{ $data->id ?? '' }}">
                                <div class="col-md-8">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="title">Coupon Title <span class="font-danger">*</span></label>
                                        <input class="form-control" id="title" type="text" name="title" placeholder="Enter here" value="{{ $data->title ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="code">Coupon Code <span class="font-danger">*</span></label>
                                        <input class="form-control" id="code" type="text" name="code" placeholder="Enter here" value="{{ $data->code ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="description">Coupon Description <span class="font-danger">*</span></label>
                                        <textarea name="description" id="description" class="form-control editor" placeholder="Enter here">{{ $data->description ?? '' }}</textarea>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <hr />
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <div class="form-check checkbox checkbox-solid-info">
                                            <input class="form-check-input" id="is_limited_time" type="checkbox" name="is_limited_time" {{ !empty($data) && $data->is_limited_time == 1?'checked':'' }} value="1">
                                            <label class="form-check-label" for="is_limited_time">IS LIMITED TIME OFFER?</label>
                                          </div>
                                    </div>
                                </div>
                                <div class="col-md-6 offer_date {{ !empty($data) && $data->is_limited_time == 1?'':'d-none' }}">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="start_date">Offer Start Date <span class="font-danger">*</span></label>
                                        <input class="form-control startDate" id="start_date" type="text" name="start_date" placeholder="Enter here" value="{{ $data->start_date ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6 offer_date {{ !empty($data) && $data->is_limited_time == 1?'':'d-none' }}">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="end_date">Offer End Date <span class="font-danger">*</span></label>
                                        <input class="form-control endDate" id="end_date" type="text" name="end_date" placeholder="Enter here" value="{{ $data->end_date ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="min_amount">Minimum Order Amount <span class="font-danger">*</span></label>
                                        <input class="form-control" id="min_amount" type="number" name="min_amount" placeholder="Enter here" value="{{ $data->min_amount ?? '' }}" min=0>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label" for="coupon_type">Coupon Type <span class="text-danger">*</span></label>
                                        <select class="form-control select2" id="coupon_type" name="coupon_type" data-placeholder="Select coupon type">
                                            <option value="">--Select--</option>
                                            <option value="price" {{ !empty($data) && $data->coupon_type == 'price'?'selected':'' }}>Price</option>
                                            <option value="percentage" {{ !empty($data) && $data->coupon_type == 'percentage'?'selected':'' }}>Percentage</option>
                                          </select>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="discount">Discount <span class="font-danger">*</span></label>
                                        <input class="form-control" id="discount" type="number" name="discount" placeholder="Enter here" value="{{ $data->discount ?? '' }}" min=0>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="total_coupons">Total Coupons</label>
                                        <input class="form-control" id="total_coupons" type="number" name="total_coupons" placeholder="Enter here" value="{{ $data->total_coupons ?? '' }}" min=0>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="display_order">Display Order</label>
                                        <input class="form-control" id="display_order" type="number" name="display_order" placeholder="Enter here" value="{{ $data->display_order ?? '' }}" min=0>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="wizard-footer d-flex gap-2 justify-content-end mt-4">
                                <button class="btn btn-success btn-air-light" type="submit">Submit</button>
                                <a href="{{ route('discount_coupon.index') }}" class="btn btn-primary btn-air-light cancel_button">Back</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('assets/plugin/tinymce/tinymce.min.js') }}"></script>
@endpush

@push('custom-js')
    <script src="{{ asset('assets/custom/js/custom-discount-coupon.js') }}"></script>
@endpush
