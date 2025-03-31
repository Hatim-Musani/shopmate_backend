@extends('main')
@section('page-title', $title)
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
                        <li class="breadcrumb-item"><a href="{{ route('shipment.index') }}">Shipments</a></li>
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="default_form" action="" method="POST" enctype="multipart/form-data">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered checkbox-td-width">
                                            <tbody>
                                                <tr>
                                                    <th width="25%">Order Number</th>
                                                    <td><a href="{{ route('orders.details',$order_shipment->order_header->id) }}">{{ $order_shipment->order_header->order_no }}</a></td>
                                                </tr>
                                                <tr>
                                                    <th width="25%">Shipment Date</th>
                                                    <td>{{ $order_shipment->shipment_date }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Auto Approval</th>
                                                    <td>{{ $order_shipment->auto_approve ==1?'YES':'NO' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Airway Bill Number</th>
                                                    <td>
                                                        @if (!empty($order_shipment->airwaybill_no))
                                                        <span class="badge badge-success">{{ $order_shipment->airwaybill_no }}</span>
                                                        @else
                                                            <a href="{{ route('shipment.form',$order_shipment->id) }}" class="btn btn-tertiary">Add Details</a>
                                                        @endif</td>
                                                </tr>
                                                @if (!empty($order_shipment->airwaybill_no))
                                                    <tr>
                                                        <th>Courier</th>
                                                        <td>{{ $order_shipment->courier }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Dispatch Label</th>
                                                        <td>
                                                            @if (!empty($order_shipment->dispatch_label))
                                                            <a href="{{ $order_shipment->dispatch_label }}" target="_blank"><span class="badge badge-primary">View</span>
                                                                </a>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @if (!empty($order_shipment->latest_status))
                                                        <tr>
                                                            <th>Latest Status</th>
                                                            <td>
                                                                <span class="badge badge-warning">{{ $order_shipment->latest_status }}</span>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                    @if (!empty($order_shipment->exp_delivery) && !$order_shipment->is_pickup_cancel)
                                                        <tr>
                                                            <th>Exp. Delivery Date</th>
                                                            <td>
                                                                {{ date('d-m-Y',strtotime($order_shipment->exp_delivery)) }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @if (!empty($tracking_history))
                                    <div class="col-md-12 mt-3 mb-3 d-flex justify-content-between align-items-center">
                                        <h5>Tracking History</h5>
                                        @if (!$order_shipment->is_pickup_cancel)
                                            <button type="button" data-url="{{ route('shipment.cancel',$order_shipment->id) }}" class="btn btn-danger cancel_pickup">Cancel Pickup</button>
                                        @endif
                                    </div>
                                    <div class="col-md-12">
                                        <div class="notification dark-timeline">
                                            <ul>
                                                @foreach ($tracking_history as $item)
                                                    <li class="d-flex">
                                                        <div class="activity-dot-primary"></div>
                                                        <div class="w-100 ms-3">
                                                            <p class="d-flex justify-content-between mb-2">
                                                                <span class="date-content bg-light-primary">{{ $item['status'] }}</span><span>{{ getFormattedDate($item['updated_at']) }}</span>
                                                            </p>
                                                            @if (!empty($item['location']))
                                                            <h6 class="f-w-600">{{ $item['location'] }}<span
                                                                class="dot-notification"></span></h6>
                                                            @endif
                                                            <p class="font-light" style="text-transform: capitalize">{{ $item['remarks'] }}</p>
                                                            <span style="color: #808283;font-size:12px;font-weight:bold">{{ getFormattedDate($item['updated_at'],false) }}</span>
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <hr />
                            <div class="wizard-footer d-flex gap-2 justify-content-end mt-4">
                                <a href="{{ route('shipment.index') }}"
                                    class="btn btn-primary btn-air-light cancel_button">Back</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('custom-js')
    <script src="{{ asset('assets/custom/js/custom-shipment.js') }}"></script>
@endpush
