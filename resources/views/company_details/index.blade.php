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
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="default_form" action="{{ route('company_details.save') }}" method="POST" enctype="multipart/form-data">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="ID" id="ID" value="{{ $data->id ?? '' }}">
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="phone_number">Contact Number <span class="font-danger">*</span></label>
                                        <input class="form-control" id="phone_number" type="text" name="phone_number" placeholder="Enter here" value="{{ $data->phone_number ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="email">Email address <span class="font-danger">*</span></label>
                                        <input class="form-control" id="email" type="text" name="email" placeholder="Enter here" value="{{ $data->email ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="state_id">State <span class="text-danger">*</span></label>
                                        <select class="form-control select2" id="state_id" name="state_id" data-placeholder="Select state">
                                            <option value="">--SELECT--</option>
                                            @if (!empty($state))
                                                @foreach ($state as $key => $value)
                                                    <option value="{{ $value->id }}" {{ !empty($data) && $data->state_id == $value->id ?'selected':'' }}>{{ $value->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="address">Address <span class="font-danger">*</span></label>
                                        <textarea name="address" id="address" class="form-control editor" placeholder="Enter here">{{ $data->address ?? '' }}</textarea>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="map_address">Google Map Location <span class="font-danger">*</span></label>
                                        <input class="form-control" id="map_address" type="text" name="map_address" placeholder="Enter here" value="{{ $data->map_address ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <hr />
                                <div class="col-md-12 mb-3">
                                    <h5>Social Media</h5>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="facebook_link">Facebook Link</label>
                                        <input class="form-control" id="facebook_link" type="text" name="facebook_link" placeholder="Enter here" value="{{ $data->facebook_link ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="twitter_link">Twitter Link</label>
                                        <input class="form-control" id="twitter_link" type="text" name="twitter_link" placeholder="Enter here" value="{{ $data->twitter_link ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="linkedin_link">Linkedin Link</label>
                                        <input class="form-control" id="linkedin_link" type="text" name="linkedin_link" placeholder="Enter here" value="{{ $data->linkedin_link ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="youtube_link">Youtube Link</label>
                                        <input class="form-control" id="youtube_link" type="text" name="youtube_link" placeholder="Enter here" value="{{ $data->youtube_link ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="instagram_link">Instagram Link</label>
                                        <input class="form-control" id="instagram_link" type="text" name="instagram_link" placeholder="Enter here" value="{{ $data->instagram_link ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="wizard-footer d-flex gap-2 justify-content-start mt-4">
                                <button class="btn btn-success btn-air-light" type="submit">Submit</button>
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
    <script src="{{ asset('assets/plugin/tinymce/tinymce.min.js') }}"></script>
@endpush
