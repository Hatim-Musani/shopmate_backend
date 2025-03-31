<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateInvoiceJob;
use App\Models\OrderDetails;
use App\Models\OrderHeader;
use App\Models\OrderInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    public $title = "Orders";

    function index()
    {
        $pagetitle = 'Manage ' . $this->title;
        return view('order.index', ['title' => $pagetitle]);
    }

    function getDatatable()
    {
        $model = OrderHeader::select('id','user_id','order_no','shipping_id','status','grand_total',DB::raw('IFNULL(DATE_FORMAT(created_at,"%d-%m-%Y"),"") as order_date'))
        ->whereNotIn('status',['APT','FLD'])
        ->with([
            'user:id,first_name,last_name,mobile_no',
            'order_status:id,status_name,status_code,status_color_code',
            'shipping:id,first_name,last_name,address_line1,address_line2,pincode_id,postal_code',
            'shipping.pincode:id,pincode,city_id',
            'shipping.pincode.city:id,name',
        ])
        ->get();

        return DataTables::of($model)
            ->addColumn('actions', function ($model) {
                return '<div class="action-menu text-center">
                <a href="' . route('orders.details', ['id' => $model->id]) . '" class="btn btn-info btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="View"><i class="fas fa-eye"></i></a>
            </div>';
            })
            ->addColumn('username', function ($model) {
                $text = !empty($model->user->first_name)?$model->user->first_name.' - ':'';
                return $text.$model->user->mobile_no;
            })
            ->addColumn('shipped_to', function ($model) {
                return $model->shipping->pincode->city->name.' - '.$model->shipping->postal_code;
            })
            ->editColumn('grand_total', function ($model) {
                return INR().format_blade_value($model->grand_total);
            })
            ->editColumn('status', function ($model) {
                return '<div class="order-status text-center"><span class="badge order-status rounded-pill text-center" style="background-color: '.$model->order_status->status_color_code.'; border-color: '.$model->order_status->status_color_code.';">'.$model->order_status->status_name.'</span></div>';
            })
            ->rawColumns(['actions', 'status','grand_total'])
            ->addIndexColumn()
            ->make(true);
    }

    function generate_invoice($id){
        $order = OrderHeader::find($id);
        if(empty($order)){
            return redirect()->route('orders.index')->with('error', 'Order not found.');
        }
        GenerateInvoiceJob::dispatch($id)->onQueue('invoice');
        return redirect()->route('orders.details',$id)->with('success', 'Invoice generation added in queue.');
    }

    function details($id,$type=''){
        $invoice_path = getUploadLink(getConst('STORAGE_DIR') . getConst('INVOICE_DIR'));
        $order = OrderHeader::select('*',DB::raw('DATE_FORMAT(created_at,"%d %M, %Y") as order_date'))
        ->with([
            'user:id,first_name,last_name,mobile_no,email',
            'order_status:id,status_code,status_name,status_color_code',
            'transaction'=>function($q){
                $q->select('id','reference_number','payment_status',DB::raw('DATE_FORMAT(FROM_UNIXTIME(payment_datetime), "%d %b, %Y %h:%i%p") as payment_datetime'),'payment_id','payment_method');
            },
            'invoice'=>function($q) use($invoice_path){
                $q->select('id','order_header_id','invoice_no',DB::raw('DATE_FORMAT(created_at,"%d %M, %Y") as invoice_date'),'payment_mode','status',DB::raw("CONCAT('" . $invoice_path . "', invoice_url) as invoice_url"));
            },
            'order_shipment'=>function($q){
                $q->select('id','order_header_id','airwaybill_no','courier','courier_alias','dispatch_label','routing_code','auto_approve','is_pickup_cancel','exp_delivery','latest_status',DB::raw('DATE_FORMAT(created_at,"%d-%m-%Y %h:%i%p") as shipment_date'));
            },
            'billing'=>function($q){
                $q->select('id','first_name','last_name','address_line1','address_line2','landmark','pincode_id','postal_code','country','mobile_no')
                ->with(['pincode:id,state_id,city_id,postofficename','pincode.state:id,name,code','pincode.city:id,name']);
            },
            'order_details',
            'order_details.sku'=>function($q){
                $q->select('id','product_id','product_brand_model_id','sku_code','attributes');
            },
            'order_details.sku.model'=>function($q){
                $q->select('id','product_id','brand_id','model_id')->with(['brands:id,name','model:id,name']);
            },
            'order_details.sku.product'=>function($q){
                $q->select('id','code','name','gst_per');
            },
            'refunds'=>function($q){
                $q->select('id','razorpay_refund_id','razorpay_payment_id','amount','order_header_id',DB::raw('DATE_FORMAT(created_at,"%d-%m-%Y %h:%i%p") as refund_date'),'status','amount');
            }
        ])
        ->whereHas('order_details')
        ->find($id);
        if(empty($order)){
            return redirect()->route('orders.index')->with('error', 'Order not found.');
        }
        $order->order_details->each(function ($product) {
            if(empty($product->sku->product->gst_per)){
                $gst_per = floatval($product->igst_per) + floatval($product->cgst_per) + floatval($product->sgst_per);
                $product->sku->product->gst_per = $gst_per;
            }
            $newAttribute = $product->sku->getAttributesDetailsOnlyAttribute();
            unset($product->sku->attributes);
            $product->sku->attributeJson = collect($newAttribute);
        });
        // return $order;
        $pagetitle = 'Order #'.$order->order_no;
        return view('order.details', ['title' => $pagetitle,'data'=>$order,'type'=>$type]);
    }

    function form($id = '')
    {
        $data = array();
        $pagetitle = 'Cancel ' . $this->title;
        $html = '';
        $order_no = [];
        if (!empty($id)) {
            $order = OrderDetails::where('order_header_id',$id)->with([
                'order_header'=>function($q){
                    $q->select('id','order_no');
                },
                'sku'=>function($q){
                    $q->select('id','product_id','product_brand_model_id','sku_code','attributes');
                },
                'sku.model'=>function($q){
                    $q->select('id','product_id','brand_id','model_id')->with(['brands:id,name','model:id,name']);
                },
                'sku.product'=>function($q){
                    $q->select('id','code','name','gst_per');
                }
            ])->get(['*',DB::raw('IFNULL(cgst_per,0) as cgst_per'),DB::raw('IFNULL(sgst_per,0) as sgst_per'),DB::raw('IFNULL(igst_per,0) as igst_per'),DB::raw('IFNULL(cgst_amount,0) as cgst_amount'),DB::raw('IFNULL(sgst_amount,0) as sgst_amount'),DB::raw('IFNULL(igst_amount,0) as igst_amount')]);
            if($order->isEmpty()){
                return self::response('error', 'No data found.',[],404);
            }

            $order->each(function ($product) {
                if(empty($product->sku->product->gst_per)){
                    $gst_per = floatval($product->igst_per) + floatval($product->cgst_per) + floatval($product->sgst_per);
                    $product->sku->product->gst_per = $gst_per;
                }
                $newAttribute = $product->sku->getAttributesDetailsOnlyAttribute();
                unset($product->sku->attributes);
                $product->sku->attributeJson = collect($newAttribute);
            });
            $html = view('order.products', ['data' => $order])->render();
            $order_no = ['id'=>$id,'value'=>$order->first()->order_header->order_no];
        }
        return view('order.form', ['data' => $data, 'title' => $pagetitle,'html'=>$html,'order_no'=> $order_no]);
    }

    function order_list(Request $request){
        $validator = Validator::make($request->all(), [
            'search' => 'required|min:4',
        ]);

        if ($validator->fails()) {
            return self::response('error', 'Validation failed!',$validator->errors()->first(),400);
        }

        $order = OrderHeader::where('order_no', 'like', '%'.$request->search.'%')->get(['id','order_no as text']);
        if(!empty($order)){
            return self::response('ok', 'Data found.',[],200,'',$order);
        }else{
            return self::response('error', 'No data found.',[],404);
        }
    }

    function order_details(Request $request,$id=''){
        $validator = Validator::make($request->all(), [
            'id' => 'required',
        ]);

        if ($validator->fails()) {
            return self::response('error', 'Validation failed!',$validator->errors()->first(),400);
        }

        $order = OrderDetails::where('order_header_id',$request->id)->with([
            'sku'=>function($q){
                $q->select('id','product_id','product_brand_model_id','sku_code','attributes');
            },
            'sku.model'=>function($q){
                $q->select('id','product_id','brand_id','model_id')->with(['brands:id,name','model:id,name']);
            },
            'sku.product'=>function($q){
                $q->select('id','code','name','gst_per');
            }
        ])->get(['*',DB::raw('IFNULL(cgst_per,0) as cgst_per'),DB::raw('IFNULL(sgst_per,0) as sgst_per'),DB::raw('IFNULL(igst_per,0) as igst_per'),DB::raw('IFNULL(cgst_amount,0) as cgst_amount'),DB::raw('IFNULL(sgst_amount,0) as sgst_amount'),DB::raw('IFNULL(igst_amount,0) as igst_amount')]);
        if($order->isEmpty()){
            return self::response('error', 'No data found.',[],404);
        }

        $order->each(function ($product){
            if(empty($product->sku->product->gst_per)){
                $gst_per = floatval($product->igst_per) + floatval($product->cgst_per) + floatval($product->sgst_per);
                $product->sku->product->gst_per = $gst_per;
            }
            $newAttribute = $product->sku->getAttributesDetailsOnlyAttribute();
            unset($product->sku->attributes);
            $product->sku->attributeJson = collect($newAttribute);
        });
        $html = view('order.products', ['data' => $order])->render();

        return self::response('ok', 'Data found.',[],200,'',$html);
    }

    function submit_form(Request $request){
        $validator = Validator::make($request->all(), [
            'order_no' => 'required',
        ],[
            'order_no.required' => 'Please select order.',
            'product.required' => 'Please select atleast one product.',
        ]);
        $validator->sometimes('product', 'required', function ($input) {
            return empty($input->is_full_cancel);
        });

        if ($validator->fails()) {
            return self::response('error', $validator->errors()->first(),$validator->errors(),400);
        }

        $order = OrderHeader::select('id','user_id','order_no','sub_total','tax_amount','delivery_charge','discount_amount','coupon_code','grand_total','transaction_id')->with([
            'coupon_data' => function($q){
                $q->select('id','code','min_amount','coupon_type','discount');
            },
            'order_details'=>function($q) use($request){
                $q->select('id','order_header_id','product_attribute_id','price','quantity','total_discount',DB::raw('IFNULL(cgst_amount,0) as cgst_amount'),DB::raw('IFNULL(sgst_amount,0) as sgst_amount'),DB::raw('IFNULL(igst_amount,0) as igst_amount'),'grand_total')
                ->with('sku:id,sku_code');
                if(empty($request->is_full_cancel)){
                    $q->where('id',$request->product);
                }
                $q->where('status','!=','cancelled');
            },
            'transaction:id,payment_id,payment_amount',
            'details' => function($q){
                $q->where('status','!=','cancelled')->select('id','order_header_id','product_attribute_id','grand_total');
            },
        ])->whereHas('order_details',function($q) use($request){
            if(empty($request->is_full_cancel)){
                $q->where('id',$request->product);
            }
        })->find($request->order_no);

        if(empty($order)){
            return self::response('error', 'Order data found.',[],404);
        }

        if(empty($order->order_details) || count($order->order_details) ==0){
            return self::response('error', 'Product data not found for cancellation.',[],404);
        }

        $old_summary = [
            "sub_total" => INR().format_blade_value($order->sub_total),
            "tax_amount" => INR().format_blade_value($order->tax_amount),
            "delivery_charge" => INR().format_blade_value($order->delivery_charge),
            "discount_amount" => INR().format_blade_value($order->discount_amount),
            "grand_total" => INR().format_blade_value($order->grand_total),
        ];

        $new_sub_total = floatval($order->sub_total);
        $new_discount_amount = floatval($order->discount_amount);
        $new_tax_amount = floatval($order->tax_amount);
        $delivery_charge = $order->delivery_charge;
        $new_grand_total = floatval($order->grand_total);

        $remainProduct = $order->details->count();

        if(!empty($request->is_tnc_accept) && $request->is_tnc_accept == 1){
            foreach ($order->order_details as $key => $value) {
                $new_sub_total = $new_sub_total - floatval($value->price * $value->quantity);
                $new_discount_amount = $new_discount_amount - floatval($value->total_discount);
                $new_tax_amount = $new_tax_amount - (floatval($value->cgst_amount) + floatval($value->sgst_amount) + floatval($value->igst_amount));
                $new_grand_total = $new_grand_total- floatval($value->grand_total);

                $post_data = [
                    'status' => 'cancelled',
                    'updated_by' => Auth::id(),
                ];
                OrderDetails::find($value->id)->update($post_data);
            }

            $order_header_update = [
                'sub_total' => $new_sub_total,
                'tax_amount' => $new_tax_amount,
                'discount_amount' => $new_discount_amount,
                'grand_total' => ceil($new_grand_total),
                'updated_by' => Auth::id(),
            ];

            if($remainProduct==1 || $request->is_full_cancel){

                $all_order = OrderHeader::select('id','user_id','order_no','sub_total','tax_amount','delivery_charge','discount_amount','coupon_code','grand_total','transaction_id')->with([
                    'order_details'=>function($q) use($request){
                        $q->select('id','order_header_id','product_attribute_id','price','quantity','total_discount',DB::raw('IFNULL(cgst_amount,0) as cgst_amount'),DB::raw('IFNULL(sgst_amount,0) as sgst_amount'),DB::raw('IFNULL(igst_amount,0) as igst_amount'),'grand_total')
                        ->with('sku:id,sku_code');
                    },
                    'transaction:id,payment_id,payment_amount',
                    'details' => function($q){
                        $q->where('status','!=','cancelled')->select('id','order_header_id','product_attribute_id','grand_total');
                    },
                ])->find($order->id);

                $new_sub_total = $all_order->order_details->sum(function ($item) {
                    return floatval($item['price'] * $item['quantity']);
                });

                $new_tax_amount = $all_order->order_details->sum(function ($item) {
                    return floatval($item['cgst_amount']) + floatval($item['sgst_amount']) + floatval($item['igst_amount']);
                });

                $new_discount_amount = $all_order->order_details->sum(function ($item) {
                    return floatval($item['total_discount']);
                });

                $new_grand_total = $all_order->order_details->sum(function ($item) {
                    return floatval($item['grand_total']);
                });

                $order_header_update['sub_total'] = $new_sub_total;
                $order_header_update['tax_amount'] = $new_tax_amount;
                $order_header_update['discount_amount'] = $new_discount_amount;
                $order_header_update['grand_total'] = ceil($new_grand_total);
                $order_header_update['status'] = 'OCL';

                $type = 'Order';

                OrderInvoice::where('order_header_id',$order->id)->update([
                    'status' => 'cancelled',
                    'updated_by' => Auth::id(),
                ]);
            }else{
                $type = 'Product';
            }
            OrderHeader::find($order->id)->update($order_header_update);

            GenerateInvoiceJob::dispatch($order->id)->onQueue('invoice');

            return self::response('ok', $type.' cancelled successfully.',[],200,route('orders.form',['id'=>$order->id]));
        }else{
            $attention = [];
            if($remainProduct==1 || $request->is_full_cancel){
                if($remainProduct ==1 && empty($request->is_full_cancel)){
                    $attention[] = 'If you cancel this product, their is no product remain in this order, so full order will be canceled.';
                }else{
                    $attention[] = 'Full order will be canceled.';
                }
                $attention[] = 'Need to cancel shipment manually from order tracking section.';
                $attention[] = 'Need to return refund amount to user manually in refund section.';
                $returnData=[
                    'attention' => $attention
                ];
            }else{
                foreach ($order->order_details as $key => $value) {
                    $new_sub_total = $new_sub_total - floatval($value->price * $value->quantity);
                    $new_discount_amount = $new_discount_amount - floatval($value->total_discount);
                    $new_tax_amount = $new_tax_amount - (floatval($value->cgst_amount) + floatval($value->sgst_amount) + floatval($value->igst_amount));
                    $new_grand_total = $new_grand_total- floatval($value->grand_total);
                }

                $new_summary = [
                    "sub_total" => INR().format_blade_value($new_sub_total),
                    "discount_amount" => INR().format_blade_value($new_discount_amount),
                    "delivery_charge" => INR().format_blade_value($delivery_charge),
                    "tax_amount" => INR().format_blade_value($new_tax_amount),
                    "grand_total" => INR().format_blade_value(ceil($new_grand_total)),
                ];

                $attention[] = 'Need to return refund amount to user manually in refund section.';
                $returnData=[
                    'attention' => $attention,
                    'old_summary' => $old_summary,
                    'new_summary' => $new_summary,
                ];
            }
            return self::response('ok', 'Order calculation successfully.',[],200,'',$returnData);
        }
    }
}
