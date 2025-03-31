<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyPolicyRequest;
use App\Models\CompanyPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class CompanyPolicyController extends Controller
{
    public $title = "Company Policy";
    function index()
    {
        $pagetitle = 'Manage ' . $this->title;
        return view('company_policy.index', ['title' => $pagetitle]);
    }

    function getDatatable()
    {
        $model = CompanyPolicy::select('id', 'title', 'is_active')->get();

        return DataTables::of($model)
            ->addColumn('actions', function ($model) {
                return '<div class="action-menu text-center">
                <a href="' . route('company_policy.form', ['id' => $model->id]) . '" class="btn btn-success btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Edit"><i class="fas fa-edit"></i></a>
                <button type="button" data-url="' . route('company_policy.delete', ['id' => $model->id]) . '" class="btn btn-danger btn_delete btn-xs ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"  data-bs-original-title="Delete"><i class="fas fa-trash"></i></button>
            </div>';
            })
            ->editColumn('is_active', function ($model) {
                $isChecked = $model->is_active ? 'checked' : '';
                return '<div class="custom-switch text-center icon-state switch-outline">
                        <label class="switch mb-0">
                          <input type="checkbox" class="status_switch" data-url="' . route('company_policy.status', ['id' => $model->id]) . '" ' . $isChecked . '><span class="switch-state bg-success"></span>
                        </label>
                    </div>';
            })
            ->rawColumns(['actions', 'is_active'])
            ->make(true);
    }

    function form($id = '')
    {
        $data = array();
        $pagetitle = 'Add ' . $this->title;
        $policy_list = getPolicyList();

        if (!empty($id)) {
            $data = CompanyPolicy::find($id);
            if (empty($data)) {
                return redirect()->route('company_policy.index')->with('error', $this->title . ' not found.');
            }
            $pagetitle = 'Edit ' . $this->title;
        }
        return view('company_policy.form', [
            'data' => $data,
            'title' => $pagetitle,
            'policy_list' => $policy_list
        ]);
    }

    function submit_form(CompanyPolicyRequest $request)
    {
        if ($request->isMethod('POST')) {
            $id = $request->ID;
            $post_data = [
                'slug' => $request->slug,
                'title' => $request->title,
                'description' => $request->description
            ];

            if ($id > 0) {
                $post_data['updated_by'] = Auth::id();
                $model = CompanyPolicy::find($id)->update($post_data);
                if ($model) {
                    return self::response('ok', $this->title . ' details updated successfully.', [], 200);
                } else {
                    return self::response('error', $this->title . ' details not updated successfully.', [], 400);
                }
            } else {
                $post_data['created_by'] = Auth::id();
                $model = CompanyPolicy::create($post_data);
                if ($model) {
                    return self::response('ok', $this->title . ' added successfully.', [], 200);
                } else {
                    return self::response('error', $this->title . ' not added successfully.', [], 400);
                }
            }
        } else {
            return self::response('error', 'Invalid method', [], 400);
        }
    }

    function delete($id)
    {
        $data = CompanyPolicy::select('id')->find($id);
        if (empty($data)) {
            return self::response('error', $this->title . ' not found.', [], 404);
        }
        $affectedRows = $data->delete();
        if ($affectedRows > 0) {
            return self::response('ok', $this->title . ' deleted successfully.', [], 200);
        } else {
            return self::response('error', $this->title . ' not deleted.', [], 404);
        }
    }

    function activated($id)
    {
        $data = CompanyPolicy::select('id','is_active')->find($id);
        if (empty($data)) {
            return self::response('error', $this->title . ' not found.', [], 404);
        }

        $affectedRows = $data->update([
            'is_active' => !$data->is_active
        ]);

        $status = $data->is_active ? 'activated' : 'deactivated';
        if ($affectedRows > 0) {
            return self::response('ok', $this->title . ' ' . $status . ' successfully.', [], 200);
        } else {
            return self::response('error', $this->title . ' not ' . $status . '.', [], 404);
        }
    }
}
