<?php

namespace App\Http\Controllers;

use App\Models\ProductUploadLog;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ProductUploadLogController extends Controller
{
    public $title = "Product upload logs";
    function index()
    {
        $pagetitle = 'Manage ' . $this->title;
        return view('product_upload_log.index', ['title' => $pagetitle]);
    }

    function getDatatable()
    {
        $model = ProductUploadLog::select('id','file_name','type','status',DB::raw('DATE_FORMAT(created_at,"%d-%m-%Y %h:%i%p") as uploaded_on'))
        ->get();

        return DataTables::of($model)
            ->editColumn('type', function ($model) {
                if($model->type == 'stock'){
                    $class = 'badge-primary';
                }else{
                    $class = 'badge-info';
                }
                return '<div class="log-status text-center"><span class="badge log-status '.$class.' rounded-pill text-center">'.strtoupper($model->type).'</span></div>';
            })
            ->editColumn('status', function ($model) {
                if($model->status == 'success'){
                    $class = 'badge-success';
                }else if($model->status == 'in process'){
                    $class = 'badge-primary';
                }else if($model->status == 'failed'){
                    $class = 'badge-danger';
                }else{
                    $class = 'badge-warning';
                }
                if($model->status == 'failed'){
                    return '<a href="'.route('uploadLog.error',$model->id).'"><div class="log-status text-center"><span class="badge log-status '.$class.' rounded-pill text-center">'.strtoupper($model->status).'</span></div></a>';
                }else{
                    return '<div class="log-status text-center"><span class="badge log-status '.$class.' rounded-pill text-center">'.strtoupper($model->status).'</span></div>';
                }
            })
            ->rawColumns(['type', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    function error_details($id){
        $file_path =
        $log = ProductUploadLog::select('*',DB::raw("CONCAT('" . getUploadLink(getConst('STORAGE_DIR').getConst('FAILED_EXCEL_DIR')) . "', error_file_name) as error_file_name"))->find($id);
        if($log->status != 'failed'){
            return redirect()->route('uploadLog.index')->with('error', 'Uploading status is '.$log->status.'.');
        }
        $pagetitle = 'Uploading Error';
        return view('product_upload_log.form', ['data' => $log, 'title' => $pagetitle]);
    }
}
