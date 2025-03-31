<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    public $title = "Customer";
    function index()
    {
        $pagetitle = 'Manage ' . $this->title;
        return view('customer.index', ['title' => $pagetitle]);
    }

    function getDatatable()
    {
        $model = User::select('id',DB::raw('CONCAT(first_name," ",last_name) as full_name'),'mobile_no','email','is_active','is_suspend',DB::raw('IFNULL(DATE_FORMAT(dob,"%d-%m-%Y"),"") as dob'))
        ->where('role_id',3)
        ->orderBy('created_at','desc')
        ->get();

        return DataTables::of($model)
            ->addColumn('actions', function ($model) {
                return '<div class="action-menu text-center">
                <button type="button" data-url="' . route('customer.delete', ['id' => $model->id]) . '" class="btn btn-danger btn_delete btn-xs ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"  data-bs-original-title="Delete"><i class="fas fa-trash"></i></button>
            </div>';
            })
            ->editColumn('is_suspend', function ($model) {
                $isChecked = $model->is_suspend ? 'checked' : '';
                return '<div class="custom-switch text-center icon-state switch-outline">
                        <label class="switch mb-0">
                          <input type="checkbox" data-suspend=1 class="status_switch" data-url="' . route('customer.suspend', ['id' => $model->id]) . '" ' . $isChecked . '><span class="switch-state bg-success"></span>
                        </label>
                    </div>';
            })
            ->editColumn('is_active', function ($model) {
                $class = $model->is_active ? 'badge-success' : 'badge-danger';
                $text = $model->is_active ? 'Active' : 'Deactive';
                return '<div class="customer-status text-center"><span class="badge customer-status '.$class.' rounded-pill text-center">'.$text.'</span></div>';
            })
            ->rawColumns(['actions', 'is_suspend','is_active'])
            ->make(true);
    }

    function delete($id)
    {
        $data = User::select('id')->find($id);
        if (empty($data)) {
            return self::response('error', $this->title . ' not found.', [], 404);
        }
        $affectedRows = $data->delete();
        if ($affectedRows > 0) {
            return self::response('ok', $this->title . ' account deleted successfully.', [], 200);
        } else {
            return self::response('error', $this->title . ' account not deleted.', [], 404);
        }
    }

    function suspend($id)
    {
        $data = User::select('id','is_suspend')->find($id);
        if (empty($data)) {
            return self::response('error', $this->title . ' not found.', [], 404);
        }

        $affectedRows = $data->update([
            'is_suspend' => !$data->is_suspend
        ]);

        $status = $data->is_suspend ? 'suspended' : 'unsuspended';
        if ($affectedRows > 0) {
            return self::response('ok', 'Account '.$status . ' successfully.', [], 200);
        } else {
            return self::response('error', 'Account not '.$status . '.', [], 404);
        }
    }
}
