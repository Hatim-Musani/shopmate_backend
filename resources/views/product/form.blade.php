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
                        <li class="breadcrumb-item"><a href="{{ route('product.index') }}">Product</a></li>
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="default_form" action="{{ route('product.save') }}" method="POST"
                    enctype="multipart/form-data">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="ID" id="ID" value="{{ $data->id ?? '' }}">
                                <div class="col-md-12">
                                    <div class="accordion-border icons-accordion product-accordion">
                                        <div class="accordion accordion-flush" id="productAccordion">
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="general-title">
                                                    <button class="accordion-button" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#general"
                                                        aria-expanded="true" aria-controls="general">General Data</button>
                                                </h2>
                                                <div class="accordion-collapse collapse show" id="general"
                                                    aria-labelledby="general-title" data-bs-parent="#productAccordion">
                                                    <div class="accordion-body">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label" for="name">Product Name
                                                                        <span class="font-danger">*</span></label>
                                                                    <input class="form-control" id="name"
                                                                        type="text" name="name"
                                                                        placeholder="Enter here"
                                                                        value="{{ $data->name ?? '' }}">
                                                                    <div class="invalid-feedback"></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label" for="default_price">Default Price
                                                                        <span class="font-danger">*</span></label>
                                                                    <input class="form-control" id="default_price"
                                                                        type="number" name="default_price"
                                                                        placeholder="Enter here"
                                                                        value="{{ $data->default_price ?? '' }}" min=1>
                                                                    <div class="invalid-feedback"></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label" for="display_order">Display Order
                                                                        <span class="font-danger">*</span></label>
                                                                    <input class="form-control" id="display_order"
                                                                        type="number" name="display_order"
                                                                        placeholder="Enter here"
                                                                        value="{{ $data->display_order ?? '' }}">
                                                                    <div class="invalid-feedback"></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label" for="gst_per">GST Percentage
                                                                        <span class="font-danger">*</span></label>
                                                                    <input class="form-control" id="gst_per"
                                                                        type="number" name="gst_per"
                                                                        placeholder="Enter here"
                                                                        value="{{ !empty($data) && !empty($data->gst_per) ? $data->gst_per : round($setting->gst_per) }}" min=0>
                                                                    <div class="invalid-feedback"></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label" for="hsncode">HSN Code
                                                                        <span class="font-danger">*</span></label>
                                                                    <input class="form-control" id="hsncode"
                                                                        type="text" name="hsncode"
                                                                        placeholder="Enter here"
                                                                        value="{{ $data->hsncode ?? '' }}">
                                                                    <div class="invalid-feedback"></div>
                                                                </div>
                                                            </div>
                                                            <hr />
                                                            <div class="col-md-3">
                                                                <div class="mb-3 form-group text-center">
                                                                    <label class="form-label" for="name">Status</label>
                                                                    <div class="custom-switch  icon-state switch-outline">
                                                                        <label class="switch mb-0">
                                                                            <input type="checkbox" class="" name="is_active" id="is_active" value="1" {{ !empty($data) && $data->is_active?'checked':'' }}><span
                                                                                class="switch-state bg-success"></span>
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="mb-3 form-group text-center">
                                                                    <label class="form-label" for="name">Feature</label>
                                                                    <div class="custom-switch  icon-state switch-outline">
                                                                        <label class="switch mb-0">
                                                                            <input type="checkbox" name="is_feature" id="is_feature" value="1" {{ !empty($data) && $data->is_feature?'checked':'' }}><span
                                                                                class="switch-state bg-success"></span>
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="mb-3 form-group text-center">
                                                                    <label class="form-label" for="name">New</label>
                                                                    <div class="custom-switch  icon-state switch-outline">
                                                                        <label class="switch mb-0">
                                                                            <input type="checkbox" class="" name="is_new" id="is_new" value="1" {{ !empty($data) && $data->is_new?'checked':'' }}><span
                                                                                class="switch-state bg-success"></span>
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="mb-3 form-group text-center">
                                                                    <label class="form-label"
                                                                        for="name">Warranty</label>
                                                                    <div class="custom-switch  icon-state switch-outline">
                                                                        <label class="switch mb-0">
                                                                            <input type="checkbox" class="" name="is_warranty" id="is_warranty" value="1" {{ !empty($data) && $data->is_warranty?'checked':'' }}><span
                                                                                class="switch-state bg-success"></span>
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="product-details-title">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#product-details"
                                                        aria-expanded="false" aria-controls="product-details">Product
                                                        Description</button>
                                                </h2>
                                                <div class="accordion-collapse collapse" id="product-details"
                                                    aria-labelledby="product-details-title"
                                                    data-bs-parent="#productAccordion">
                                                    <div class="accordion-body">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label"
                                                                        for="short_description">Short Description <span
                                                                            class="font-danger">*</span></label>
                                                                    <textarea name="short_description" id="short_description" class="form-control editor" placeholder="Enter here">{{ $data->short_description ?? '' }}</textarea>
                                                                    <div class="invalid-feedback"></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label"
                                                                        for="description">Description <span
                                                                            class="font-danger">*</span></label>
                                                                    <textarea name="description" id="description" class="form-control editor" placeholder="Enter here">{{ $data->description ?? '' }}</textarea>
                                                                    <div class="invalid-feedback"></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label"
                                                                        for="product_details">Product Details <span
                                                                            class="font-danger">*</span></label>
                                                                    <textarea name="product_details" id="product_details" class="form-control editor" placeholder="Enter here">{{ $data->product_details ?? '' }}</textarea>
                                                                    <div class="invalid-feedback"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="meta-details-title">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#meta-details"
                                                        aria-expanded="false" aria-controls="meta-details">Meta
                                                        Data</button>
                                                </h2>
                                                <div class="accordion-collapse collapse" id="meta-details"
                                                    aria-labelledby="meta-details-title"
                                                    data-bs-parent="#productAccordion">
                                                    <div class="accordion-body">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label" for="meta_title">Meta Title</label>
                                                                    <input class="form-control" id="meta_title"
                                                                        type="text" name="meta_title"
                                                                        placeholder="Enter here"
                                                                        value="{{ $data->meta_title ?? '' }}">
                                                                    <div class="invalid-feedback"></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label" for="meta_keyword">Meta Keyword</label>
                                                                    <input class="form-control" id="meta_keyword"
                                                                        type="text" name="meta_keyword"
                                                                        placeholder="Enter here"
                                                                        value="{{ $data->meta_keyword ?? '' }}">
                                                                    <div class="invalid-feedback"></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label" for="meta_description">Meta
                                                                        Description</label>
                                                                    <input class="form-control" id="meta_description"
                                                                        type="text" name="meta_description"
                                                                        placeholder="Enter here"
                                                                        value="{{ $data->meta_description ?? '' }}">
                                                                    <div class="invalid-feedback"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="shipping-title">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#shipping"
                                                        aria-expanded="false" aria-controls="shipping">Shipping</button>
                                                </h2>
                                                <div class="accordion-collapse collapse" id="shipping"
                                                    aria-labelledby="shipping-title"
                                                    data-bs-parent="#productAccordion">
                                                    <div class="accordion-body">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label" for="length">Length</label>
                                                                    <input class="form-control" min="0" step="0.01" id="length"
                                                                        type="number" name="length"
                                                                        placeholder="Enter here"
                                                                        value="{{ $data->length ?? '' }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label" for="width">Width</label>
                                                                    <input class="form-control" min="0" step="0.01" id="width"
                                                                        type="number" name="width"
                                                                        placeholder="Enter here"
                                                                        value="{{ $data->width ?? '' }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label" for="height">Height</label>
                                                                    <input class="form-control" min="0" step="0.01" id="height"
                                                                        type="number" name="height"
                                                                        placeholder="Enter here"
                                                                        value="{{ $data->height ?? '' }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label" for="weight">Weight <span class="font-danger">*</span></label>
                                                                    <input class="form-control" id="weight"
                                                                        type="number" min="0" step="0.01" name="weight"
                                                                        placeholder="Enter here"
                                                                        value="{{ $data->weight ?? '' }}">
                                                                    <div class="invalid-feedback"></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label" for="weight_mou">Weight MOU</label>
                                                                    <select class="form-control" name="weight_mou">
                                                                        <option value="GMS" {{ !empty($data) && $data->weight_mou != 'KGS'?'selected':'' }}>GMS</option>
                                                                        <option value="KGS" {{ !empty($data) && $data->weight_mou == 'KGS'?'selected':'' }}>KGS</option>
                                                                    </select>
                                                                    <div class="invalid-feedback"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="category-data-title">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#category-data"
                                                        aria-expanded="false"
                                                        aria-controls="category-data">Categories</button>
                                                </h2>
                                                <div class="accordion-collapse collapse" id="category-data"
                                                    aria-labelledby="category-data-title"
                                                    data-bs-parent="#productAccordion">
                                                    <div class="accordion-body">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="category-tree-container" data-url="{{ route('common.category_list',['pid'=>$data->id ?? '']) }}">
                                                                    <div class="alert alert-light-primary alert-dismissible b-l-primary p-3 no-data"
                                                                                role="alert">
                                                                                <p class="text-truncate">Fetching data, please wait...</p>
                                                                    </div>
                                                                </div>
                                                                <input type="hidden" name="category_id" id="category_id" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="wizard-footer d-flex gap-2 justify-content-end mt-4">
                                <button class="btn btn-success btn-air-light" type="submit">Submit</button>
                                <a href="{{ route('product.index') }}"
                                    class="btn btn-primary btn-air-light cancel_button">Back</a>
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
    <script src="{{ asset('assets/js/tree/tree.min.js') }}"></script>
@endpush

@push('custom-js')
    <script src="{{ asset('assets/custom/js/custom-product.js') }}"></script>
@endpush
