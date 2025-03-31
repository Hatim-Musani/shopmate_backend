<?php

namespace App\Http\Controllers;

use App\Http\Requests\DiscountCouponRequest;
use App\Models\DiscountCoupon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class DiscountCouponController extends Controller
{
    public $title = "Discount Coupons";
    function index()
    {
        $pagetitle = 'Manage ' . $this->title;
        return view('discount_coupon.index', ['title' => $pagetitle]);
    }

    function getDatatable()
    {
        $model = DiscountCoupon::select('id','title','display_order','code','coupon_type','discount','is_active','is_public','is_limited_time',DB::raw('IFNULL(DATE_FORMAT(start_date,"%d-%m-%Y"),"") as start_date'),DB::raw('IFNULL(DATE_FORMAT(end_date,"%d-%m-%Y"),"") as end_date'))
        ->get();

        return DataTables::of($model)
            ->addColumn('actions', function ($model) {
                return '<div class="action-menu text-center">
                <a href="' . route('discount_coupon.form', ['id' => $model->id]) . '" class="btn btn-success btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Edit"><i class="fas fa-edit"></i></a>
            </div>';
            })
            ->addColumn('time_duration', function ($model) {
                if($model->is_limited_time == 1){
                    return $model->start_date.' TO '.$model->end_date;
                }
                return 'NA';
            })
            ->editColumn('is_active', function ($model) {
                $isChecked = $model->is_active ? 'checked' : '';
                return '<div class="custom-switch text-center icon-state switch-outline">
                        <label class="switch mb-0">
                          <input type="checkbox" class="status_switch" data-url="' . route('discount_coupon.status', ['id' => $model->id]) . '" ' . $isChecked . '><span class="switch-state bg-success"></span>
                        </label>
                    </div>';
            })
            ->editColumn('is_public', function ($model) {
                $isChecked = $model->is_public ? 'checked' : '';
                return '<div class="custom-switch text-center icon-state switch-outline">
                        <label class="switch mb-0">
                          <input type="checkbox" class="status_switch" data-visibility=1 data-url="' . route('discount_coupon.visibility', ['id' => $model->id]) . '" ' . $isChecked . '><span class="switch-state bg-success"></span>
                        </label>
                    </div>';
            })
            ->editColumn('discount', function ($model) {
                if($model->coupon_type == 'price'){
                    $class = 'badge-primary';
                    $text = '<i class="fa-solid fa-indian-rupee-sign"></i> '.$model->discount;
                }else{
                    $class = 'badge-info';
                    $text = $model->discount.' <i class="fa-solid fa-percent"></i> ';
                }
                return '<div class="offer-discount text-center"><span class="badge offer-discount '.$class.' rounded-pill text-center">'.$text.'</span></div>';
            })
            ->rawColumns(['actions', 'is_active','is_public','discount'])
            ->addIndexColumn()
            ->make(true);
    }

    function form($id = '')
    {
        $data = array();
        $pagetitle = 'Add ' . $this->title;
        if (!empty($id)) {
            $data = DiscountCoupon::select('*',DB::raw('IFNULL(DATE_FORMAT(start_date,"%d-%m-%Y"),"") as start_date'),DB::raw('IFNULL(DATE_FORMAT(end_date,"%d-%m-%Y"),"") as end_date'))->find($id);
            if (empty($data)) {
                return redirect()->route('discount_coupon.index')->with('error', $this->title . ' not found.');
            }
            $pagetitle = 'Edit ' . $this->title;
        }
        return view('discount_coupon.form', ['data' => $data, 'title' => $pagetitle]);
    }

    function submit_form(DiscountCouponRequest $request)
    {
        if ($request->isMethod('POST')) {
            $id = $request->ID;

            $post_data = [
                'title' => $request->title,
                'description' => $request->description,
                'code' => $request->code,
                'is_limited_time' => $request->is_limited_time??0,
                'min_amount' => $request->min_amount,
                'coupon_type' => $request->coupon_type,
                'discount' => $request->discount,
                'start_date' => null,
                'end_date' => null,
                'total_coupons' => $request->total_coupons ==0 ?null:$request->total_coupons,
            ];

            if($post_data['is_limited_time'] == 1){
                $post_data['start_date'] = date('Y-m-d', strtotime($request->start_date));
                $post_data['end_date'] = date('Y-m-d', strtotime($request->end_date));
            }

            if ($id > 0) {
                $post_data['updated_by'] = Auth::id();
                $model = DiscountCoupon::find($id)->update($post_data);
                if ($model) {
                    return self::response('ok', $this->title . ' details updated successfully.', [], 200);
                } else {
                    return self::response('error', $this->title . ' details not updated successfully.', [], 400);
                }
            } else {
                $post_data['created_by'] = Auth::id();
                $model = DiscountCoupon::create($post_data);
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
        $data = DiscountCoupon::select('id', 'name')->find($id);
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
        $data = DiscountCoupon::find($id);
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

    function visibility($id)
    {
        $data = DiscountCoupon::find($id);
        if (empty($data)) {
            return self::response('error', $this->title . ' not found.', [], 404);
        }

        $affectedRows = $data->update([
            'is_public' => !$data->is_public
        ]);

        $status = $data->is_public ? 'publicly shows' : 'publicly hide';
        if ($affectedRows > 0) {
            return self::response('ok', $this->title . ' ' . $status . ' successfully.', [], 200);
        } else {
            return self::response('error', $this->title . ' not ' . $status . '.', [], 404);
        }
    }
}
