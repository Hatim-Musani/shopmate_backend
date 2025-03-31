@extends('main')
@section('page-title', $title)
@section('main-content')
    <div class="container-fluid">
        <div class="row page-title">
            <div class="col-sm-6">
                <h3>{{ $title }}</h3>
            </div>
            <div class="col-sm-6">
                <nav>
                    <ol class="breadcrumb justify-content-sm-end align-items-center">
                        <li class="breadcrumb-item"> <a href="{{ route('dashboard') }}">
                                <svg class="svg-color">
                                    <use href="{{ asset('assets/svg/iconly-sprite.svg#Home') }}"></use>
                                </svg></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Order</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="order-btn">
                            <a href="{{ route('refund.form',$data->id) }}" class="btn btn-tertiary">Make Refund</a>
                            <a href="{{ route('orders.generate_invoice',$data->id) }}" class="btn btn-tertiary ms-2">Generate Invoice</a>
                            <a href="{{ route('orders.form',$data->id) }}" class="btn btn-tertiary ms-2">Cancel Order</a>
                        </div>
                        <hr />
                        <ul class="nav nav-tabs border-tab nav-info mb-0" id="order-tab" role="tablist">
                            <li class="nav-item" role="presentation"><a
                                class="nav-link nav-border font-info tab-info pt-0 {{ empty($type)?'active':'' }}" id="information-tab"
                                data-bs-toggle="tab" href="#information" role="tab" aria-controls="information"
                                aria-selected="true">Information</a></li>
                            <li class="nav-item" role="presentation"><a class="nav-link nav-border font-info tab-info"
                                id="invoice-tab" data-bs-toggle="tab" href="#invoice" role="tab"
                                aria-controls="invoice" aria-selected="false" tabindex="-1">Invoices</a></li>
                            <li class="nav-item" role="presentation"><a class="nav-link nav-border font-info tab-info"
                                id="shipments-tab" data-bs-toggle="tab" href="#shipments" role="tab"
                                aria-controls="shipments" aria-selected="false" tabindex="-1">Shipments</a></li>
                            <li class="nav-item" role="presentation"><a class="nav-link nav-border font-info tab-info {{ (!empty($type) && $type == 'refund')?'active':'' }}"
                                id="refund-tab" data-bs-toggle="tab" href="#refund" role="tab"
                                aria-controls="refund" aria-selected="false" tabindex="-1">Refunds</a></li>
                        </ul>
                        <div class="tab-content mt-2" id="order-tabContent">
                            <div class="tab-pane fade {{ empty($type)?'active show':'' }}" id="information" role="tabpanel"
                                aria-labelledby="information-tab">
                                <div class="accordion" id="informationTab">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="order-heading">
                                            <button class="accordion-button  gap-2 accordion-light-dark" type="button" data-bs-toggle="collapse" data-bs-target="#order-collapse" aria-expanded="true" aria-controls="order-collapse">
                                            Order and Account
                                            </button>
                                        </h2>
                                        <div class="accordion-collapse collapse show" id="order-collapse" aria-labelledby="order-heading">
                                            <div class="accordion-body">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered checkbox-td-width">
                                                        <tbody>
                                                            <tr>
                                                                <th width="20%">Order Date</th>
                                                                <td>{{ $data->order_date }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Order Status</th>
                                                                <td>
                                                                    <div class="order-status"><span class="badge order-status rounded-pill" style="background-color: {{ $data->order_status->status_color_code}}; border-color:{{$data->order_status->status_color_code}};">{{ $data->order_status->status_name }}</span></div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th width="20%">Customer Name</th>
                                                                <td>{{ !empty($data->user->first_name)?$data->user->first_name:'' }} {{ !empty($data->user->last_name)?$data->user->last_name:'' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Contact</th>
                                                                <td><strong>Phone:- </strong>{{ $data->user->mobile_no }} {!! !empty($data->user->email)? ' / <strong>Email:- </strong>'.$data->user->email :'' !!}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="address-heading">
                                                <button class="accordion-button  gap-2 accordion-light-dark" type="button" data-bs-toggle="collapse" data-bs-target="#address-collapse" aria-expanded="false" aria-controls="address-collapse">
                                                Address
                                                </button>
                                            </h2>
                                            <div class="accordion-collapse collapse show" id="address-collapse" aria-labelledby="address-heading">
                                                <div class="accordion-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered checkbox-td-width">
                                                            <tbody>
                                                                <tr>
                                                                    <th>Bill To / Ship To</th>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <p>{{ $data->billing->first_name.' '.$data->billing->last_name }}</p>
                                                                        <p>{{ $data->billing->address_line1 }}</p>
                                                                        <p>{{ !empty($data->billing->address_line2)?$data->billing->address_line2:(($data->billing->landmark)?$data->billing->landmark:'') }}</p>
                                                                        @php
                                                                        $city_name = $data->billing->pincode->city->name;
                                                                        if($data->billing->pincode->postofficename != $data->billing->pincode->city->name){
                                                                        $city_name = $data->billing->pincode->postofficename.' - '.$data->billing->pincode->city->name;
                                                                        }
                                                                        @endphp
                                                                        <p>{{ $city_name }} - {{ $data->billing->postal_code }}</p>
                                                                        <p>{{ $data->billing->pincode->state->name }} ({{ $data->billing->pincode->state->code }}) - {{ $data->billing->country }}</p>
                                                                        <p><b>Contact Number:</b> {{ $data->billing->mobile_no }}</p>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="payment-heading">
                                                <button class="accordion-button  gap-2 accordion-light-dark" type="button" data-bs-toggle="collapse" data-bs-target="#payment-collapse" aria-expanded="false" aria-controls="payment-collapse">
                                                Payment and Shipping
                                                </button>
                                            </h2>
                                            <div class="accordion-collapse collapse show" id="payment-collapse" aria-labelledby="payment-heading">
                                                <div class="accordion-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered checkbox-td-width">
                                                            <tbody>
                                                                <tr>
                                                                    <th width="20%">Payment ID</th>
                                                                    <td>{{ $data->transaction->payment_id }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="20%">Payment Method</th>
                                                                    <td>Online ({{ strtoupper($data->transaction->payment_method) }})</td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="20%">Payment DateTime</th>
                                                                    <td>{{ $data->transaction->payment_datetime }}</td>
                                                                </tr>
                                                                @if ($data->delivery_charge>0)
                                                                <tr>
                                                                    <th width="20%">Shipping Charges</th>
                                                                    <td>{!! INR() !!}{{ $data->delivery_charge }}</td>
                                                                </tr>
                                                                @endif
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="product-heading">
                                                <button class="accordion-button  gap-2 accordion-light-dark" type="button" data-bs-toggle="collapse" data-bs-target="#product-collapse" aria-expanded="false" aria-controls="product-collapse">
                                                Products
                                                </button>
                                            </h2>
                                            <div class="accordion-collapse collapse show" id="product-collapse" aria-labelledby="product-heading">
                                                <div class="accordion-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered checkbox-td-width">
                                                            <thead class="table-primary">
                                                                <tr>
                                                                    <th class="text-center">QTY</th>
                                                                    <th class="text-center">Gross Amount</th>
                                                                    <th class="text-center">Discount</th>
                                                                    <th class="text-center">Taxable Amount</th>
                                                                    <th class="text-center">CGST</th>
                                                                    <th class="text-center">SGST</th>
                                                                    <th class="text-center">IGST</th>
                                                                    <th class="text-center">Total Amount</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @php
                                                                    $gross_total = $discount_total = $taxable_total = $cgst_total = $sgst_total = $igst_total = $grand_total = 0;
                                                                    $gross_total = 0;
                                                                @endphp
                                                                @foreach ($data->order_details as $item)
                                                                    <tr>
                                                                        @php
                                                                            $model = $item->sku->model->brands->name.' '.$item->sku->model->model->name;
                                                                            $attribute = ['<b>Model :</b> '.$model];
                                                                            foreach ($item->sku->attributeJson as $key => $value) {
                                                                                $attribute[] = '<b>'.$value['attribute_name'].' :</b> '.$value['attribute_value'];
                                                                            }
                                                                            $attribute = implode(', ',$attribute);

                                                                            $gross_total += $item->price * $item->quantity;
                                                                            $discount_total += $item->total_discount;
                                                                            $taxable_total += $item->sub_total;
                                                                            $cgst_total += $item->cgst_amount;
                                                                            $sgst_total += $item->sgst_amount;
                                                                            $igst_total += $item->igst_amount;
                                                                            $grand_total += $item->grand_total;
                                                                        @endphp

                                                                        <td colspan="8">
                                                                            <p>{{ $item->sku->product->name }} <span class="badge badge-primary pull-right digits">{{ strtoupper($item->status) }}</span></p>
                                                                            <p style="line-height: 3px; font-size: 3px;">&nbsp;</p>
                                                                            <p style="font-size:12px;color: #808283"><b>SKU :</b> {{ $item->sku->sku_code }} | <b>Unit Price :</b> &#8377;{{ format_blade_value($item->price) }} | <b>GST :</b> {{ format_blade_value($item->sku->product->gst_per) }}% | {!! $attribute !!}</p>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-center">{{ $item->quantity }} PCS</td>
                                                                        <td class="text-center">{!! INR() !!}{{ format_blade_value($item->price * $item->quantity) }}</td>
                                                                        <td class="text-center">{!! INR() !!}{{ format_blade_value($item->total_discount) }}</td>
                                                                        <td class="text-center">{!! INR() !!}{{ format_blade_value($item->sub_total) }}</td>
                                                                        <td class="text-center">{!! !empty($item->cgst_amount) ? INR() .format_blade_value($item->cgst_amount):'' !!}</td>
                                                                        <td class="text-center">{!! !empty($item->sgst_amount) ? INR() .format_blade_value($item->sgst_amount):'' !!}</td>
                                                                        <td class="text-center">{!! !empty($item->igst_amount) ? INR() .format_blade_value($item->igst_amount):'' !!}</td>
                                                                        <td class="text-center">{!! INR() !!}{{ format_blade_value($item->grand_total) }}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="summary-heading">
                                                <button class="accordion-button  gap-2 accordion-light-dark" type="button" data-bs-toggle="collapse" data-bs-target="#summary-collapse" aria-expanded="false" aria-controls="summary-collapse">
                                                Order Summary
                                                </button>
                                            </h2>
                                            <div class="accordion-collapse collapse show" id="summary-collapse" aria-labelledby="summary-heading">
                                                <div class="accordion-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered checkbox-td-width">
                                                            <tbody>
                                                                <tr>
                                                                    <th width="20%">Gross Total</th>
                                                                    <td>{!! INR() !!}{{ format_blade_value($data->sub_total) }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="20%">Discount</th>
                                                                    <td>{!! !empty($data->discount_amount) ? INR() .format_blade_value($data->discount_amount):'' !!}</td>
                                                                </tr>
                                                                {{-- <tr>
                                                                    <th width="20%">Taxable Total</th>
                                                                    <td>{!! INR() !!}{{ format_blade_value($taxable_total) }}</td>
                                                                </tr> --}}
                                                                <tr>
                                                                    <th width="20%">Tax Amount</th>
                                                                    <td>{!! INR() !!}{{ format_blade_value($data->tax_amount) }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="20%">Delivery Charges</th>
                                                                    <td>{!! INR() !!}{{ format_blade_value($data->delivery_charge) }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="20%">Grand Total</th>
                                                                    <td>{!! INR() !!}{{ format_blade_value($data->grand_total) }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="invoice" role="tabpanel" aria-labelledby="invoice-tab">
                                <div class="table-responsive">
                                    @if (!empty($data->invoice))
                                        <table class="table table-bordered checkbox-td-width">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th>Order ID</th>
                                                    <th>Invoice No</th>
                                                    <th>Invoice Date</th>
                                                    <th>Person Name</th>
                                                    <th class="text-center">Amount</th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>{{ $data->order_no }}</td>
                                                    <td>{{ $data->invoice->invoice_no }}</td>
                                                    <td>{{ $data->invoice->invoice_date }}</td>
                                                    <td>{{ $data->billing->first_name }} {{ $data->billing->last_name }}</td>
                                                    <td class="text-center">{!! INR() !!}{{ format_blade_value($data->grand_total) }}</td>
                                                    <td class="text-center">
                                                        <span class="badge badge-info">{{ strtoupper($data->invoice->status) }}</span>
                                                    </td>
                                                    <td class="text-center"><a href="{{ $data->invoice->invoice_url }}" class="btn btn-info" target="_blank"><i class="fas fa-eye"></i></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    @else
                                        <div class="alert alert-light-primary alert-dismissible b-l-primary p-3 no-data" role="alert">
                                            <label class="m-0 p-0">No invoice found.</label>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="tab-pane fade" id="shipments" role="tabpanel"
                                aria-labelledby="shipments-tab">
                                <div class="table-responsive">
                                    @if (!empty($data->order_shipment))
                                        <table class="table table-bordered checkbox-td-width">
                                            <tbody>
                                                <tr>
                                                    <th width="20%">Shipment Date</th>
                                                    <td>{{ $data->order_shipment->shipment_date }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Auto Approval</th>
                                                    <td>{{ $data->order_shipment->auto_approve ==1?'YES':'NO' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Airway Bill Number</th>
                                                    <td>
                                                        @if (!empty($data->order_shipment->airwaybill_no))
                                                            <a href="{{ route('shipment.details', ['id' => $data->order_shipment->id]) }}" target="_blank"><span class="badge badge-success">{{ $data->order_shipment->airwaybill_no }}</span></a>
                                                        @endif</td>
                                                </tr>
                                                <tr>
                                                    <th>Courier</th>
                                                    <td>{{ $data->order_shipment->courier }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Dispatch Label</th>
                                                    <td>
                                                        @if (!empty($data->order_shipment->dispatch_label))
                                                        <a href="{{ $data->order_shipment->dispatch_label }}" target="_blank"><span class="badge badge-primary">View</span>
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @if (!empty($data->order_shipment->latest_status))
                                                    <tr>
                                                        <th>Latest Status</th>
                                                        <td>
                                                            <span class="badge badge-warning">{{ $data->order_shipment->latest_status }}</span>
                                                        </td>
                                                    </tr>
                                                @endif
                                                @if (!empty($data->order_shipment->exp_delivery) && !$data->order_shipment->is_pickup_cancel)
                                                    <tr>
                                                        <th>Exp. Delivery Date</th>
                                                        <td>
                                                            {{ date('d-m-Y',strtotime($data->order_shipment->exp_delivery)) }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    @else
                                        <div class="alert alert-light-primary alert-dismissible b-l-primary p-3 no-data" role="alert">
                                            <label class="m-0 p-0">No data found.</label>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="tab-pane fade {{ (!empty($type) && $type == 'refund')?'active show':'' }}" id="refund" role="tabpanel"
                                aria-labelledby="refund-tab">
                                <div class="table-responsive">
                                    @if (!empty($data->refunds) && count($data->refunds)>0)
                                        <table class="table table-bordered checkbox-td-width">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th>Refund Date</th>
                                                    <th>Refund ID</th>
                                                    <th>Payment ID</th>
                                                    <th class="text-center">Amount</th>
                                                    <th class="text-center">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data->refunds as $item)
                                                    <tr>
                                                        <td>{{ $item->refund_date }}</td>
                                                        <td>{{ $item->razorpay_refund_id }}</td>
                                                        <td>{{ $item->razorpay_payment_id }}</td>
                                                        <td class="text-center">{!! INR() !!}{{ format_blade_value($item->amount) }}</td>
                                                        <td class="text-center">
                                                            <span class="badge badge-info">{{ strtoupper($item->status) }}</span>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                        </table>
                                    @else
                                        <div class="alert alert-light-primary alert-dismissible b-l-primary p-3 no-data" role="alert">
                                            <label class="m-0 p-0">No refund found.</label>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
