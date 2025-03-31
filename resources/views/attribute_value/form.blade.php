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
                        <li class="breadcrumb-item"><a href="{{ route('attributeValue.index',['id'=>$attribute->id]) }}">Attribute Value</a></li>
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="default_form" action="{{ route('attributeValue.save',['id'=>$attribute->id]) }}" method="POST" enctype="multipart/form-data">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="ID" id="ID" value="{{ $data->id ?? '' }}">
                                <div class="col-md-12 mb-3">
                                    <div class="table-responsive current-member">
                                        <table class="table table-bordered checkbox-td-width">
                                            <tbody>
                                                <tr>
                                                    <th width="20%">Attribute Name</th>
                                                    <td width="20%">{{ $attribute->name }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="title">Attribute Value <span class="font-danger">*</span></label>
                                        <input class="form-control" id="title" type="text" name="title" placeholder="Enter here" value="{{ $data->title ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                @if (str_contains(strtolower($attribute->name),'color') || str_contains(strtolower($attribute->name),'colour'))
                                    <div class="col-md-12">
                                        <div class="mb-3 form-group">
                                            <label class="form-label" for="additional">Color Code</label>
                                            <input class="form-control form-control-color" id="additional" name="additional" type="color" value="{{ $data->additional ?? '' }}" style="width:100px">
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="wizard-footer d-flex gap-2 justify-content-end mt-4">
                                <button class="btn btn-success btn-air-light" type="submit">Submit</button>
                                <a href="{{ route('attributeValue.index',['id'=>$attribute->id]) }}" class="btn btn-primary btn-air-light cancel_button">Back</a>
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
