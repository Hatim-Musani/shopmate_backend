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
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="default_form" action="{{ route('shipping_details.save') }}" method="POST" enctype="multipart/form-data">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="ID" id="ID" value="{{ $data->id ?? '' }}">
                                <div class="col-md-12 mb-3">
                                    <h5>Pickup Details</h5>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="vendor_name">Vendor Name <span class="font-danger">*</span></label>
                                        <input class="form-control" id="vendor_name" type="text" name="vendor_name" placeholder="Enter here" value="{{ $data->pickup_address['vendor_name'] ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="address_1">Address Line 1 <span class="font-danger">*</span></label>
                                        <input class="form-control" id="address_1" type="text" name="address_1" placeholder="Enter here" value="{{ $data->pickup_address['address_1'] ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="address_2">Address Line 2</label>
                                        <input class="form-control" id="address_2" type="text" name="address_2" placeholder="Enter here" value="{{ $data->pickup_address['address_2'] ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="city">City <span class="font-danger">*</span></label>
                                        <input class="form-control" id="city" type="text" name="city" placeholder="Enter here" value="{{ $data->pickup_address['city'] ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="state">State <span class="text-danger">*</span></label>
                                        <select class="form-control select2" id="state" name="state" data-placeholder="Select state">
                                            <option value="">--SELECT--</option>
                                            @if (!empty($state))
                                                @foreach ($state as $key => $value)
                                                    <option value="{{ $value->name }}" {{ !empty($data) && !empty($data->pickup_address) && $data->pickup_address['state'] == $value->name ?'selected':'' }}>{{ $value->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="postcode">Post Code <span class="font-danger">*</span></label>
                                        <input class="form-control" id="postcode" type="text" name="postcode" placeholder="Enter here" value="{{ $data->pickup_address['postcode'] ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="country">Country</label>
                                        <input class="form-control" id="country" type="text" name="country" placeholder="Enter here" value="{{ $data->pickup_address['country'] ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="phone">Contact Number <span class="font-danger">*</span></label>
                                        <input class="form-control" id="phone" type="number" name="phone" placeholder="Enter here" value="{{ $data->pickup_address['phone'] ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <hr />
                                <div class="col-md-12 mb-3">
                                    <h5>Other Settings</h5>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="delivery_charges">Default Delivery Charge</label>
                                        <input class="form-control" id="delivery_charges" type="text" name="delivery_charges" placeholder="Enter here" value="{{ $data->delivery_charges ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="gst_per">Default GST Per</label>
                                        <input class="form-control" id="gst_per" type="text" name="gst_per" placeholder="Enter here" value="{{ $data->gst_per ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="is_shipping_auto_approve">Shipping Auto Approve</label>
                                        <select class="form-control select2" id="is_shipping_auto_approve" name="is_shipping_auto_approve" data-placeholder="Select">
                                            <option value="">--SELECT--</option>
                                            <option value="1" {{ !empty($data) && $data->is_shipping_auto_approve ==1 ?'selected':'' }}>YES</option>
                                            <option value="0" {{ !empty($data) && $data->is_shipping_auto_approve ==0 ?'selected':'' }}>No</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="wizard-footer d-flex gap-2 justify-content-start mt-4">
                                <button class="btn btn-success btn-air-light" type="submit">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugin/multi-select/multi-select.css') }}">
@endpush

@push('js')
    <script src="{{ asset('assets/plugin/tinymce/tinymce.min.js') }}"></script>
@endpush
