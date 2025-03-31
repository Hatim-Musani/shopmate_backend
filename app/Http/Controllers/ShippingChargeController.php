<?php

namespace App\Http\Controllers;

use App\Models\Pincode;
use App\Models\ShippingCharge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ShippingChargeController extends Controller
{
    public $title = "Shipping Charge";
    function index()
    {
        $pagetitle = 'Manage ' . $this->title;
        return view('shipping_charge.index', ['title' => $pagetitle]);
    }

    function getDatatable()
    {
        $model = ShippingCharge::select('id','pincode','charges','state_id')->with('state')
        ->get();

        return DataTables::of($model)
            ->addColumn('actions', function ($model) {
                return '<div class="action-menu text-center">
                <a href="' . route('shipping_charge.form', ['id' => $model->id]) . '" class="btn btn-success btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Edit"><i class="fas fa-edit"></i></a>
                <button type="button" data-url="' . route('shipping_charge.delete', ['id' => $model->id]) . '" class="btn btn-danger btn_delete btn-xs ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"  data-bs-original-title="Delete"><i class="fas fa-trash"></i></button>
            </div>';
            })
            ->addColumn('state_name', function ($model) {
                return $model->state->name;
            })
            ->rawColumns(['actions'])
            ->addIndexColumn()
            ->make(true);
    }

    function form($id = '')
    {
        $data = array();
        $pagetitle = 'Add ' . $this->title;
        if (!empty($id)) {
            $data = ShippingCharge::with('state')->find($id);
            if (empty($data)) {
                return redirect()->route('shipping_charge.index')->with('error', $this->title . ' not found.');
            }
            $pagetitle = 'Edit ' . $this->title;
        }
        return view('shipping_charge.form', ['data' => $data, 'title' => $pagetitle]);
    }

    function submit_form(Request $request)
    {
        if ($request->isMethod('POST')) {
            $rules = [
                'pincode' => 'required|min:6|unique:shipping_charges,pincode',
                'charges' => 'required|min:1'
            ];

            if(!empty($request->ID)){
                $rules['pincode'] = $rules['pincode'].','.$request->ID;
            }
            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return self::response('error', 'Validation failed!',$validator->errors()->first(),400);
            }

            $pincode = Pincode::where('pincode',$request->pincode)->with('state')->first();
            if(empty($pincode)){
                return self::response('error', 'Pincode not found.',[],404);
            }
            $id = $request->ID;
            $post_data = [
                'pincode' => $request->pincode,
                'charges' => $request->charges,
                'state_id' => $pincode->state->id,
            ];

            if ($id > 0) {
                $post_data['updated_by'] = Auth::id();
                $model = ShippingCharge::find($id)->update($post_data);
                if ($model) {
                    return self::response('ok', $this->title . ' details updated successfully.', [], 200);
                } else {
                    return self::response('error', $this->title . ' details not updated successfully.', [], 400);
                }
            } else {
                $post_data['created_by'] = Auth::id();
                $model = ShippingCharge::create($post_data);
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
        $data = ShippingCharge::select('id')->find($id);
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

    function pincode_list(Request $request){
        $validator = Validator::make($request->all(), [
            'search' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return self::response('error', 'Validation failed!',$validator->errors()->first(),400);
        }

        $pincode = Pincode::where('pincode',$request->search)->with('state')->first();

        if(!empty($pincode)){
            $returnArray = [
                'id' => $request->search,
                'text' => $request->search.' - '.$pincode->state->name,
            ];
            return self::response('ok', 'Data found.',[],200,'',[$returnArray]);
        }else{
            return self::response('error', 'No data found.',[],404);
        }
    }
}
