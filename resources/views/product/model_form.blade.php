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
                        <li class="breadcrumb-item active">Brand & Models</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="default_form" action="{{ route('product.modelupdate') }}" method="POST" enctype="multipart/form-data">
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
                                                    <td>{{ $data->code }}</td>
                                                </tr>
                                                <tr>
                                                    <th width="20%">Product Name</th>
                                                    <td>{{ $data->name }}</td>
                                                </tr>
                                                <tr>
                                                    <th width="20%">Default Price</th>
                                                    <td>{{ $data->default_price }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <hr />
                                <div class="col-md-12 mb-3">
                                    <div class="models-title d-flex align-items-center justify-content-between">
                                        <h5>Product Models</h5>
                                        <button class="btn btn-primary" type="button" title="btn btn-primary"
                                            data-bs-toggle="modal" data-bs-target=".addModelPopup">Add
                                            New</button>
                                    </div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <div class="accordion" id="productModelAccordion">
                                        @forelse ($ProductModel as $item)
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="heading{{ $item->id }}">
                                                    <button class="accordion-button accordion-light-primary {{ $loop->first ? 'active':'collapsed' }}"
                                                        type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $item->id }}"
                                                        aria-expanded="false" aria-controls="collapse{{ $item->id }}">{{ $item->model->brand->name }} {{ $item->model->name }}
                                                        @if ($item->is_default)
                                                            <span class="badge badge-dark tag-pills-sm-mb ms-3">Default</span>
                                                        @endif
                                                    </button>
                                                </h2>
                                                <div class="accordion-collapse collapse {{ $loop->first ? 'show':'' }}" id="collapse{{ $item->id }}"
                                                    aria-labelledby="heading{{ $item->id }}" data-bs-parent="#productModelAccordion">
                                                    <div class="accordion-body">
                                                        <input id="name" type="hidden" name="name[{{ $item->id }}]"  value="{{ $item->model->brand->name }} {{ $item->model->name }}">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="mb-3 form-group">
                                                                    <label class="form-label" for="price">Price
                                                                        <span class="font-danger">*</span></label>
                                                                    <input class="form-control" id="price"
                                                                        type="number" name="price[{{ $item->id }}]"
                                                                        placeholder="Enter here" value="{{ $item->price }}" min=1>
                                                                    <div class="invalid-feedback"></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 col-sm-6">
                                                                <div class="mb-3 form-group text-center">
                                                                    <label class="form-label" for="name">Status</label>
                                                                    <div class="custom-switch  icon-state switch-outline">
                                                                        <label class="switch mb-0">
                                                                            <input type="checkbox" class="" name="is_active[{{ $item->id }}]" id="is_active" value="1" {{ $item->is_active?'checked':'' }}><span
                                                                                class="switch-state bg-success"></span>
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 col-sm-6">
                                                                <ul class="d-flex center-badge justify-content-center">
                                                                    @if (!$item->is_default)
                                                                        <a href="javascript:;" class="btn-set-default" data-id="{{ $item->id }}" data-type="model" data-url="{{ route('product.setDefault',['id' => $item->id]) }}">
                                                                            <li class="border-success">
                                                                                <span class="badge badge-success">Default</span>
                                                                                <svg class="svg-w-24 stroke-success">
                                                                                    <use href="{{ asset('assets/svg/iconly-sprite.svg#Chart') }}"></use>
                                                                                </svg>
                                                                            </li>
                                                                        </a>
                                                                    @endif
                                                                    <a href="{{ route('product.attribute',$item->id) }}">
                                                                        <li class="border-info ms-3">
                                                                            <span class="badge badge-info">Varients</span>
                                                                            <svg class="svg-w-24 stroke-info">
                                                                                <use href="{{ asset('assets/svg/iconly-sprite.svg#Category') }}"></use>
                                                                            </svg>
                                                                        </li>
                                                                    </a>
                                                                    <a href="javascript:;" class="btn_delete" data-url="{{ route('product.modelDelete', ['id' => $item->id]) }}">
                                                                        <li class="border-danger ms-3">
                                                                            <span class="badge badge-danger">Delete</span>
                                                                            <svg class="svg-w-24 stroke-danger">
                                                                                <use href="{{ asset('assets/svg/iconly-sprite.svg#Trash') }}"></use>
                                                                            </svg>
                                                                        </li>
                                                                    </a>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="alert alert-light-primary alert-dismissible b-l-primary p-3 no-data" role="alert">
                                            <label class="m-0 p-0">No models found for this product, please add.</label>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                            @if (count($ProductModel) >0)
                                <div class="wizard-footer d-flex gap-2 justify-content-end mt-4">
                                    <button class="btn btn-success btn-air-light" type="submit">Submit</button>
                                    <a href="{{ route('product.index') }}"
                                        class="btn btn-primary btn-air-light cancel_button">Back</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade addModelPopup" tabindex="-1" role="dialog" aria-labelledby="addModelPopupLabel">
        <div class="modal-dialog modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addModelPopupLabel">Product Brand & Models</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form class="default_form" action="{{ route('product.modelSave') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="ID" id="ID" value="{{ $data->id ?? '' }}">
                    <div class="modal-body dark-modal">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="brand_id">Brands <span class="text-danger">*</span></label>
                                    <select class="form-control" id="brand_id" name="brand_id[]" multiple="" data-url="{{route('common.brand_list')}}">
                                        <option value="">Choose a brand</option>
                                        @if (!empty($brands))
                                            @foreach ($brands as $key => $value)
                                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                                            @endforeach
                                        @endif
                                      </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="model_id">Models <span class="text-danger">*</span></label>
                                    <select class="form-control" id="model_id" name="model_id[]" multiple="">
                                        <option value="">Choose a model</option>
                                      </select>
                                    <div class="invalid-feedback"></div>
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

@push('js')
    <script src="{{ asset('assets/plugin/tinymce/tinymce.min.js') }}"></script>
@endpush

@push('custom-js')
    <script src="{{ asset('assets/custom/js/custom-product-varient.js') }}"></script>
@endpush
