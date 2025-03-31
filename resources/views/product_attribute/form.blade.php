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
                        <li class="breadcrumb-item"><a href="{{ route('product.model', $data->product->id) }}">Brand &
                                Models</a></li>
                        <li class="breadcrumb-item active">Varients</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form class="default_form" action="{{ route('product.attributeUpdate',$data->id) }}" method="POST"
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
                                    <div class="models-title">
                                        {{-- <h5>Varients</h5> --}}
                                        <div class="title-btn">
                                            <a class="btn btn-primary ms-0" href="{{ route('product.addAttribute',$data->id) }}"><i class="fas fa-plus me-2"></i>Add New</a>
                                            <a class="btn btn-primary ms-2" href="{{ route('product.media',$data->id) }}"><i class="fas fa-photo-video me-2"></i>Manage Media</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <div class="accordion" id="productModelAccordion">
                                        @forelse ($attribute as $item)
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="heading{{ $item->id }}">
                                                    <button class="accordion-button accordion-light-primary {{ $loop->first ? 'active':'collapsed' }}"
                                                        type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $item->id }}"
                                                        aria-expanded="false" aria-controls="collapse{{ $item->id }}">SKU:- {{ $item->sku_code }}
                                                        @if ($item->is_default)
                                                            <span class="badge badge-dark tag-pills-sm-mb ms-3">Default</span>
                                                        @endif
                                                    </button>
                                                </h2>
                                                <div class="accordion-collapse collapse {{ $loop->first ? 'show':'' }}" id="collapse{{ $item->id }}"
                                                    aria-labelledby="heading{{ $item->id }}" data-bs-parent="#productModelAccordion">
                                                    <div class="accordion-body">
                                                        <div class="row">
                                                            <div class="col-lg-8 col-md-12">
                                                                <div class="row g-3 align-items-center">
                                                                    <div class="col-sm-3">
                                                                        <label class="form-label m-0" for="sku_code">SKU Code
                                                                            <span class="font-danger">*</span></label>
                                                                    </div>
                                                                    <div class="col-sm-9">
                                                                        <input class="form-control" id="sku_code"
                                                                        type="text" name="sku_code[{{ $item->id }}]"
                                                                        placeholder="Enter here" value="{{ $item->sku_code }}" min=1>
                                                                        <div class="invalid-feedback"></div>
                                                                    </div>
                                                                    <div class="col-sm-3">
                                                                        <label class="form-label m-0" for="quantity">Quantity
                                                                            <span class="font-danger">*</span></label>
                                                                    </div>
                                                                    <div class="col-sm-9">
                                                                        <input class="form-control" id="quantity"
                                                                        type="number" name="quantity[{{ $item->id }}]"
                                                                        placeholder="Enter here" value="{{ $item->quantity }}" min=0>
                                                                        <div class="invalid-feedback"></div>
                                                                    </div>
                                                                    <div class="col-sm-3">
                                                                        <label class="form-label m-0" for="price">Price
                                                                            <span class="font-danger">*</span></label>
                                                                    </div>
                                                                    <div class="col-sm-9">
                                                                        <input class="form-control" id="price"
                                                                        type="number" name="price[{{ $item->id }}]"
                                                                        placeholder="Enter here" value="{{ $item->price }}" min=1>
                                                                        <div class="invalid-feedback"></div>
                                                                    </div>
                                                                    <div class="col-sm-3">
                                                                        <label class="form-label m-0" for="status">Status</label>
                                                                    </div>
                                                                    <div class="col-sm-9">
                                                                        <div class="custom-switch  icon-state switch-outline">
                                                                            <label class="switch mb-0">
                                                                                <input type="checkbox" class="" name="is_active[{{ $item->id }}]" id="is_active" value="1" {{ $item->is_active?'checked':'' }}><span
                                                                                    class="switch-state bg-success"></span>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 col-md-12">
                                                                <ul class="d-flex center-badge justify-content-center">
                                                                    @if (!$item->is_default)
                                                                        <a href="javascript:;" class="btn-set-default" data-id="{{ $item->id }}" data-type="sku" data-url="{{ route('product.setDefaultAttribute',['sub_id' => $item->id,'id' => $data->id]) }}">
                                                                            <li class="border-success">
                                                                                <span class="badge badge-success">Default</span>
                                                                                <svg class="svg-w-24 stroke-success">
                                                                                    <use href="{{ asset('assets/svg/iconly-sprite.svg#Chart') }}"></use>
                                                                                </svg>
                                                                            </li>
                                                                        </a>
                                                                    @endif
                                                                    <a href="javascript:;" data-id="{{ $item->id }}" data-type="sku" data-url="{{ route('product.singleAttribute',['sub_id' => $item->id,'id' => $data->id]) }}" class="btn-single-attribute">
                                                                        <li class="border-info ms-3">
                                                                            <span class="badge badge-info">Attributes</span>
                                                                            <svg class="svg-w-24 stroke-info">
                                                                                <use href="{{ asset('assets/svg/iconly-sprite.svg#Category') }}"></use>
                                                                            </svg>
                                                                        </li>
                                                                    </a>
                                                                    <a href="javascript:;" data-url="{{ route('product.attributeDelete',['sub_id' => $item->id,'id' => $data->id]) }}" class="btn_delete">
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
                                        <label class="m-0 p-0">No attributes found for this model, please add.</label>
                                        </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                            @if (count($attribute) >0)
                                <div class="wizard-footer d-flex gap-2 justify-content-end mt-4">
                                    <button class="btn btn-success btn-air-light" type="submit">Submit</button>
                                    <a href="{{ route('product.model', $data->product->id) }}"
                                        class="btn btn-primary btn-air-light cancel_button">Back</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade editAttributePopup" tabindex="-1" role="dialog" aria-labelledby="editAttributePopupLabel">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editAttributePopupLabel">Product Attribute</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form class="default_form" action="{{ route('product.saveAttribute',$data->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body dark-modal">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <div class="table-responsive product-attribute" id="table0" data-id="0">
                                    <table class="table table-bordered checkbox-td-width">
                                        <thead>
                                            <tr>
                                                <th width="35%">Attribute</th>
                                                <th width="55%">Attribute Value</th>
                                                <th class="text-center" width="10%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="3" class="text-center">
                                                    <button data-id="0" data-url={{ route('product.addItemRow',$data->id) }} data-form=1 class="btn btn-primary add-item-row" type="button"><i class="fas fa-plus"></i></button>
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

@push('custom-js')
    <script src="{{ asset('assets/custom/js/custom-product-varient.js') }}"></script>
@endpush
