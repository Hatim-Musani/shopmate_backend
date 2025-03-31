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
                        <li class="breadcrumb-item"><a href="{{ route('uploadLog.index') }}">Logs</a></li>
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header border-bottom">
                        <a href="{{ $data->error_file_name }}" class="btn btn-tertiary">Download Error Mark Excel</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive current-member">
                            <table class="table table-bordered checkbox-td-width">
                                <tbody>
                                    @foreach ($data->errors as $sheetId => $sheet)
                                        @php
                                            $sheetName='';
                                            if($sheetId == 'sheet0'){
                                                $sheetName = 'Main Product';
                                            } else if($sheetId == 'sheet1'){
                                                $sheetName = 'Varient';
                                            } else if($sheetId == 'sheet2'){
                                                $sheetName = 'Media';
                                            }
                                        @endphp
                                        <tr>
                                            <th class="bg-info text-white" colspan=2>Sheet Name :- {{ $sheetName }}</th>
                                        </tr>
                                        @foreach ($sheet as $rowId => $row)
                                            <tr>
                                                <th class="bg-danger text-white" colspan=2>Row {{ $rowId }}</th>
                                            </tr>
                                            @foreach ($row as $cellId => $cell)
                                                <tr>
                                                    <th>Cell {{ chr($cellId + 64); }}</th>
                                                    <td>{{ $cell }}</td>
                                                <tr>
                                            @endforeach
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <hr/>
                        <div class="wizard-footer d-flex gap-2 justify-content-end mt-4">
                            <a href="{{ route('uploadLog.index') }}" class="btn btn-primary btn-air-light cancel_button">Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
