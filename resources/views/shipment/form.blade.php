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
                <form class="default_form" action="{{ route('shipment.save') }}" method="POST" enctype="multipart/form-data">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="ID" id="ID" value="{{ $data->id ?? '' }}">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered checkbox-td-width mb-3">
                                            <tbody>
                                                <tr>
                                                    <th width="20%">Order Number</th>
                                                    <td>{{ $data->order_header->order_no }}</td>
                                                </tr>
                                                <tr>
                                                    <th width="20%">Shipment Date</th>
                                                    <td>{{ $data->shipment_date }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Auto Approval</th>
                                                    <td>{{ $data->auto_approve ==1?'YES':'NO' }}</td>
                                                </tr>
                                                @if (!empty ($data->airwaybill_no))
                                                    <tr>
                                                        <th>Airway Bill Number</th>
                                                        <td>

                                                            <span class="badge badge-success">{{ $data->airwaybill_no }}</span>
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <hr />
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="airwaybill_no">Airway Bill Number <span class="font-danger">*</span></label>
                                        <input class="form-control" id="airwaybill_no" type="text" name="airwaybill_no" placeholder="Enter here" value="{{ $data->airwaybill_no ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="courier">Courier <span class="font-danger">*</span></label>
                                        <input class="form-control" id="courier" type="text" name="courier" placeholder="Enter here" value="{{ $data->courier ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="dispatch_label">Dispatch Label <span class="font-danger">*</span></label>
                                        <input class="form-control" id="dispatch_label" type="text" name="dispatch_label" placeholder="Enter here" value="{{ $data->dispatch_label ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="wizard-footer d-flex gap-2 justify-content-end mt-4">
                                <button class="btn btn-success btn-air-light" type="submit">Submit</button>
                                <a href="{{ route('shipment.index') }}" class="btn btn-primary btn-air-light cancel_button">Back</a>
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
