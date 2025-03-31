<?php

namespace App\Http\Controllers;

use App\Http\Requests\MasterAttributeRequest;
use App\Models\MasterAttribute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class MasterAttributeController extends Controller
{
    public $title = "Attribute";
    function index()
    {
        $pagetitle = 'Manage ' . $this->title;
        return view('attribute.index', ['title' => $pagetitle]);
    }

    function getDatatable()
    {
        $model = MasterAttribute::select('id', 'name', 'is_active')->withCount('values')->get();
        return DataTables::of($model)
            ->addColumn('actions', function ($model) {
                return '<div class="action-menu text-center">
                <a href="' . route('attribute.form', ['id' => $model->id]) . '" class="btn btn-success btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Edit"><i class="fas fa-edit"></i></a>
                <button type="button" data-url="' . route('attribute.delete', ['id' => $model->id]) . '" class="btn btn-danger btn_delete btn-xs ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"  data-bs-original-title="Delete"><i class="fas fa-trash"></i></button>
            </div>';
            })
            ->editColumn('is_active', function ($model) {
                $isChecked = $model->is_active ? 'checked' : '';
                return '<div class="custom-switch text-center icon-state switch-outline">
                        <label class="switch mb-0">
                          <input type="checkbox" class="status_switch" data-url="' . route('attribute.status', ['id' => $model->id]) . '" ' . $isChecked . '><span class="switch-state bg-success"></span>
                        </label>
                    </div>';
            })
            ->editColumn('values_count', function ($model) {
                return '<div class="member-count text-center"><a href="' . route('attributeValue.index', ['id' => $model->id]) . '" class="btn btn-primary btn-xs" type="button" data-original-title="btn btn-danger btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Values"><i class="fas fa-shapes"> ' . $model->values_count . '</i></a></div>';
            })
            ->rawColumns(['actions', 'is_active','values_count'])
            ->addIndexColumn()
            ->make(true);
    }

    function form($id = '')
    {
        $data = array();
        $pagetitle = 'Add ' . $this->title;
        if (!empty($id)) {
            $data = MasterAttribute::select('*')->find($id);
            if (empty($data)) {
                return redirect()->route('attribute.index')->with('error', $this->title . ' not found.');
            }
            $pagetitle = 'Edit ' . $this->title;
        }
        return view('attribute.form', ['data' => $data, 'title' => $pagetitle]);
    }

    function submit_form(MasterAttributeRequest $request)
    {
        if ($request->isMethod('POST')) {
            $id = $request->ID;

            $post_data = [
                'name' => $request->name,
            ];

            if ($id > 0) {
                $post_data['updated_by'] = Auth::id();
                $model = MasterAttribute::find($id)->update($post_data);
                if ($model) {
                    return self::response('ok', $this->title . ' details updated successfully.', [], 200);
                } else {
                    return self::response('error', $this->title . ' details not updated successfully.', [], 400);
                }
            } else {
                $post_data['created_by'] = Auth::id();
                $model = MasterAttribute::create($post_data);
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
        $data = MasterAttribute::select('id', 'name')->find($id);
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
        $data = MasterAttribute::find($id);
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
