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
                        <li class="breadcrumb-item"><a href="{{ route('category.index') }}">Category</a></li>
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="default_form" action="{{ route('category.save') }}" method="POST" enctype="multipart/form-data">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="ID" id="ID" value="{{ $data->id ?? '' }}">
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="name">Category Code <span class="font-danger">*</span></label>
                                        <input class="form-control" id="code" type="text" name="code" placeholder="Enter here" value="{{ $data->code ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="name">Category Name <span class="font-danger">*</span></label>
                                        <input class="form-control" id="name" type="text" name="name" placeholder="Enter here" value="{{ $data->name ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="icon_image_url">Icon Image</label>
                                        <input class="form-control" id="icon_image_url" type="file" name="icon_image_url">
                                        <div class="invalid-feedback"></div>

                                        @if (!empty($data) && !empty($data->old_icon_image_url))
                                        <input type="hidden" name="old_icon_image_url" value="{{ $data->old_icon_image_url }}" id="old_icon_image_url">
                                        <img class="page-img img-thumbnail mt-2" width="200" height="150" src="{{ $data->icon_image_url }}" />
                                    @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="image_url">Image</label>
                                        <input class="form-control" id="image_url" type="file" name="image_url">
                                        <div class="invalid-feedback"></div>

                                        @if (!empty($data) && !empty($data->old_image_url))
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

                                {{-- <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="description">Category Attributes <span class="font-danger">*</span></label>
                                        <select id='attribute_id' name="attribute_id[]" multiple='multiple' class="multiselect">
                                            @foreach ($attribute as $key => $value)
                                                <option value='{{ $value->id }}' {{ isset($value->category) && count($value->category)>0 ? 'selected':'' }}>{{ $value->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div> --}}

                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="description">Description</label>
                                        <textarea name="description" id="description" class="form-control editor" placeholder="Enter here">{{ $data->description ?? '' }}</textarea>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="wizard-footer d-flex gap-2 justify-content-end mt-4">
                                <button class="btn btn-success btn-air-light" type="submit">Submit</button>
                                <a href="{{ route('category.index') }}" class="btn btn-primary btn-air-light cancel_button">Back</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugin/multi-select/multi-select.css') }}">
@endpush

@push('js')
    <script src="{{ asset('assets/plugin/multi-select/jquery.multi-select.js') }}"></script>
@endpush

@push('js')
    <script src="{{ asset('assets/plugin/tinymce/tinymce.min.js') }}"></script>
@endpush

@push('custom-js')
    <script src="{{ asset('assets/custom/js/custom-category.js') }}"></script>
@endpush
