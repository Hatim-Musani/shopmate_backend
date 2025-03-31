<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateInvoiceJob;
use App\Models\OrderDetails;
use App\Models\OrderHeader;
use App\Models\OrderInvoice;
use App\Models\OrderRefund;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Razorpay\Api\Api;
use Yajra\DataTables\DataTables;

class RefundController extends Controller
{
    public $RAZORPAY_KEY;
    public $RAZORPAY_SECRET;
    private $razorpay;
    public $title = 'Refund';

    public function __construct()
    {
        $this->RAZORPAY_KEY = config('app.RAZORPAY_KEY');
        $this->RAZORPAY_SECRET = config('app.RAZORPAY_SECRET');
    }

    function index()
    {
        $pagetitle = 'Manage ' . $this->title;
        return view('refund.index', ['title' => $pagetitle]);
    }

    function getDatatable()
    {
        $model = OrderRefund::select('id','razorpay_refund_id','razorpay_payment_id','amount','order_header_id',DB::raw('DATE_FORMAT(created_at,"%d-%m-%Y %h:%i%p") as refund_date'),'status','amount')
        ->with([
            'order_header:id,order_no',
        ])
        ->get();

        return DataTables::of($model)
            ->addColumn('order_no', function ($model) {
                return $model->order_header->order_no;
            })
            ->editColumn('amount', function ($model) {
                return INR().$model->amount;
            })
            ->editColumn('status', function ($model) {
                return '<div class="text-center"><span class="badge badge-info">'.strtoupper($model->status).'</span></div>';
            })
            ->rawColumns(['amount','status'])
            ->addIndexColumn()
            ->make(true);
    }

    function form($id = '')
    {
        $data = array();
        $pagetitle = 'Make ' . $this->title;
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
            $html = view('refund.products', ['data' => $order])->render();
            $order_no = ['id'=>$id,'value'=>$order->first()->order_header->order_no];
        }
        return view('refund.form', ['data' => $data, 'title' => $pagetitle,'html'=>$html,'order_no'=> $order_no]);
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
        $html = view('refund.products', ['data' => $order])->render();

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
            return empty($input->is_full_refund);
        });

        if ($validator->fails()) {
            return self::response('error', $validator->errors()->first(),$validator->errors(),400);
        }

        $order = OrderHeader::select('id','user_id','order_no','delivery_charge','transaction_id')->with([
            'order_details'=>function($q) use($request){
                $q->select('id','order_header_id','product_attribute_id','grand_total')
                ->with('sku:id,sku_code');
                if(empty($request->is_full_refund)){
                    $q->where('id',$request->product);
                }
                $q->where('status','!=','refunded');
            },
            'transaction:id,payment_id,payment_amount',
            'details' => function($q){
                $q->where('status','!=','refunded')->select('id','order_header_id','product_attribute_id','grand_total');
            },
        ])->whereHas('order_details',function($q) use($request){
            if(empty($request->is_full_refund)){
                $q->where('id',$request->product);
            }
        })->find($request->order_no);

        if(empty($order)){
            return self::response('error', 'Order data found.',[],404);
        }

        if(empty($order->order_details) || count($order->order_details) ==0){
            return self::response('error', 'Product data not found for refund.',[],404);
        }

        $remainProduct = $order->details->count();
        $refundAmount = $order->order_details->sum(function ($item) {
            return floatval($item['grand_total']);
        });
        if($remainProduct==1 || $request->is_full_refund){
            $refundAmount = $refundAmount + $order->delivery_charge;
        }
        $post_data = [
            'razorpay_payment_id' => $order->transaction->payment_id,
            'order_header_id' => $order->id,
            'order_details_id' => $order->order_details->first()->id,
            'amount' => $refundAmount,
            'remarks' => $request->remarks,
            'created_by' => Auth::id(),
        ];

        $refund_data = [
            'paymentId' => $order->transaction->payment_id,
            'amount' => $refundAmount,
            'receipt' => $order->order_no.'-'.$order->order_details->first()->id,
            'order_no' => $order->order_no,
            'remarks' => $request->remarks,
        ];

        if($remainProduct>1 && $request->is_full_refund){
            $refund_data['receipt'] = $order->order_no.'123';
            $post_data['order_details_id'] = null;
        }

        $response = $this->init_refund($refund_data);
        if($response['status'] == true){
            $post_data['razorpay_refund_id'] = $response['data']['id'];
            $post_data['razorpay_refund_id'] = $response['data']['id'];
            $post_data['status'] = $response['data']['status'];
            $post_data['response_json'] = $response['data'];
            $refund_log = OrderRefund::create($post_data);

            if($remainProduct == 1 || $request->is_full_refund){
                OrderHeader::find($order->id)->update([
                    'status' => 'OCL',
                    'updated_by' => Auth::id(),
                ]);
                OrderDetails::where('order_header_id',$order->id)->update([
                    'status' => 'refunded',
                    'updated_by' => Auth::id(),
                ]);
                OrderInvoice::where('order_header_id',$order->id)->update([
                    'status' => 'cancelled',
                    'updated_by' => Auth::id(),
                ]);
            }else{
                OrderDetails::find($order->order_details->first()->id)->update([
                    'status' => 'refunded',
                    'updated_by' => Auth::id(),
                ]);
            }
            GenerateInvoiceJob::dispatch($order->id)->onQueue('invoice');
            return self::response('ok', 'Product refund initiated successfully.',[],200,route('refund.form',['id'=>$request->order_no]));
        }else{
            return self::response('error', $response['message'],[],400);
        }
    }

    function init_refund($data){
        $paymentId = $data['paymentId'];
        $refundAmount = $data['amount'];
        $receipt = $data['receipt'];
        $order_no = $data['order_no'];
        $remarks = $data['remarks'];
        try {
            $this->razorpay = new Api($this->RAZORPAY_KEY, $this->RAZORPAY_SECRET);
            $payment = $this->razorpay->payment->fetch($paymentId);

            $refund = $payment->refund([
                'amount' => $refundAmount * 100,
                "speed"=>"normal",
                "notes"=>array("order_no"=>$order_no, "remarks"=>$remarks),
                "receipt"=>$receipt
            ]);
            return [
                'status'=> true,
                'data' => $refund->toArray()
            ];

        } catch (\Exception $e) {
            return [
                'status'=> false,
                'message' => $e->getMessage()
            ];
        }
    }
}
