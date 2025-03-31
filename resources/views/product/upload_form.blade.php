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
                        <li class="breadcrumb-item"><a href="{{ route('product.index') }}">Products</a></li>
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="upload_form" action="{{ route('product.uploadStockSave') }}" method="POST" enctype="multipart/form-data">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @csrf
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="excel_file">Excel File <span class="font-danger">*</span></label>
                                        <input class="form-control" id="excel_file" type="file" name="excel_file">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="demo_excel">Download Demo Excel File</label>
                                        <div class="">
                                            <a id="demo_excel" href="{{ asset('sample_exacel/stock_sample_upload.xlsx') }}" download="" class="btn btn-info">Click Here</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <div class="wizard-footer d-flex gap-2 justify-content-end mt-4">
                                <button class="btn btn-success btn-air-light" type="submit">Submit</button>
                                <a href="{{ route('product.index') }}" class="btn btn-primary btn-air-light cancel_button">Back</a>
                            </div>
                        </div>
                    </div>
                    <div class="card d-none" id="errorBlock">
                        <div class="card-body">
                            <div class="table-responsive current-member">
                                <table class="table table-bordered checkbox-td-width">
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('custom-js')
    <script src="{{ asset('assets/custom/js/custom-product-upload.js') }}"></script>
@endpush
