<?php

namespace App\Http\Controllers;

use App\Http\Requests\TestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class TestimonialController extends Controller
{
    public $title = "Testimonial";
    function index()
    {
        $pagetitle = 'Manage ' . $this->title;
        return view('testimonial.index', ['title' => $pagetitle]);
    }

    function getDatatable()
    {
        $model = Testimonial::select('id','image_url','customer_name','rating',DB::raw('DATE_FORMAT(review_date,"%d-%m-%Y") as review_date'),'display_order','is_active')
        ->get();
        // return $model;

        return DataTables::of($model)
            ->addColumn('actions', function ($model) {
                return '<div class="action-menu text-center">
                <a href="' . route('testimonial.form', ['id' => $model->id]) . '" class="btn btn-success btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Edit"><i class="fas fa-edit"></i></a>
                <button type="button" data-url="' . route('testimonial.delete', ['id' => $model->id]) . '" class="btn btn-danger btn_delete btn-xs ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"  data-bs-original-title="Delete"><i class="fas fa-trash"></i></button>
            </div>';
            })
            ->editColumn('image_url', function ($model) {
                $image_url= getNoUserURL();
                if(!empty($model->image_url)){
                    $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('TESTIMONIAL_DIR'));
                    $image_url = $file_path.$model->image_url;
                }
                return '<div class="table-image"><img class="img-thumbnail mt-2" width="100" height="100" src="'.$image_url.'">
                    </div>';
            })
            ->editColumn('is_active', function ($model) {
                $isChecked = $model->is_active ? 'checked' : '';
                return '<div class="custom-switch text-center icon-state switch-outline">
                        <label class="switch mb-0">
                          <input type="checkbox" class="status_switch" data-url="' . route('testimonial.status', ['id' => $model->id]) . '" ' . $isChecked . '><span class="switch-state bg-success"></span>
                        </label>
                    </div>';
            })
            ->rawColumns(['actions', 'is_active', 'image_url'])
            ->addIndexColumn()
            ->make(true);
    }

    function form($id = '')
    {
        $data = array();
        $ratingOption = [];
        for ($i = 5; $i >= 1; $i -= 0.5) {
            $ratingOption[] = ['id'=>$i,'value'=>$i.' STAR'];
        }
        $pagetitle = 'Add ' . $this->title;
        if (!empty($id)) {
            $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('TESTIMONIAL_DIR'));
            $data = Testimonial::select('*',DB::raw('DATE_FORMAT(review_date,"%d-%m-%Y") as review_date'), DB::raw("CONCAT('" . $file_path . "', image_url) as image_url"), 'image_url as old_image_url')->find($id);
            if (empty($data)) {
                return redirect()->route('testimonial.index')->with('error', $this->title . ' not found.');
            }
            $pagetitle = 'Edit ' . $this->title;
        }
        return view('testimonial.form', ['data' => $data, 'title' => $pagetitle,'ratingOption'=>$ratingOption]);
    }

    function submit_form(TestimonialRequest $request)
    {
        if ($request->isMethod('POST')) {
            $id = $request->ID;
            $post_data = [
                'customer_name' => $request->customer_name,
                'rating' => $request->rating,
                'review_date' => date('Y-m-d',strtotime($request->review_date)),
                // 'display_order' => $request->display_order,
                'alt_tag' => $request->alt_tag,
                'description' => $request->description,
            ];

            if ($request->hasFile('image_url')) {
                $post_data['image_url'] = uploadFile($request->image_url, getConst('TESTIMONIAL_DIR'), $request->old_image_url);
            }

            if ($id > 0) {
                $post_data['updated_by'] = Auth::id();
                $model = Testimonial::find($id)->update($post_data);
                if ($model) {
                    return self::response('ok', $this->title . ' details updated successfully.', [], 200);
                } else {
                    return self::response('error', $this->title . ' details not updated successfully.', [], 400);
                }
            } else {
                $post_data['created_by'] = Auth::id();
                $model = Testimonial::create($post_data);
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
        $data = Testimonial::select('id', 'image_url')->find($id);
        if (empty($data)) {
            return self::response('error', $this->title . ' not found.', [], 404);
        }
        deleteFile($data->image_url, getConst('TESTIMONIAL_DIR'));
        $affectedRows = $data->delete();
        if ($affectedRows > 0) {
            return self::response('ok', $this->title . ' deleted successfully.', [], 200);
        } else {
            return self::response('error', $this->title . ' not deleted.', [], 404);
        }
    }

    function activated($id)
    {
        $data = Testimonial::find($id);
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
