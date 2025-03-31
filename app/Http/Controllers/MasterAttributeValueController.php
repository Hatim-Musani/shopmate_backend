<?php

namespace App\Http\Controllers;

use App\Http\Requests\MasterAttributeValueRequest;
use App\Models\MasterAttribute;
use App\Models\MasterAttributeValue;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class MasterAttributeValueController extends Controller
{
    public $title = "Attribute value";
    function index($id = '')
    {
        $pagetitle = 'Manage ' . $this->title;
        return view('attribute_value.index', ['title' => $pagetitle,'id'=>$id]);
    }

    function getDatatable($id)
    {
        $model = MasterAttributeValue::select('id','attribute_id', 'title', 'is_active')->with('attribute:id,name')->where('attribute_id',$id)->get();
        // return $model;
        return DataTables::of($model)
            ->addColumn('actions', function ($model) {
                return '<div class="action-menu text-center">
                <a href="' . route('attributeValue.form', ['id' => $model->attribute->id,'sub_id' => $model->id]) . '" class="btn btn-success btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Edit"><i class="fas fa-edit"></i></a>
                <button type="button" data-url="' . route('attributeValue.delete', ['id' => $model->attribute->id,'sub_id' => $model->id]) . '" class="btn btn-danger btn_delete btn-xs ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"  data-bs-original-title="Delete"><i class="fas fa-trash"></i></button>
            </div>';
            })
            ->editColumn('is_active', function ($model) {
                $isChecked = $model->is_active ? 'checked' : '';
                return '<div class="custom-switch text-center icon-state switch-outline">
                        <label class="switch mb-0">
                          <input type="checkbox" class="status_switch" data-url="' . route('attributeValue.status', ['id' => $model->attribute->id,'sub_id' => $model->id]) . '" ' . $isChecked . '><span class="switch-state bg-success"></span>
                        </label>
                    </div>';
            })
            ->addColumn('attribute_name', function ($model) {
                return $model->attribute->name;
            })
            ->rawColumns(['actions', 'is_active'])
            ->addIndexColumn()
            ->make(true);
    }

    function form($id,$sub_id='')
    {
        $data = array();
        $pagetitle = 'Add ' . $this->title;
        $attribute = MasterAttribute::find($id);
        if (empty($attribute)) {
            return redirect()->route('attribute.index')->with('error', $this->title . ' not found.');
        }
        if (!empty($sub_id)) {
            $data = MasterAttributeValue::find($sub_id);
            if (empty($data)) {
                return redirect()->route('attribute.index')->with('error', $this->title . ' not found.');
            }
            $pagetitle = 'Edit ' . $this->title;
        }
        return view('attribute_value.form', ['data' => $data, 'title' => $pagetitle, 'attribute' => $attribute]);
    }

    function submit_form(MasterAttributeValueRequest $request,$id)
    {
        if ($request->isMethod('POST')) {
            $sub_id = $request->ID;

            $post_data = [
                'attribute_id' => $id,
                'title' => $request->title,
                'additional' => $request->additional ?? '',
            ];

            if ($sub_id > 0) {
                $post_data['updated_by'] = Auth::id();
                $model = MasterAttributeValue::find($sub_id)->update($post_data);
                if ($model) {
                    return self::response('ok', $this->title . ' details updated successfully.', [], 200);
                } else {
                    return self::response('error', $this->title . ' details not updated successfully.', [], 400);
                }
            } else {
                $post_data['created_by'] = Auth::id();
                $model = MasterAttributeValue::create($post_data);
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

    function delete($id,$sub_id='')
    {
        $data = MasterAttributeValue::select('id')->find($sub_id);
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

    function activated($id,$sub_id='')
    {
        $data = MasterAttributeValue::find($sub_id);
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
