<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\MasterAttribute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    public $title = "Category";
    function index()
    {
        $pagetitle = 'Manage ' . $this->title;
        return view('category.index', ['title' => $pagetitle]);
    }

    function getDatatable()
    {
        $model = Category::select('id', 'display_order','code', 'name', 'is_active')
        ->withCount('sub_category')
        ->where('parent_id',0)
        ->get();

        return DataTables::of($model)
            ->addColumn('actions', function ($model) {
                return '<div class="action-menu text-center">
                <a href="' . route('category.form', ['id' => $model->id]) . '" class="btn btn-success btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Edit"><i class="fas fa-edit"></i></a>
                <button type="button" data-url="' . route('category.delete', ['id' => $model->id]) . '" class="btn btn-danger btn_delete btn-xs ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"  data-bs-original-title="Delete"><i class="fas fa-trash"></i></button>
            </div>';
            })
            ->editColumn('is_active', function ($model) {
                $isChecked = $model->is_active ? 'checked' : '';
                return '<div class="custom-switch text-center icon-state switch-outline">
                        <label class="switch mb-0">
                          <input type="checkbox" class="status_switch" data-url="' . route('category.status', ['id' => $model->id]) . '" ' . $isChecked . '><span class="switch-state bg-success"></span>
                        </label>
                    </div>';
            })
            ->editColumn('sub_category_count', function ($model) {
                return '<div class="member-count text-center"><a href="' . route('subCategory.index', ['id' => $model->id]) . '" class="btn btn-primary btn-xs" type="button" data-original-title="btn btn-danger btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Sub Category"><i class="fas fa-shapes"> ' . $model->sub_category_count . '</i></a></div>';
            })
            ->rawColumns(['actions', 'is_active', 'sub_category_count'])
            ->make(true);
    }

    function form($id = '')
    {
        $data = array();
        $pagetitle = 'Add ' . $this->title;
        if (!empty($id)) {
            $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('CATEGORY_DIR'));
            $data = Category::select('*', DB::raw("CONCAT('" . $file_path . "', image_url) as image_url"), 'image_url as old_image_url',DB::raw("CONCAT('" . $file_path . "', icon_image_url) as icon_image_url"), 'icon_image_url as old_icon_image_url')->find($id);
            if (empty($data)) {
                return redirect()->route('category.index')->with('error', $this->title . ' not found.');
            }
            $pagetitle = 'Edit ' . $this->title;
        }
        // $attribute = MasterAttribute::with(['category'=>function($q) use($id){
        //     $q->where('category_id',$id)->select('id','attribute_id','category_id');
        // }])->get(['id','code','name']);
        return view('category.form', [
            'data' => $data,
            'title' => $pagetitle,
            // 'attribute'=>$attribute
        ]);
    }

    function submit_form(CategoryRequest $request)
    {
        if ($request->isMethod('POST')) {
            $id = $request->ID;
            $post_data = [
                'code' => $request->code,
                'name' => $request->name,
                'description' => $request->description,
                'display_order' => $request->display_order,
            ];

            if ($request->hasFile('image_url')) {
                $post_data['image_url'] = uploadFile($request->image_url, getConst('CATEGORY_DIR'), $request->old_image_url);
            }

            if ($request->hasFile('icon_image_url')) {
                $post_data['icon_image_url'] = uploadFile($request->icon_image_url, getConst('CATEGORY_DIR'), $request->old_icon_image_url);
            }

            if ($id > 0) {
                $post_data['updated_by'] = Auth::id();
                $category = Category::find($id)->update($post_data);
                if ($category) {
                    // CategoryAttribute::where('category_id',$id)->delete();
                    // $attribute_data = array();
                    // foreach ($request->attribute_id as $key) {
                    //     $attribute_data[] = [
                    //         'category_id' => $id,
                    //         'attribute_id' => $key,
                    //         'created_by' => Auth::id(),
                    //         'created_at' => date('Y-m-d h:i:s'),
                    //     ];
                    // }
                    // CategoryAttribute::insert($attribute_data);
                    return self::response('ok', $this->title . ' details updated successfully.', [], 200);
                } else {
                    return self::response('error', $this->title . ' details not updated successfully.', [], 400);
                }
            } else {
                $post_data['created_by'] = Auth::id();
                $model = Category::create($post_data);
                if ($model) {
                    // $attribute_data = array();
                    // foreach ($$request->attribute_id as $key) {
                    //     $attribute_data[] = [
                    //         'category_id' => $model->id,
                    //         'attribute_id' => $key,
                    //         'created_by' => Auth::id(),
                    //         'created_at' => date('Y-m-d h:i:s'),
                    //     ];
                    // }
                    // CategoryAttribute::insert($attribute_data);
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
        $data = Category::select('id', 'name', 'image_url','icon_image_url')->find($id);
        if (empty($data)) {
            return self::response('error', $this->title . ' not found.', [], 404);
        }
        deleteFile($data->image_url, getConst('CATEGORY_DIR'));
        deleteFile($data->icon_image_url, getConst('CATEGORY_DIR'));
        $affectedRows = $data->delete();
        if ($affectedRows > 0) {
            return self::response('ok', $this->title . ' deleted successfully.', [], 200);
        } else {
            return self::response('error', $this->title . ' not deleted.', [], 404);
        }
    }

    function activated($id)
    {
        $data = Category::find($id);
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
