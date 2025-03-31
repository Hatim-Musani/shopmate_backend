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
                        <li class="breadcrumb-item"><a href="{{ route('shipping_charge.index') }}">Shipping Charges</a></li>
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="default_form" action="{{ route('shipping_charge.save') }}" method="POST" enctype="multipart/form-data">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="ID" id="ID" value="{{ $data->id ?? '' }}">
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="pincode">Pincode <span class="font-danger">*</span></label>
                                        <select class="form-control pincodeSelect" name="pincode" id="pincode" data-list-url={{ route('shipping_charge.pincode_list') }}>
                                            @if (!empty($data))
                                                <option value="{{ $data->pincode }}" selected>{{ $data->pincode.' - '.$data->state->name }}</option>
                                            @endif
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="charges">Charges <span class="font-danger">*</span></label>
                                        <input class="form-control" id="charges" type="number" min=1 name="charges" placeholder="Enter here" value="{{ $data->charges ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="wizard-footer d-flex gap-2 justify-content-end mt-4">
                                <button class="btn btn-success btn-air-light" type="submit">Submit</button>
                                <a href="{{ route('shipping_charge.index') }}" class="btn btn-primary btn-air-light cancel_button">Back</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('custom-js')
    <script src="{{ asset('assets/custom/js/custom-shipping-charge.js') }}"></script>
@endpush
