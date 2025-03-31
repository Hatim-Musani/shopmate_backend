@extends('main')
@section('page-title', $title)
@section('main-content')
    <div class="container-fluid">
        <div class="row page-title">
            <div class="col-sm-6">
                <h3>{{ $title }}</h3>
            </div>
            <div class="col-sm-6">
                <nav>
                    <ol class="breadcrumb justify-content-sm-end align-items-center">
                        <li class="breadcrumb-item"> <a href="{{ route('dashboard') }}">
                                <svg class="svg-color">
                                    <use href="{{ asset('assets/svg/iconly-sprite.svg#Home') }}"></use>
                                </svg></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('category.index') }}">Category</a></li>
                        <li class="breadcrumb-item active">Sub Category</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header border-bottom">
                        <ol class="breadcrumb breadcrumb-colored bg-outline-primary">
                            @foreach ($category as $item)
                                <li class="breadcrumb-item"><a href="{{ route('subCategory.index',$item['id']) }}">{{ $item['name'] }}</a></li>
                            @endforeach
                        </ol>
                    </div>
                    <div class="card-header border-bottom">
                        <a href="{{ route('subCategory.form',$id) }}" class="btn btn-tertiary">Add New</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive theme-scrollbar product-table">
                            <table class="display" id="common-datatable" data-url="{{route('subCategory.datatable',$id)}}">
                                <thead>
                                    <tr>
                                        <th width="10%">#</th>
                                        <th width="10%">Code</th>
                                        <th>Name</th>
                                        <th class="text-center" width="15%">Sub</th>
                                        <th class="text-center" width="15%">Active</th>
                                        <th class="text-center" width="15%">Action</th>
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
@endsection
@push('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/datatables/datatables.css') }}">
@endpush

@push('js')
    <script src="{{ asset('assets/js/datatables/jquery.dataTables.min.js') }}"></script>
@endpush

@push('custom-js')
    <script src="{{ asset('assets/custom/js/custom-sub-category.js') }}"></script>
@endpush
