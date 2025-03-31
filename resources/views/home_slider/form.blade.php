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
                        <li class="breadcrumb-item"><a href="{{ route('home_slider.index') }}">Home Slider</a></li>
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="default_form" action="{{ route('home_slider.save') }}" method="POST" enctype="multipart/form-data">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="ID" id="ID" value="{{ $data->id ?? '' }}">
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="image_url">Image <span class="font-danger">*</span></label>
                                        <input class="form-control" id="image_url" type="file" name="image_url">
                                        <div class="invalid-feedback"></div>

                                        @if (!empty($data))
                                        <input type="hidden" name="old_image_url" value="{{ $data->old_image_url }}" id="old_image_url">
                                        <img class="page-img img-thumbnail mt-2" width="200" height="150" src="{{ $data->image_url }}" />
                                    @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="display_order">Display Order <span class="font-danger">*</span></label>
                                        <input class="form-control" id="display_order" type="number" name="display_order" placeholder="Enter here" value="{{ $data->display_order ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="alt_tag">Alt Tag</label>
                                        <input class="form-control" id="alt_tag" type="text" name="alt_tag" placeholder="Enter here" value="{{ $data->alt_tag ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="banner_text1">Banner Text 1</label>
                                        <input class="form-control" id="banner_text1" type="text" name="banner_text1" placeholder="Enter here" value="{{ $data->banner_text1 ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="banner_text2">Banner Text 2</label>
                                        <input class="form-control" id="banner_text2" type="text" name="banner_text2" placeholder="Enter here" value="{{ $data->banner_text2 ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="redirect_link">Redirect Link</label>
                                        <input class="form-control" id="redirect_link" type="text" name="redirect_link" placeholder="Enter here" value="{{ $data->redirect_link ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <div class="form-check checkbox checkbox-solid-info">
                                            <input class="form-check-input" id="is_scheduled" type="checkbox" name="is_scheduled"  value="1" {{ (!empty($data) && $data->is_scheduled) ? 'checked':'' }}>
                                            <label class="form-check-label" for="is_scheduled">IS SCHEDULED SLIDER?</label>
                                          </div>
                                    </div>
                                </div>

                                <div class="col-md-12 scheduled-date {{ (!empty($data) && $data->is_scheduled) ? '':'d-none' }}">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="scheduled_date">Scheduled Date <span class="font-danger">*</span></label>
                                        <input class="form-control scheduled_date" id="scheduled_date" value="{{ (!empty($data) && $data->is_scheduled) ? $data->scheduled_date:'' }}" name="scheduled_date" type="text" placeholder="select date">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="wizard-footer d-flex gap-2 justify-content-end mt-4">
                                <button class="btn btn-success btn-air-light" type="submit">Submit</button>
                                <a href="{{ route('home_slider.index') }}" class="btn btn-primary btn-air-light cancel_button">Back</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('custom-js')
    <script src="{{ asset('assets/custom/js/custom-home-slider.js') }}"></script>
@endpush
