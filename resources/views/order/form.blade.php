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
                        <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Orders</a></li>
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="cancellation_form" action="{{ route('orders.save') }}" method="POST" enctype="multipart/form-data">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="ID" id="ID" value="{{ $data->id ?? '' }}">
                                <input type="hidden" name="is_tnc_accept" id="is_tnc_accept" value="0">
                                <div class="col-md-12 mb-3">
                                    <h5>Search Order</h5>
                                </div>
                                <div class="col-md-6">
                                    <select class="form-control orderNoSelect" name="order_no" id="order_no" data-list-url={{ route('orders.order_list') }} data-details-url={{ route('orders.order_details') }}>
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
                                            <input class="form-check-input" id="is_full_cancel" type="checkbox" name="is_full_cancel" value="1">
                                            <label class="form-check-label text-danger" for="is_full_cancel">DO YOU WANT TO CANCEL FULL ORDER?</label>
                                          </div>
                                    </div>
                                </div>
                                <div id="product-details">
                                    {!! $html !!}
                                </div>
                                <hr />
                            </div>
                            <div class="wizard-footer d-flex gap-2 justify-content-end mt-4">
                                <button class="btn btn-success btn-air-light" type="submit">Submit</button>
                                <a href="{{ route('orders.index') }}" class="btn btn-primary btn-air-light cancel_button">Back</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="orderCalculation" role="dialog" aria-labelledby="orderCalculationLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderCalculationLabel">Order Revised Summary</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body dark-modal">
                    <div class="row">
                        <div class="col-md-12 mb-3 attention d-none">
                            <b>Attention:-</b>
                            <ul>
                                {{-- <li class="text-danger">Discount not applicable.</li> --}}
                            </ul>
                        </div>
                        <div class="col-md-6 summary_table d-none">
                            <div class="row">
                                <div class="col-md-12 mb-1">
                                    <h5 class="text-warning">Old Summary</h5>
                                </div>
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered checkbox-td-width old_summary">
                                            <tbody>
                                                <tr>
                                                    <th width="40%">Sub Total</th>
                                                    <td class="sub_total"></td>
                                                </tr>
                                                <tr>
                                                    <th width="40%">Discount</th>
                                                    <td class="discount_amount"></td>
                                                </tr>
                                                <tr>
                                                    <th width="40%">Tax Amount</th>
                                                    <td class="tax_amount"></td>
                                                </tr>
                                                <tr>
                                                    <th width="40%">Delivery Charges</th>
                                                    <td class="delivery_charge"></td>
                                                </tr>
                                                <tr>
                                                    <th width="40%">Grand Total</th>
                                                    <td class="grand_total"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 summary_table d-none">
                            <div class="row">
                                <div class="col-md-12 mb-1">
                                    <h5 class="text-success">New Summary</h5>
                                </div>
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered checkbox-td-width new_summary">
                                            <tbody>
                                                <tr>
                                                    <th width="40%">Sub Total</th>
                                                    <td class="sub_total"></td>
                                                </tr>
                                                <tr>
                                                    <th width="40%">Discount</th>
                                                    <td class="discount_amount"></td>
                                                </tr>
                                                <tr>
                                                    <th width="40%">Tax Amount</th>
                                                    <td class="tax_amount"></td>
                                                </tr>
                                                <tr>
                                                    <th width="40%">Delivery Charges</th>
                                                    <td class="delivery_charge"></td>
                                                </tr>
                                                <tr>
                                                    <th width="40%">Grand Total</th>
                                                    <td class="grand_total"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="form-check checkbox checkbox-solid-info">
                                    <input class="form-check-input" id="is_tnc" type="checkbox" name="is_tnc" value="1">
                                    <label class="form-check-label" for="is_tnc">PLEASE CHECK TO VERIFY?</label>
                                  </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" id="accept_tnc">Submit </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('custom-js')
    <script src="{{ asset('assets/custom/js/custom-refund.js') }}"></script>
@endpush

