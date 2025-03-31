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
                        <li class="breadcrumb-item"><a href="{{ route('refund.index') }}">Refunds</a></li>
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="default_form" action="{{ route('refund.save') }}" method="POST" enctype="multipart/form-data">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="ID" id="ID" value="{{ $data->id ?? '' }}">
                                <div class="col-md-12 mb-3">
                                    <h5>Search Order</h5>
                                </div>
                                <div class="col-md-6">
                                    <select class="form-control orderNoSelect" name="order_no" id="order_no" data-list-url={{ route('refund.order_list') }} data-details-url={{ route('refund.order_details') }}>
                                        @if (!empty($order_no))
                                            <option value="{{ $order_no['id'] }}" selected>{{ $order_no['value'] }}</option>
                                        @endif
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <button type="button" data-url="{{ route('orders.details') }}" data-type="refund" class="btn btn-info view_order">View Past Refunds</button>
                                    <button type="button" class="btn btn-info view_order ms-2" data-url="{{ route('orders.details') }}">View Order</button>
                                </div>
                            </div>
                            <hr />
                            <div class="product-section {{ empty($html)?'d-none':'' }}">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <h5>Product Details</h5>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <div class="form-check checkbox checkbox-solid-info">
                                            <input class="form-check-input" id="is_full_refund" type="checkbox" name="is_full_refund" value="1">
                                            <label class="form-check-label text-danger" for="is_full_refund">DO YOU WANT TO REFUND FULL ORDER?</label>
                                          </div>
                                    </div>
                                </div>
                                <div id="product-details">
                                    {!! $html !!}
                                </div>
                                <hr />
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="remarks">Remarks</label>
                                        <input class="form-control" id="remarks" type="text" name="remarks" placeholder="Enter here" value="">
                                    </div>
                                </div>
                            </div>
                            <div class="wizard-footer d-flex gap-2 justify-content-end mt-4">
                                <button class="btn btn-success btn-air-light" type="submit">Submit</button>
                                <a href="{{ route('refund.index') }}" class="btn btn-primary btn-air-light cancel_button">Back</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('custom-js')
    <script src="{{ asset('assets/custom/js/custom-refund.js') }}"></script>
@endpush
