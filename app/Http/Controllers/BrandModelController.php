<?php

namespace App\Http\Controllers;

use App\Http\Requests\BrandModelRequest;
use App\Models\Brand;
use App\Models\BrandModel;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class BrandModelController extends Controller
{
    public $title = "Model";
    function index($id)
    {
        $brand = Brand::select('id', 'name')->find($id);
        if (empty($brand)) {
            return redirect()->route('brand.index')->with('error', 'Brand not found.');
        }
        $pagetitle = 'Manage ' . $this->title;
        return view('model.index', ['title' => $pagetitle,'id'=>$id]);
    }

    function getDatatable($id)
    {
        $model = BrandModel::select('id','brand_id','name','display_order','is_active')
        ->where('brand_id',$id)
        ->get();

        return DataTables::of($model)
            ->addColumn('actions', function ($model) {
                return '<div class="action-menu text-center">
                <a href="' . route('model.form', ['id' => $model->brand_id,'sub_id' => $model->id]) . '" class="btn btn-success btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Edit"><i class="fas fa-edit"></i></a>
                <button type="button" data-url="' . route('model.delete', ['id' => $model->brand_id,'sub_id' => $model->id]) . '" class="btn btn-danger btn_delete btn-xs ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"  data-bs-original-title="Delete"><i class="fas fa-trash"></i></button>
            </div>';
            })
            ->editColumn('is_active', function ($model) {
                $isChecked = $model->is_active ? 'checked' : '';
                return '<div class="custom-switch text-center icon-state switch-outline">
                        <label class="switch mb-0">
                          <input type="checkbox" class="status_switch" data-url="' . route('model.status', ['id' => $model->brand_id,'sub_id' => $model->id]) . '" ' . $isChecked . '><span class="switch-state bg-success"></span>
                        </label>
                    </div>';
            })
            ->rawColumns(['actions', 'is_active'])
            ->addIndexColumn()
            ->make(true);
    }

    function form($id,$sub_id = '')
    {
        $data = array();
        $pagetitle = 'Add ' . $this->title;
        $brand = Brand::select('id', 'name')->find($id);
        if (empty($brand)) {
            return redirect()->route('brand.index')->with('error', 'Brand not found.');
        }
        if (!empty($sub_id)) {
            $data = BrandModel::find($sub_id);
            if (empty($data)) {
                return redirect()->route('model.index',$id)->with('error', $this->title . ' not found.');
            }
            $pagetitle = 'Edit ' . $this->title;
        }
        return view('model.form', ['data' => $data, 'title' => $pagetitle,'id'=>$id,'brand'=>$brand]);
    }

    function submit_form(BrandModelRequest $request,$id)
    {
        if ($request->isMethod('POST')) {
            $brand = Brand::select('id', 'name')->find($id);
            if (empty($brand)) {
                return self::response('error', 'Brand not found.', [], 404);
            }
            $sub_id = $request->ID;

            $post_data = [
                'brand_id' => $id,
                'name' => $request->name,
                'display_order' => $request->display_order,
            ];

            if ($sub_id > 0) {
                $post_data['updated_by'] = Auth::id();
                $model = BrandModel::find($sub_id)->update($post_data);
                if ($model) {
                    return self::response('ok', $this->title . ' details updated successfully.', [], 200);
                } else {
                    return self::response('error', $this->title . ' details not updated successfully.', [], 400);
                }
            } else {
                $post_data['created_by'] = Auth::id();
                $model = BrandModel::create($post_data);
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
        $brand = Brand::select('id', 'name')->find($id);
        if (empty($brand)) {
            return self::response('error', 'Brand not found.', [], 404);
        }

        $data = BrandModel::select('id', 'name')->find($sub_id);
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
        $brand = Brand::select('id', 'name')->find($id);
        if (empty($brand)) {
            return self::response('error', 'Brand not found.', [], 404);
        }
        $data = BrandModel::find($sub_id);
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
