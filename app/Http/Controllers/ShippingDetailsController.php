<?php

namespace App\Http\Controllers;

use App\Models\CommonSetting;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ShippingDetailsController extends Controller
{
    public $title = "Shipping details";
    function index()
    {
        $pagetitle = 'Manage ' . $this->title;
        $state = State::orderBy('name','asc')->get(['id','name','code']);
        $data = CommonSetting::find(1,['id','pickup_address','is_shipping_auto_approve','gst_per','delivery_charges']);
        return view('shipping_details.index', ['title' => $pagetitle,'data'=>$data,'state'=>$state]);
    }

    function submit_form(Request $request)
    {
        if ($request->isMethod('POST')) {
            $validator = Validator::make($request->all(), [
                'vendor_name' => 'required',
                'address_1' => 'required',
                'city' => 'required',
                'state' => 'required',
                'postcode' => 'required',
                'phone' => 'required',
                'delivery_charges' => 'required',
                'gst_per' => 'required',
                'is_shipping_auto_approve' => 'required',
            ],
            [],[
                'phone' => 'contact number',
                'gst_per' => 'GST percentage',
                'is_shipping_auto_approve' => 'shipping approval'
            ]);

            if ($validator->fails()) {
                return self::response('error', 'Validation failed!',$validator->errors(),400);
            }

            $id = $request->ID;
            $post_data = [
                'pickup_address' => [
                    'vendor_name' => $request->vendor_name,
                    'address_1' => $request->address_1,
                    'address_2' => $request->address_2??'',
                    'city' => $request->city,
                    'state' => $request->state,
                    'postcode' => $request->postcode,
                    'country' => $request->country??'India',
                    'phone' => $request->phone
                ],
                'is_shipping_auto_approve' => $request->is_shipping_auto_approve,
                'gst_per' => $request->gst_per,
                'delivery_charges' => $request->delivery_charges,
            ];

            if ($id > 0) {
                $model = CommonSetting::find($id)->update($post_data);
                if ($model) {
                    return self::response('ok', $this->title . ' updated successfully.', [], 200,route('shipping_details.index'));
                } else {
                    return self::response('error', $this->title . ' not updated successfully.', [], 400);
                }
            } else {
                $model = CommonSetting::create($post_data);
                if ($model) {
                    return self::response('ok', $this->title . ' added successfully.', [], 200,route('shipping_details.index'));
                } else {
                    return self::response('error', $this->title . ' not added successfully.', [], 400);
                }
            }
        } else {
            return self::response('error', 'Invalid method', [], 400);
        }
    }
}
