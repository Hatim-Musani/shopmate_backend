<?php

namespace App\Http\Controllers;

use App\Models\OrderShipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class ShipmentController extends Controller
{
    public $title = 'Shipment';

    function index()
    {
        $pagetitle = 'Manage ' . $this->title;
        return view('shipment.index', ['title' => $pagetitle]);
    }

    function getDatatable()
    {
        $model = OrderShipment::select('id','order_header_id','airwaybill_no','courier','courier_alias','dispatch_label','routing_code','latest_status','auto_approve',DB::raw('DATE_FORMAT(created_at,"%d-%m-%Y %h:%i%p") as shipment_date'))
        ->with([
            'order_header:id,order_no',
        ])
        ->get();

        return DataTables::of($model)
            ->editColumn('latest_status', function ($model) {
                if(!empty($model->latest_status)){
                    return '<div class="text-center"><span class="badge badge-info">'.$model->latest_status.'</span></div>';
                }
                return '';
            })
            ->addColumn('order_no', function ($model) {
                return $model->order_header->order_no;
            })
            ->addColumn('actions', function ($model) {
                return '<div class="action-menu text-center">
                    <a href="' . route('shipment.form', ['id' => $model->id]) . '" class="btn btn-success btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Edit"><i class="fas fa-edit"></i></a>
                    <a href="' . route('shipment.details', ['id' => $model->id]) . '" class="btn btn-info btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="View"><i class="fas fa-eye"></i></a>
                </div>';
            })
            ->rawColumns(['actions','latest_status'])
            ->make(true);
    }

    function details($id){
        $pagetitle = 'Track Order';
        $tracking_history = [];
        $order_shipment = OrderShipment::select('*',DB::raw('DATE_FORMAT(created_at,"%d-%m-%Y %h:%i%p") as shipment_date'))->with(['order_header'=>function($q){
            $q->select('id','order_no',DB::raw('DATE_FORMAT(created_at,"%d-%m-%Y") as order_date'));
        }])->find($id);
        if(empty($order_shipment)){
            return redirect()->route('shipment.index')->with('error', 'Shipment not found.');
        }
        if(!empty($order_shipment->airwaybill_no)){
            $vendor_data = track_shipment($order_shipment->airwaybill_no);
            if($vendor_data['success']){
                $tracking_history = array_reverse($vendor_data['data']['tracking_history']);
                $order_shipment->latest_status = $vendor_data['data']['latest_status'];
                $order_shipment->exp_delivery = $vendor_data['data']['exp_delivery'];
                $order_shipment->save();
            }else{
                return redirect()->route('shipment.index')->with('error', $vendor_data['error']);
            }
        }
        return view('shipment.details', ['tracking_history' => $tracking_history, 'title' => $pagetitle,'order_shipment'=>$order_shipment]);
    }

    function form($id)
    {
        $data = array();
        $pagetitle = $this->title.' Information';
        $data = OrderShipment::select('*',DB::raw('DATE_FORMAT(created_at,"%d-%m-%Y %h:%i%p") as shipment_date'))->with(['order_header'=>function($q){
            $q->select('id','order_no',DB::raw('DATE_FORMAT(created_at,"%d-%m-%Y") as order_date'));
        }])->find($id);
        if (empty($data)) {
            return redirect()->route('shipment.index')->with('error', 'Shipment not found.');
        }
        return view('shipment.form', ['data' => $data, 'title' => $pagetitle]);
    }

    function submit_form(Request $request)
    {
        if ($request->isMethod('POST')) {
            $validator = Validator::make($request->all(), [
                'ID' => 'required',
                'airwaybill_no' => 'required',
                'courier' => 'required',
                'dispatch_label' => 'required',
            ],[],[
                'airwaybill_no' => 'airway bill number',
                'courier' => 'courier partner',
            ]);

            if ($validator->fails()) {
                return self::response('error', 'Validation failed!',$validator->errors(),400);
            }
            $id = $request->ID;

            $post_data = [
                'airwaybill_no' => $request->airwaybill_no,
                'courier' => $request->courier,
                'dispatch_label' => $request->dispatch_label,
            ];

            $post_data['updated_by'] = Auth::id();
            $model = OrderShipment::find($id)->update($post_data);
            if ($model) {
                return self::response('ok', $this->title . ' details updated successfully.', [], 200,route('shipment.details',$id));
            } else {
                return self::response('error', $this->title . ' details not updated successfully.', [], 400);
            }
        } else {
            return self::response('error', 'Invalid method', [], 400);
        }
    }

    function cancel_pickup($id)
    {
        $data = OrderShipment::select('*')->find($id);
        if (empty($data)) {
            return self::response('error', $this->title . ' not found.', [], 404);
        }

        $shipment_cancel = cancel_shipment_pickup($data->airwaybill_no);
        if($shipment_cancel['success'] == true){
            $data->is_pickup_cancel =1;
            $data->save();
            return self::response('ok', $shipment_cancel['message'], [], 200,route('shipment.details',$id));
        }else{
            return self::response('error', $shipment_cancel['message'], [], 400);
        }
    }
}
