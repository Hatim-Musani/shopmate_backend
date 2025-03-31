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
                        <li class="breadcrumb-item"><a href="{{ route('testimonial.index') }}">Testimonials</a></li>
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="default_form" action="{{ route('testimonial.save') }}" method="POST" enctype="multipart/form-data">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="ID" id="ID" value="{{ $data->id ?? '' }}">
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="customer_name">Customer Name <span class="font-danger">*</span></label>
                                        <input class="form-control" id="customer_name" type="text" name="customer_name" placeholder="Enter here" value="{{ $data->customer_name ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                {{-- <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="display_order">Display Order <span class="font-danger">*</span></label>
                                        <input class="form-control" id="display_order" type="text" name="display_order" placeholder="Enter here" value="{{ $data->display_order ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div> --}}
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="review_date">Review Date <span class="font-danger">*</span></label>
                                        <input class="form-control review_date" id="review_date" type="text" name="review_date" placeholder="Enter here" value="{{ $data->review_date ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label" for="rating">Rating <span class="text-danger">*</span></label>
                                        <select class="form-control select2" id="rating" name="rating">
                                            @if (!empty($ratingOption))
                                                @foreach ($ratingOption as $key => $value)
                                                    <option value="{{ $value['id'] }}" {{ !empty($data) && $value['id'] == $data->rating?'selected':'' }}>{{ $value['value'] }}</option>
                                                @endforeach
                                            @endif
                                          </select>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="image_url">Customer Image</label>
                                        <input class="form-control" id="image_url" type="file" name="image_url">
                                        <div class="invalid-feedback"></div>

                                        @if (!empty($data) && !empty($data->old_image_url))
                                        <input type="hidden" name="old_image_url" value="{{ $data->old_image_url }}" id="old_image_url">
                                        <img class="img-thumbnail mt-2" width="200" height="200" src="{{ $data->image_url }}" />
                                    @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="alt_tag">Alt Tag</label>
                                        <input class="form-control" id="alt_tag" type="text" name="alt_tag" placeholder="Enter here" value="{{ $data->alt_tag ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="description">Description <span class="font-danger">*</span></label>
                                        <textarea name="description" id="description" class="form-control editor" placeholder="Enter here">{{ $data->description ?? '' }}</textarea>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="wizard-footer d-flex gap-2 justify-content-end mt-4">
                                <button class="btn btn-success btn-air-light" type="submit">Submit</button>
                                <a href="{{ route('testimonial.index') }}" class="btn btn-primary btn-air-light cancel_button">Back</a>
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

@push('custom-js')
    <script src="{{ asset('assets/custom/js/custom-testimonial.js') }}"></script>
@endpush
