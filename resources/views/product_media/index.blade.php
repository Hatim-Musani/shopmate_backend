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
                        <li class="breadcrumb-item"><a href="{{ route('product.attribute', $data->id) }}">Varients</a></li>
                        <li class="breadcrumb-item active">Media</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="default_form" action="{{ route('product.attributeUpdate', $data->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="ID" id="ID" value="{{ $data->id ?? '' }}">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <div class="table-responsive current-member">
                                        <table class="table table-bordered checkbox-td-width">
                                            <tbody>
                                                <tr>
                                                    <th width="20%">Product Code</th>
                                                    <td>{{ $data->product->code }}</td>
                                                </tr>
                                                <tr>
                                                    <th width="20%">Product Name</th>
                                                    <td>{{ $data->product->name }}</td>
                                                </tr>
                                                <tr>
                                                    <th width="20%">Brand & Mobel</th>
                                                    <td>{{ $data->model->brand->name }} {{ $data->model->name }}</td>
                                                </tr>
                                                <tr>
                                                    <th width="20%">Price</th>
                                                    <td>{{ $data->price }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <hr />
                                <div class="col-md-12 mb-3">
                                    <ul class="nav nav-tabs border-tab nav-info mb-0" id="media-tab" role="tablist">
                                        <a class="btn btn-primary ms-0 add-popup-btn" href="javascript:;">Add
                                            New</a>
                                        <li class="nav-item" role="presentation"><a
                                            class="nav-link nav-border font-info tab-info active"
                                            id="bottom-image-tab" data-bs-toggle="tab" href="#bottom-image"
                                            role="tab" aria-controls="bottom-image" aria-selected="true"><i class="fas fa-image"></i>Images</a></li>
                                        <li class="nav-item" role="presentation"><a
                                                class="nav-link nav-border font-info tab-info pt-0" id="bottom-video-tab"
                                                data-bs-toggle="tab" href="#bottom-video" role="tab"
                                                aria-controls="bottom-video" aria-selected="false" tabindex="-1"><i class="fas fa-video"></i>Videos</a></li>
                                    </ul>
                                    <div class="tab-content" id="media-tabContent">
                                        <div class="tab-pane fade active show" id="bottom-image" role="tabpanel"
                                            aria-labelledby="bottom-image-tab">
                                            <div class="card-body px-0 pb-0">
                                                <div class="row">
                                                    @forelse ($images as $item)
                                                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                                            <div class="image-box">
                                                                <a href="{{ $item->media->media_url }}"
                                                                    data-fancybox="gallery">
                                                                    <img src="{{ $item->media->media_url }}" alt="{{ $item->alt_tag }}" />
                                                                </a>
                                                                <div class="image-action text-center">
                                                                    <button type="button" class="btn btn-xs btn-success btn_edit_media" data-url="{{ route('product.singleMedia',['id'=>$item->product_brand_model_id,'sub_id'=>$item->media->id]) }}">Edit</button>
                                                                    <button type="button" data-url="{{ route('product.mediaDelete', ['id'=>$item->product_brand_model_id,'sub_id'=>$item->media->id]) }}" class="btn btn-xs btn-danger ms-2 btn_delete_media btn_delete" >Delete</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @empty
                                                        <div class="alert alert-light-primary alert-dismissible b-l-primary p-3 no-data" role="alert">
                                                            <label class="m-0 p-0">No images found for this model, please add.</label>
                                                        </div>
                                                    @endforelse
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="bottom-video" role="tabpanel"
                                            aria-labelledby="bottom-video-tab">
                                            <div class="card-body px-0 pb-0">
                                                <div class="row">
                                                    @forelse ($videos as $item)
                                                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                                            <div class="image-box">
                                                                <a href="{{ $item->media->video_url }}"
                                                                    data-fancybox="video-gallery">
                                                                    <div class="video-play-icon"><i class="fas fa-play"></i></div>
                                                                    <img src="{{ $item->media->media_url }}" alt="{{ $item->alt_tag }}" />
                                                                </a>
                                                                <div class="image-action text-center">
                                                                    <button type="button" class="btn btn-xs btn-success btn_edit_media" data-url="{{ route('product.singleMedia',['id'=>$item->product_brand_model_id,'sub_id'=>$item->media->id]) }}">Edit</button>
                                                                    <button type="button" data-url="{{ route('product.mediaDelete', ['id'=>$item->product_brand_model_id,'sub_id'=>$item->media->id]) }}" class="btn btn-xs btn-danger ms-2 btn_delete_media btn_delete" >Delete</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @empty
                                                        <div class="alert alert-light-primary alert-dismissible b-l-primary p-3 no-data" role="alert">
                                                            <label class="m-0 p-0">No videos found for this model, please add.</label>
                                                        </div>
                                                    @endforelse
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="addImagesPopup" role="dialog" aria-labelledby="addImagesPopupLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addImagesPopupLabel">Add Images</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form class="image_form" action="{{ route('product.addImage', $data->id) }}" method="POST"
                    enctype="multipart/form-data" data-form=0 data-formtype="image">
                    @csrf
                    <div class="modal-body dark-modal">
                        <div class="row">
                            <div class="col-lg-6 col-md-12">
                                <div class="mb-3 form-group">
                                    <label class="form-label" for="product_images">Images <span
                                            class="font-danger">*</span></label>
                                    <input class="form-control" id="product_images" data-id=0 data-form=0 type="file"
                                        name="product_images[]" multiple>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="accordion d-none" id="previewImageAccordion">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading1">
                                            <button class="accordion-button accordion-light-primary active" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse1"
                                                aria-expanded="false" aria-controls="collapse1">Preview Images
                                            </button>
                                        </h2>
                                        <div class="accordion-collapse collapse show" id="collapse1"
                                            aria-labelledby="heading1" data-bs-parent="#previewImageAccordion">
                                            <div class="accordion-body">
                                                <div class="row" id="previewBlock">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading2">
                                            <button class="accordion-button accordion-light-primary collapsed"
                                                type="button" data-bs-toggle="collapse" data-bs-target="#collapse2"
                                                aria-expanded="false" aria-controls="collapse2">Map Images With Varient
                                            </button>
                                        </h2>
                                        <div class="accordion-collapse collapse" id="collapse2"
                                            aria-labelledby="heading2" data-bs-parent="#previewImageAccordion">
                                            <div class="accordion-body">
                                                <div class="table-responsive product-sku" id="table0" data-id="0">
                                                    <table class="table table-bordered checkbox-td-width">
                                                        <thead>
                                                            <tr>
                                                                <th width="35%">SKU</th>
                                                                <th width="55%">Varient Details</th>
                                                                <th class="text-center" width="10%">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <td colspan="3" class="text-center">
                                                                    <button class="btn btn-primary add-sku-row"
                                                                        type="button"
                                                                        data-url={{ route('product.addSkuLine', $data->id) }}
                                                                        data-form=0 data-isedit=0><i
                                                                            class="fas fa-plus"></i></button>
                                                                </td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary" type="submit">Save </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="editMediaPopup" role="dialog" aria-labelledby="editMediaPopupLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editMediaPopupLabel">Edit Image Attributes</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form class="image_form" action="{{ route('product.updateMedia', $data->id) }}" method="POST"
                    enctype="multipart/form-data" data-form=1 data-formtype="image">
                    @csrf
                    <div class="modal-body dark-modal">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <div class="row">
                                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 image-div">
                                        <div class="image-box">
                                            <img class="mb-0" src="" />
                                        </div>
                                    </div>
                                    <div class="col-xl-10 col-lg-9 col-md-8 col-sm-6 image-div">
                                        <label class="form-label" for="alt_tag">Alt tag</label>
                                        <input type="text" placeholder="Enter alt tag" id="alt_tag" name="alt_tag"
                                            class="form-control mb-2" value="" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="table-responsive product-sku" id="table1" data-id="1">
                                    <table class="table table-bordered checkbox-td-width">
                                        <thead>
                                            <tr>
                                                <th width="25%">SKU</th>
                                                <th width="55%">Varient Details</th>
                                                <th class="text-center" width="10%">Is Default</th>
                                                <th class="text-center" width="10%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="4" class="text-center">
                                                    <button class="btn btn-primary add-sku-row" type="button"
                                                        data-url={{ route('product.addSkuLine', $data->id) }} data-form=1
                                                        data-isedit=1><i class="fas fa-plus"></i></button>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary" type="submit">Save </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="addVideoPopup" role="dialog" aria-labelledby="addVideoPopupLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addVideoPopupLabel">Add Videos</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form class="image_form" action="{{ route('product.addImage', $data->id) }}" method="POST"
                    enctype="multipart/form-data" data-form=2 data-formtype="video">
                    @csrf
                    <div class="modal-body dark-modal">
                        <div class="row">
                            <div class="col-lg-6 col-md-12">
                                <div class="mb-3 form-group">
                                    <label class="form-label" for="video_thumbnail">Thumbnails <span
                                            class="font-danger">*</span></label>
                                    <input class="form-control" id="video_thumbnail" data-id=2 data-form=2 type="file"
                                        name="video_thumbnail[]" multiple>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="accordion d-none" id="previewVideoAccordion">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="videoheading1">
                                            <button class="accordion-button accordion-light-primary active" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse1"
                                                aria-expanded="false" aria-controls="collapse1">Thumbnail And Video Link
                                            </button>
                                        </h2>
                                        <div class="accordion-collapse collapse show" id="collapse1"
                                            aria-labelledby="videoheading1" data-bs-parent="#previewVideoAccordion">
                                            <div class="accordion-body">
                                                <div class="row" id="previewVideoBlock">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="videoheading2">
                                            <button class="accordion-button accordion-light-primary collapsed"
                                                type="button" data-bs-toggle="collapse" data-bs-target="#collapse2"
                                                aria-expanded="false" aria-controls="collapse2">Map Video With Varient
                                            </button>
                                        </h2>
                                        <div class="accordion-collapse collapse" id="collapse2"
                                            aria-labelledby="videoheading2" data-bs-parent="#previewVideoAccordion">
                                            <div class="accordion-body">
                                                <div class="table-responsive product-sku" id="table2" data-id="2">
                                                    <table class="table table-bordered checkbox-td-width">
                                                        <thead>
                                                            <tr>
                                                                <th width="35%">SKU</th>
                                                                <th width="55%">Varient Details</th>
                                                                <th class="text-center" width="10%">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <td colspan="3" class="text-center">
                                                                    <button class="btn btn-primary add-sku-row"
                                                                        type="button"
                                                                        data-url={{ route('product.addSkuLine', $data->id) }}
                                                                        data-form=2 data-isedit=0><i
                                                                            class="fas fa-plus"></i></button>
                                                                </td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary" type="submit">Save </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="editVideoPopup" role="dialog" aria-labelledby="editVideoPopupLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editVideoPopupLabel">Edit Video Attributes</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form class="image_form" action="{{ route('product.updateMedia', $data->id) }}" method="POST"
                    enctype="multipart/form-data" data-form=3 data-formtype="video">
                    @csrf
                    <div class="modal-body dark-modal">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <div class="row">
                                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 image-div">
                                        <div class="image-box mb-1">
                                            <img class="mb-0" src="" />
                                        </div>
                                    </div>
                                    <div class="col-xl-10 col-lg-9 col-md-8 col-sm-6 image-div">
                                        <label class="form-label" for="video_url">Video URL <span class="text-danger">*</span></label>
                                        <input type="text" placeholder="Enter video url" id="video_url" name="video_url"
                                            class="form-control mb-2" value="" />

                                        <label class="form-label" for="alt_tag">Alt tag</label>
                                        <input type="text" placeholder="Enter alt tag" id="alt_tag" name="alt_tag"
                                            class="form-control mb-2" value="" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="table-responsive product-sku" id="table3" data-id="3">
                                    <table class="table table-bordered checkbox-td-width">
                                        <thead>
                                            <tr>
                                                <th width="35%">SKU</th>
                                                <th width="55%">Varient Details</th>
                                                <th class="text-center" width="10%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="4" class="text-center">
                                                    <button class="btn btn-primary add-sku-row" type="button"
                                                        data-url={{ route('product.addSkuLine', $data->id) }} data-form=3
                                                        data-isedit=1><i class="fas fa-plus"></i></button>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary" type="submit">Save </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/fancybox/jquery.fancybox.min.css') }}">
@endpush

@push('js')
    <script src="{{ asset('assets/js/vendors/fancybox/jquery.fancybox.min.js') }}"></script>
@endpush

@push('custom-js')
    <script src="{{ asset('assets/custom/js/custom-product-media.js') }}"></script>
@endpush
