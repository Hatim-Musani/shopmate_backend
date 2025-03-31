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
                        <li class="breadcrumb-item"><a href="{{ route('company_policy.index') }}">Company Policy</a></li>
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="default_form" action="{{ route('company_policy.save') }}" method="POST" enctype="multipart/form-data">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="ID" id="ID" value="{{ $data->id ?? '' }}">
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="slug">Policy Type <span class="font-danger">*</span></label>
                                        <select class="form-control select2" id="slug" name="slug" data-placeholder="Select policy">
                                            <option value="">-- Select --</option>
                                            @if (!empty($policy_list))
                                                @foreach ($policy_list as $key => $value)
                                                    <option value="{{ $value['slug'] }}" {{ !empty($data) && $data->slug == $value['slug']?'selected':''  }}>{{ $value['name'] }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="title">Title <span class="font-danger">*</span></label>
                                        <input class="form-control" id="title" type="text" name="title" placeholder="Enter here" value="{{ $data->title ?? '' }}">
                                        <div class="invalid-feedback"></div>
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
                                <a href="{{ route('company_policy.index') }}" class="btn btn-primary btn-air-light cancel_button">Back</a>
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
