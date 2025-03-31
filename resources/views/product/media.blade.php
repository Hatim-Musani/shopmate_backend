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
                        <li class="breadcrumb-item"><a href="{{ route('product.index') }}">Products</a></li>
                        <li class="breadcrumb-item active">Gallery</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <ul class="nav nav-tabs border-tab nav-info mb-0" id="media-tab" role="tablist">
                                    <a class="btn btn-primary ms-0 add-popup-btn" href="javascript:;" data-url="{{ route('common.product_code') }}">Add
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
                                                                <img src="{{ $item->media->media_url }}" alt="{{ $item->media->alt_tag }}" />
                                                            </a>
                                                            <div class="image-action text-center">
                                                                <button type="button" class="btn btn-xs btn-success btn_edit_media" data-url="{{ route('product.galleryDetails', ['id'=>$item->media->id]) }}">Edit</button>
                                                                <button type="button" data-url="{{ route('product.galleryDelete', ['id'=>$item->media->id]) }}" class="btn btn-xs btn-danger ms-2 btn_delete_media btn_delete">Delete</button>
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
                                                                <img src="{{ $item->media->media_url }}" alt="{{ $item->media->alt_tag }}" />
                                                            </a>
                                                            <div class="image-action text-center">
                                                                <button type="button" class="btn btn-xs btn-success btn_edit_media" data-url="{{ route('product.galleryDetails', ['id'=>$item->media->id]) }}">Edit</button>
                                                                <button type="button" data-url="{{ route('product.galleryDelete', ['id'=>$item->media->id]) }}" class="btn btn-xs btn-danger ms-2 btn_delete_media btn_delete">Delete</button>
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
                <form class="image_form" action="{{ route('product.submitGallery') }}" method="POST"
                    enctype="multipart/form-data" data-form=0 data-formtype="image">
                    @csrf
                    <div class="modal-body dark-modal">
                        <input type="hidden" name="get_sku_url" value="{{ route('common.product_sku') }}">
                        <div class="row">
                            <div class="col-lg-6 col-md-12">
                                <div class="mb-3 form-group">
                                    <label class="form-label" for="product_images">Images <span
                                            class="font-danger">*</span></label>
                                    <input class="form-control" id="product_images" data-id=0 data-form=0 type="file" name="product_images[]" multiple>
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
                    <h5 class="modal-title" id="editMediaPopupLabel">Edit Image</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form class="image_form" action="{{ route('product.galleryUpdate') }}" method="POST"
                    enctype="multipart/form-data" data-form=1 data-formtype="image">
                    @csrf
                    <div class="modal-body dark-modal">
                        <input type="hidden" name="ID" id="ID" value="">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <div class="row">
                                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 image-div gallery">
                                        <div class="image-box">
                                            <img class="mb-0" src="" />
                                        </div>
                                    </div>
                                    <div class="col-xl-10 col-lg-9 col-md-8 col-sm-6 image-div">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label" for="alt_tag">Alt tag</label>
                                                    <input type="text" placeholder="Enter alt tag" id="alt_tag" name="alt_tag"
                                                    class="form-control mb-2" value="" />
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label" for="edit_image_product_id">Product</label>
                                                    <select class="form-control edit_product_id" id="edit_image_product_id" name="product_id[]" multiple="">
                                                        <option value="">Choose Product</option>
                                                        </select>
                                                    <div class="invalid-feedback"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label" for="edit_image_sku_id">SKUs</label>
                                                    <select class="form-control edit_sku_id" id="edit_image_sku_id" name="sku_id[]" multiple="">
                                                        <option value="">Choose SKUs</option>
                                                        </select>
                                                    <div class="invalid-feedback"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="table-responsive product-sku" id="table2" data-id="0">
                                                    <table class="table table-bordered checkbox-td-width">
                                                        <thead>
                                                            <tr>
                                                                <th width="75%">SKU</th>
                                                                <th class="text-center" width="20%">Is Default</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        </tbody>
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

    <div class="modal fade" tabindex="-1" id="addVideoPopup" role="dialog" aria-labelledby="addVideoPopupLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addVideoPopupLabel">Add Videos</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form class="image_form" action="{{ route('product.submitGallery') }}" method="POST"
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
                <form class="image_form" action="{{ route('product.galleryUpdate') }}" method="POST"
                    enctype="multipart/form-data" data-form=3 data-formtype="video">
                    @csrf
                    <div class="modal-body dark-modal">
                        <input type="hidden" name="ID" id="ID" value="">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <div class="row">
                                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 image-div gallery">
                                        <div class="image-box mb-1">
                                            <img class="mb-0" src="" />
                                        </div>
                                    </div>
                                    <div class="col-xl-10 col-lg-9 col-md-8 col-sm-6 image-div">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label" for="video_url">Video URL <span class="text-danger">*</span></label>
                                                    <input type="text" placeholder="Enter video url" id="video_url" name="video_url" class="form-control" value="" />
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label" for="alt_tag">Alt tag</label>
                                                    <input type="text" placeholder="Enter alt tag" id="alt_tag" name="alt_tag" class="form-control" value="" />
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label" for="edit_video_product_id">Product</label>
                                                    <select class="form-control edit_product_id" id="edit_video_product_id" name="product_id[]" multiple="">
                                                        <option value="">Choose Product</option>
                                                        </select>
                                                    <div class="invalid-feedback"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label" for="edit_video_sku_id">SKUs</label>
                                                    <select class="form-control edit_sku_id" id="edit_video_sku_id" name="sku_id[]" multiple="">
                                                        <option value="">Choose SKUs</option>
                                                        </select>
                                                    <div class="invalid-feedback"></div>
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
@endsection

@push('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/fancybox/jquery.fancybox.min.css') }}">
@endpush

@push('js')
    <script src="{{ asset('assets/js/vendors/fancybox/jquery.fancybox.min.js') }}"></script>
@endpush

@push('custom-js')
    <script src="{{ asset('assets/custom/js/custom-product-gallery.js') }}"></script>
@endpush
