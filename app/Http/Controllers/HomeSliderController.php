<?php

namespace App\Http\Controllers;

use App\Http\Requests\HomeSliderRequest;
use App\Models\HomeSlider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class HomeSliderController extends Controller
{
    public $title = "Home Slider";
    function index()
    {
        $pagetitle = 'Manage ' . $this->title;
        return view('home_slider.index', ['title' => $pagetitle]);
    }

    function getDatatable()
    {
        $model = HomeSlider::select('id','image_url','display_order', 'is_active')->get();

        // return $model;

        return DataTables::of($model)
            ->addColumn('actions', function ($model) {
                return '<div class="action-menu text-center">
                <a href="' . route('home_slider.form', ['id' => $model->id]) . '" class="btn btn-success btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Edit"><i class="fas fa-edit"></i></a>
                <button type="button" data-url="' . route('home_slider.delete', ['id' => $model->id]) . '" class="btn btn-danger btn_delete btn-xs ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"  data-bs-original-title="Delete"><i class="fas fa-trash"></i></button>
            </div>';
            })
            ->editColumn('image_url', function ($model) {
                $file_path = getUploadLink(getConst('STORAGE_DIR').getConst('HOME_SLIDER_DIR'));
                return '<img class="page-img img-thumbnail" src="'.$file_path.$model->image_url.'" alt="#">';
            })
            ->editColumn('is_active', function ($model) {
                $isChecked = $model->is_active ? 'checked' : '';
                return '<div class="custom-switch text-center icon-state switch-outline">
                        <label class="switch mb-0">
                          <input type="checkbox" class="status_switch" data-url="' . route('home_slider.status', ['id' => $model->id]) . '" ' . $isChecked . '><span class="switch-state bg-success"></span>
                        </label>
                    </div>';
            })
            ->rawColumns(['actions', 'is_active','image_url'])
            ->make(true);
    }

    function form($id = '')
    {
        $data = array();
        $pagetitle = 'Add ' . $this->title;
        if (!empty($id)) {
            $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('HOME_SLIDER_DIR'));
            $data = HomeSlider::select('*', DB::raw("CONCAT('" . $file_path . "', image_url) as image_url"),DB::raw('DATE_FORMAT(scheduled_date,"%d-%m-%Y %h:%i %p") as scheduled_date'), 'image_url as old_image_url')->find($id);
            if (empty($data)) {
                return redirect()->route('category.index')->with('error', $this->title . ' not found.');
            }
            $pagetitle = 'Edit ' . $this->title;
        }
        return view('home_slider.form', [
            'data' => $data,
            'title' => $pagetitle
        ]);
    }

    function submit_form(HomeSliderRequest $request)
    {
        if ($request->isMethod('POST')) {
            $id = $request->ID;
            $post_data = [
                'alt_tag' => $request->alt_tag,
                'banner_text1' => $request->banner_text1,
                'banner_text2' => $request->banner_text2,
                'redirect_link' => $request->redirect_link,
                'display_order' => $request->display_order,
                'is_scheduled' => $request->is_scheduled??0,
                'scheduled_date' => date('Y-m-d H:i:s'),
            ];

            if(isset($request->is_scheduled) && $request->is_scheduled == 1){
                $post_data['scheduled_date'] = date('Y-m-d H:i:s', strtotime($request->scheduled_date));
            }

            if ($request->hasFile('image_url')) {
                $post_data['image_url'] = uploadFile($request->image_url, getConst('HOME_SLIDER_DIR'), $request->old_image_url);
            }

            if ($id > 0) {
                $post_data['updated_by'] = Auth::id();
                $model = HomeSlider::find($id)->update($post_data);
                if ($model) {
                    return self::response('ok', $this->title . ' details updated successfully.', [], 200);
                } else {
                    return self::response('error', $this->title . ' details not updated successfully.', [], 400);
                }
            } else {
                $post_data['created_by'] = Auth::id();
                $model = HomeSlider::create($post_data);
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
        $data = HomeSlider::select('id', 'image_url')->find($id);
        if (empty($data)) {
            return self::response('error', $this->title . ' not found.', [], 404);
        }
        deleteFile($data->image_url, getConst('HOME_SLIDER_DIR'));
        $affectedRows = $data->delete();
        if ($affectedRows > 0) {
            return self::response('ok', $this->title . ' deleted successfully.', [], 200);
        } else {
            return self::response('error', $this->title . ' not deleted.', [], 404);
        }
    }

    function activated($id)
    {
        $data = HomeSlider::find($id);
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
