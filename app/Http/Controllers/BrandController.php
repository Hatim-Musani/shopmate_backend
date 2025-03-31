<?php

namespace App\Http\Controllers;

use App\Http\Requests\BrandRequest;
use App\Models\Brand;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class BrandController extends Controller
{
    public $title = "Brand";
    function index()
    {
        $pagetitle = 'Manage ' . $this->title;
        return view('brand.index', ['title' => $pagetitle]);
    }

    function getDatatable()
    {
        $model = Brand::select('id','name','display_order','is_active')
        ->withCount('models')
        ->get();

        return DataTables::of($model)
            ->addColumn('actions', function ($model) {
                return '<div class="action-menu text-center">
                <a href="' . route('brand.form', ['id' => $model->id]) . '" class="btn btn-success btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Edit"><i class="fas fa-edit"></i></a>
                <button type="button" data-url="' . route('brand.delete', ['id' => $model->id]) . '" class="btn btn-danger btn_delete btn-xs ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"  data-bs-original-title="Delete"><i class="fas fa-trash"></i></button>
            </div>';
            })
            ->editColumn('is_active', function ($model) {
                $isChecked = $model->is_active ? 'checked' : '';
                return '<div class="custom-switch text-center icon-state switch-outline">
                        <label class="switch mb-0">
                          <input type="checkbox" class="status_switch" data-url="' . route('brand.status', ['id' => $model->id]) . '" ' . $isChecked . '><span class="switch-state bg-success"></span>
                        </label>
                    </div>';
            })
            ->editColumn('models_count', function ($model) {
                return '<div class="member-count text-center"><a href="' . route('model.index', ['id' => $model->id]) . '" class="btn btn-primary btn-xs" type="button" data-original-title="btn btn-danger btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Models"><i class="fas fa-shapes"> ' . $model->models_count . '</i></a></div>';
            })
            ->rawColumns(['actions', 'is_active', 'models_count'])
            ->addIndexColumn()
            ->make(true);
    }

    function form($id = '')
    {
        $data = array();
        $pagetitle = 'Add ' . $this->title;
        if (!empty($id)) {
            $data = Brand::find($id);
            if (empty($data)) {
                return redirect()->route('brand.index')->with('error', $this->title . ' not found.');
            }
            $pagetitle = 'Edit ' . $this->title;
        }
        return view('brand.form', ['data' => $data, 'title' => $pagetitle]);
    }

    function submit_form(BrandRequest $request)
    {
        if ($request->isMethod('POST')) {
            $id = $request->ID;

            $post_data = [
                'name' => $request->name,
                'display_order' => $request->display_order,
            ];

            if ($id > 0) {
                $post_data['updated_by'] = Auth::id();
                $model = Brand::find($id)->update($post_data);
                if ($model) {
                    return self::response('ok', $this->title . ' details updated successfully.', [], 200);
                } else {
                    return self::response('error', $this->title . ' details not updated successfully.', [], 400);
                }
            } else {
                $post_data['created_by'] = Auth::id();
                $model = Brand::create($post_data);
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
        $data = Brand::select('id', 'name')->find($id);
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
        $data = Brand::find($id);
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
