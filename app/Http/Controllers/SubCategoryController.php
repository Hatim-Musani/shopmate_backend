<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubCategoryRequest;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class SubCategoryController extends Controller
{
    public $title = "Sub category";
    function index($id)
    {
        $category = Category::select('id','parent_id','code', 'name')->with('ancestors')->find($id);
        if(empty($category)){
            return redirect()->route('category.index')->with('error', $this->title . ' not found.');
        }
        $category = getCategoryHierarchy($category);
        $pagetitle = 'Manage ' . $this->title;
        return view('sub_category.index', ['title' => $pagetitle, 'id' => $id,'category'=>$category]);
    }

    function getDatatable($id)
    {
        $model = Category::select('id','parent_id', 'display_order','code', 'name', 'is_active')
        ->withCount('sub_category')
        ->where('parent_id',$id)
        ->get();

        return DataTables::of($model)
            ->addColumn('actions', function ($model) {
                return '<div class="action-menu text-center">
                <a href="' . route('subCategory.form', ['id' => $model->parent_id,'sub_id' => $model->id]) . '" class="btn btn-success btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Edit"><i class="fas fa-edit"></i></a>
                <button type="button" data-url="' . route('subCategory.delete', ['id' => $model->parent_id,'sub_id' => $model->id]) . '" class="btn btn-danger btn_delete btn-xs ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"  data-bs-original-title="Delete"><i class="fas fa-trash"></i></button>
            </div>';
            })
            ->editColumn('is_active', function ($model) {
                $isChecked = $model->is_active ? 'checked' : '';
                return '<div class="custom-switch text-center icon-state switch-outline">
                        <label class="switch mb-0">
                          <input type="checkbox" class="status_switch" data-url="' . route('subCategory.status', ['id' => $model->parent_id,'sub_id' => $model->id]) . '" ' . $isChecked . '><span class="switch-state bg-success"></span>
                        </label>
                    </div>';
            })
            ->editColumn('sub_category_count', function ($model) {
                return '<div class="member-count text-center"><a href="' . route('subCategory.index', ['id' => $model->id]) . '" class="btn btn-primary btn-xs" type="button" data-original-title="btn btn-danger btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Sub Category"><i class="fas fa-shapes"> ' . $model->sub_category_count . '</i></a></div>';
            })
            ->rawColumns(['actions', 'is_active', 'sub_category_count'])
            ->make(true);
    }

    function form($id,$sub_id = '')
    {
        $data = array();
        $pagetitle = 'Add ' . $this->title;
        $category = Category::select('id','parent_id','code', 'name')->with('ancestors')->find($id);
        if(empty($category)){
            return redirect()->route('category.index')->with('error', $this->title . ' not found.');
        }
        $category = getCategoryHierarchy($category);

        if (!empty($sub_id)) {
            $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('CATEGORY_DIR'));
            $data = Category::select('*', DB::raw("CONCAT('" . $file_path . "', image_url) as image_url"), 'image_url as old_image_url')->find($sub_id);
            if (empty($data)) {
                return redirect()->route('subCategory.index')->with('error', $this->title . ' not found.');
            }
            $pagetitle = 'Edit ' . $this->title;
        }
        return view('sub_category.form', ['id'=>$id,'data' => $data, 'title' => $pagetitle, 'category' => $category]);
    }

    function submit_form(SubCategoryRequest $request,$id)
    {
        if ($request->isMethod('POST')) {
            $sub_id = $request->ID;

            $post_data = [
                'parent_id' => $id,
                'code' => $request->code,
                'name' => $request->name,
                'description' => $request->description,
                'display_order' => $request->display_order,
            ];

            if ($request->hasFile('image_url')) {
                $post_data['image_url'] = uploadFile($request->image_url, getConst('CATEGORY_DIR'), $request->old_image_url);
            }

            if ($sub_id > 0) {
                $post_data['updated_by'] = Auth::id();
                $category = Category::find($sub_id)->update($post_data);
                if ($category) {
                    return self::response('ok', $this->title . ' details updated successfully.', [], 200);
                } else {
                    return self::response('error', $this->title . ' details not updated successfully.', [], 400);
                }
            } else {
                $post_data['created_by'] = Auth::id();
                $category = Category::create($post_data);
                if ($category) {
                    return self::response('ok', $this->title . ' added successfully.', [], 200);
                } else {
                    return self::response('error', $this->title . ' not added successfully.', [], 400);
                }
            }
        } else {
            return self::response('error', 'Invalid method', [], 400);
        }
    }

    function delete($id,$sub_id = '')
    {
        $category = Category::select('id','parent_id','code', 'name')->with('ancestors')->find($id);
        if(empty($category)){
            return self::response('error', $this->title . ' not found.', [], 404);
        }
        $data = Category::select('id')->find($sub_id);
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

    function activated($id,$sub_id = '')
    {
        $category = Category::select('id','parent_id','code', 'name')->with('ancestors')->find($id);
        if(empty($category)){
            return self::response('error', $this->title . ' not found.', [], 404);
        }
        $data = Category::find($sub_id);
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
