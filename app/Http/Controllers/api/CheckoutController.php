<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateInvoiceJob;
use App\Models\Cart;
use App\Models\CommonSetting;
use App\Models\CompanyDetails;
use App\Models\DiscountCoupon;
use App\Models\OrderAddress;
use App\Models\OrderDetails;
use App\Models\OrderDiscountCoupon;
use App\Models\OrderHeader;
use App\Models\ProductAttribute;
use App\Models\ShippingCharge;
use App\Models\TransactionLog;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Razorpay\Api\Api;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public $RAZORPAY_KEY;
    public $RAZORPAY_SECRET;
    private $razorpay;

    public function __construct()
    {
        $this->RAZORPAY_KEY = config('app.RAZORPAY_KEY');
        $this->RAZORPAY_SECRET = config('app.RAZORPAY_SECRET');
    }

    function index(Request $request){
        $errorMessage = '';
        $user_id = apiUser(true);
        $sku_id = $request->sku_id;
        $sku_qty = $request->sku_qty??1;
        $billing_id = $request->billing_id;
        $shipping_id = $request->shipping_id;
        $total_products = 1;

        $setting = CommonSetting::select('delivery_charges','gst_per')->first();

        // Fetch SKU data
        if(empty($sku_id)){
            $query = Cart::where('user_id', $user_id)->select('id','user_id','product_attribute_id','quantity')->orderBy('id','desc');
            $query->with([
                'sku_data'=>function($q){
                    $q->select('id','id as sku_id','product_id','product_brand_model_id','sku_code','quantity','price','is_default','is_active');
                    $q->where('is_active',1);
                },
                'sku_data.product'=>function($q){
                    $q->select('id','id as product_id','code','name','gst_per')
                    ->where('is_active',1);
                }
            ]);
            $query->whereHas('sku_data', function ($query) {
                $query->where('is_active',1);
            });
            $data = $query->get();
            if($data->isEmpty()){
                return $this->apiResponse(400,'Cart is empty.');
            }
            $sub_total = 0;
            $tax_amount = 0;
            foreach ($data as $key => $item) {
                if($item->sku_data->quantity == 0){
                    $msg = $item->sku_data->product->name.' is out of stock.';
                    return $this->apiResponse(400,$msg);
                }
                if((int)$item->quantity>$item->sku_data->quantity){
                    $msg = 'Only '.(int)$item->sku_data->quantity.' quantity available for '.$item->sku_data->product->name;
                    return $this->apiResponse(400,$msg);
                }
                $gst_per = !empty($item->sku_data->product->gst_per)?$item->sku_data->product->gst_per:optional($setting)->gst_per;

                $actual_price = (float)$item->sku_data->price;
                $gross_total = $actual_price * (int)$item->quantity;

                $taxable_price = getTaxablePrice($actual_price,$gst_per);
                $taxable_total = $taxable_price * (int)$item->quantity;

                $sub_total += $gross_total;
                $tax_amount += round_value($gross_total - $taxable_total);
            }
            $total_products = $data->count();
        }else{
            $data = ProductAttribute::select('id','id as sku_id','product_id','product_brand_model_id','sku_code','quantity','price','is_default','is_active')->where('is_active',1)
            ->with(['product'=>function($q){
                $q->select('id','id as product_id','code','name','gst_per')
                ->where('is_active',1);
            }])->find($sku_id);
            if(empty($data)){
                return $this->apiResponse(404,'Product not found.');
            }
            if($data->quantity == 0){
                $msg = $data->product->name.' is out of stock.';
                return $this->apiResponse(400,$msg);
            }
            if((int) $sku_qty > $data->quantity){
                $msg = 'Only '.(int)$data->quantity.' quantity available for '.$data->product->name;
                return $this->apiResponse(400,$msg);
            }
            $gst_per = !empty($data->product->gst_per)?$data->product->gst_per:optional($setting)->gst_per;

            $actual_price = (float) optional($data)->price;
            $gross_total = $actual_price * (int) $sku_qty;

            $taxable_price = getTaxablePrice($actual_price,$gst_per);
            $taxable_total = $taxable_price * (int) $sku_qty;

            $sub_total = $gross_total;
            $tax_amount = round_value($gross_total - $taxable_total);
        }

        // Fetch addresses & settings
        $company_details = CompanyDetails::select('state_id')->first();

        $billing_address = $this->get_user_address($billing_id);
        $delivery_charge = optional($setting)->delivery_charges ?: 0;
        if(empty($billing_address)){
            // $errorMessage = 'No address available, please add to continue.';
            $billing_address['state_id'] = optional($company_details)->state_id;
        }else{
            $pincode_charge = ShippingCharge::where('pincode',$billing_address['postal_code'])->first();
            if(!empty($pincode_charge)){
                $delivery_charge = $pincode_charge->charges;
            }
        }

        // Calculation
        $discount = 0;
        $discountData = [];
        if(!empty($request->code)){
            $coupon_data = getCouponData($request->code);
            if(empty($coupon_data)){
                $errorMessage = 'Coupon not found.';
            }
            else if($sub_total <= $coupon_data->min_amount){
                $errorMessage = 'Minimum '.$coupon_data->min_amount.' order amount required to use this coupon.';
            }
            else {
                $discountData = [
                    'title' => $coupon_data->title,
                    'description' => $coupon_data->description,
                    'code' => $coupon_data->code
                ];
                if($coupon_data->coupon_type == 'percentage'){
                    $discount = round(($sub_total * $coupon_data->discount) / 100,2);
                }else{
                    $discount = round($coupon_data->discount,2);
                }
            }
        }

        $after_discount = $sub_total - $discount;
        $grand_total = ceil($after_discount + $delivery_charge);

        // $tax = [[
        //     'gst_type' => 'IGST',
        //     'gst_amount' => format_value($tax_amount),
        // ]];
        // if (!empty($billing_address) && optional($billing_address)['state_id'] == optional($company_details)->state_id) {
        //     $half_tax_amount = $tax_amount / 2;
        //     $tax = [
        //         ['gst_type' => 'CGST', 'gst_amount' => format_value($half_tax_amount)],
        //         ['gst_type' => 'SGST', 'gst_amount' => format_value($half_tax_amount)],
        //     ];
        // }

        $calculation = [
            'total_products' => $total_products,
            'sub_total' => format_value($sub_total),
            'discount' => format_value($discount),
            'discount_data' => $discountData,
            'delivery_charge' => format_value($delivery_charge),
            // 'tax' => $tax,
            'grand_total' => format_value($grand_total),
            'error_message' => $errorMessage,
        ];

        return $this->apiResponse(200,'Data found.',$calculation);
    }

    function get_user_address($id=''){
        $query= UserAddress::select('user_id','first_name','last_name','address_line1','address_line2','landmark','postal_code','country','mobile_no','pincode_id')->with('pincode:id,state_id,city_id')->where('user_id',apiUser(true));
        if(!empty($id)){
            $data= $query->find($id);
        }else{
            $data= $query->orderBy('is_default', 'desc')->orderBy('created_at', 'desc')->first();
        }
        if(empty($data)){
            return [];
        }
        return [
            "user_id" => $data->user_id,
            "first_name" => $data->first_name,
            "last_name" => $data->last_name,
            "address_line1" => $data->address_line1,
            "address_line2" => $data->address_line2,
            "landmark" => $data->landmark,
            "postal_code" => $data->postal_code,
            "country" => $data->country,
            "mobile_no" => $data->mobile_no,
            "pincode_id" => $data->pincode_id,
            "state_id" => $data->pincode->state_id,
        ];
    }

    function payment_init(Request $request){
        $validator = Validator::make(
            $request->all(),
            [
                'billing_id' => 'required',
                'order_type' => 'required|in:online,cod',
            ],
            [
                'billing_id.required' => 'Please select billing address.'
            ]
        );

        if($validator->fails()){
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->first()
            ],400);
        }

        $user_id = apiUser(true);
        $sku_id = $request->sku_id;
        $sku_qty = $request->sku_qty??1;
        $billing_id = $request->billing_id;
        $shipping_id = $request->shipping_id;
        $order_type = $request->order_type ?? 'online';
        $order_product = [];

        $setting = CommonSetting::select('delivery_charges','gst_per')->first();

        // Fetch SKU data
        if(empty($sku_id)){
            $query = Cart::where('user_id', $user_id)->select('id','user_id','product_attribute_id','quantity')->orderBy('id','desc');
            $query->with([
                'sku_data'=>function($q){
                    $q->select('id','id as sku_id','product_id','product_brand_model_id','sku_code','quantity','price','is_default','is_active');
                    $q->where('is_active',1);
                },
                'sku_data.product'=>function($q){
                    $q->select('id','id as product_id','code','name','gst_per')
                    ->where('is_active',1);
                }
            ]);
            $query->whereHas('sku_data', function ($query) {
                $query->where('is_active',1);
            });
            $data = $query->get();
            if($data->isEmpty()){
                return $this->apiResponse(400,'Cart is empty.');
            }
            $sub_total = 0;
            foreach ($data as $key => $item) {
                if($item->sku_data->quantity == 0){
                    $msg = $item->sku_data->product->name.' is out of stock.';
                    return $this->apiResponse(400,$msg);
                }

                if((int)$item->quantity>$item->sku_data->quantity){
                    $msg = 'Only '.(int)$item->sku_data->quantity.' quantity available for '.$item->sku_data->product->name;
                    return $this->apiResponse(400,$msg);
                }
                $total = (float)$item->sku_data->price * (int)$item->quantity;
                $sub_total += $total;
                $gst_per = !empty($item->sku_data->product->gst_per)?$item->sku_data->product->gst_per:optional($setting)->gst_per;
                $order_product[]=[
                    'product_id' => $item->sku_data->product_id,
                    'product_attribute_id' => $item->sku_data->id,
                    'quantity' => (int)$item->quantity,
                    'price' => (float)$item->sku_data->price,
                    'sub_total' => $total,
                    'gst_per' => $gst_per
                ];
            }
        }else{
            $data = ProductAttribute::select('id','id as sku_id','product_id','product_brand_model_id','sku_code','quantity','price','is_default','is_active')->where('is_active',1)
            ->with(['product'=>function($q){
                $q->select('id','id as product_id','code','name','gst_per')
                ->where('is_active',1);
            }])->find($sku_id);
            if(empty($data)){
                return $this->apiResponse(404,'Product not found.');
            }
            if($data->quantity == 0){
                $msg = $data->product->name.' is out of stock.';
                return $this->apiResponse(400,$msg);
            }
            if((int) $sku_qty > $data->quantity){
                $msg = 'Only '.(int)$data->quantity.' quantity available for '.$data->product->name;
                return $this->apiResponse(400,$msg);
            }
            $sub_total = (float) optional($data)->price * (int) $sku_qty;
            $gst_per = !empty($data->product->gst_per)?$data->product->gst_per:optional($setting)->gst_per;
            $order_product[]=[
                'product_id' => $data->product_id,
                'product_attribute_id' => $data->id,
                'quantity' => (int) $sku_qty,
                'price' => (float) optional($data)->price,
                'sub_total' => $sub_total,
                'gst_per' => $gst_per
            ];
        }

        $delivery_charge = optional($setting)->delivery_charges ?: 0;

        $billing_address = $this->get_user_address($billing_id);
        if(empty($billing_address)){
            return $this->apiResponse(404,'Billing address not found.');
        }
        $pincode_charge = ShippingCharge::where('pincode',$billing_address['postal_code'])->first();
        if(!empty($pincode_charge)){
            $delivery_charge = $pincode_charge->charges;
        }
        $shipping_address = $billing_address;
        if(!empty($shipping_id) && $billing_id != $shipping_id){
            $shipping_address = $this->get_user_address($shipping_id);
        }

        $company_details = CompanyDetails::select('state_id')->first();

        // Calculation

        $is_igst = true;

        if (!empty($billing_address) && optional($billing_address)['state_id'] == optional($company_details)->state_id) {
            $is_igst = false;
        }

        $order_tax = [];
        $tax_amount = 0;
        $order_discount = 0;

        if(!empty($request->code)){
            $coupon_data = getCouponData($request->code);
            if(empty($coupon_data)){
                return $this->apiResponse(400,'Coupon not found.');
            }
            else if($sub_total <= $coupon_data->min_amount){
                return $this->apiResponse(400,'Minimum '.$coupon_data->min_amount.' order amount required to use this coupon.');
            }
            else {
                if($coupon_data->coupon_type == 'percentage'){
                    $discount = round($sub_total / $coupon_data->discount,2);
                }else{
                    $discount = round($coupon_data->discount,2);
                }
            }
        }

        foreach ($order_product as &$item) {
            $gst_per = $item['gst_per'];
            $actual_price = (float) $item['price'];
            $quantity = (int) $item['quantity'];
            $gross_total = $actual_price * $quantity;

            $discount = 0;
            if(!empty($coupon_data)){
                $discount = getDiscount($sub_total,$actual_price,$quantity,$coupon_data);
            }

            $discounted_price = $actual_price - $discount;
            $discounted_total = round_value($discounted_price * $quantity);

            $taxable_price = round_value(getTaxablePrice($discounted_price,$gst_per));
            $taxable_total = $taxable_price * $quantity;

            $gst_amount = round_value($discounted_total - $taxable_total);
            $tax_amount += $gst_amount;

            $total_discount = round_value($discount * $quantity);

            $grand_total = $gross_total - $total_discount;
            $order_discount += $total_discount;
            if($is_igst){
                $is_gst_exits = $this->checkGST($order_tax,'IGST',$item['gst_per']);
                if($is_gst_exits != -1){
                    $order_tax[$is_gst_exits]['gst_amount'] = $order_tax[$is_gst_exits]['gst_amount'] + $gst_amount;
                }else{
                    $order_tax[] = ['gst_type' => 'IGST', 'gst_per' => $item['gst_per'], 'gst_amount' => $gst_amount ,'created_by' => $user_id];
                }
                $item['igst_per'] = $item['gst_per'];
                $item['igst_amount'] = $gst_amount;
            }else{
                $half_gst = $item['gst_per'] / 2;
                $half_amount = $gst_amount / 2;
                $item['cgst_per'] = $half_gst;
                $item['cgst_amount'] = $half_amount;
                $item['sgst_per'] = $half_gst;
                $item['sgst_amount'] = $half_amount;

                $is_gst_exits = $this->checkGST($order_tax,'SGST',$half_gst);
                if($is_gst_exits != -1){
                    $order_tax[$is_gst_exits]['gst_amount'] = $order_tax[$is_gst_exits]['gst_amount'] + $half_amount;
                }else{
                    $order_tax[] = ['gst_type' => 'SGST', 'gst_per' => $half_gst, 'gst_amount' => $half_amount,'created_by' => $user_id];
                }

                $is_gst_exits = $this->checkGST($order_tax,'CGST',$half_gst);
                if($is_gst_exits != -1){
                    $order_tax[$is_gst_exits]['gst_amount'] = $order_tax[$is_gst_exits]['gst_amount'] + $half_amount;
                }else{
                    $order_tax[] = ['gst_type' => 'CGST', 'gst_per' => $half_gst, 'gst_amount' => $half_amount,'created_by' => $user_id];
                }
            }
            $item['sub_total'] = $taxable_total;
            $item['discounted_price'] = $discounted_price;
            $item['discount'] = $discount;
            $item['total_discount'] = $total_discount;
            $item['taxable_price'] = $taxable_price;
            $item['grand_total'] = $grand_total;
            $item['created_by'] = $user_id;
            unset($item['gst_per']);
        }

        $after_discount = $sub_total - $order_discount;
        $grand_total = ceil($after_discount + $delivery_charge);

        $order_header_data = [
            'user_id' => $user_id,
            'order_no' => $this->generate_order_no(),
            'sub_total' => $sub_total,
            'tax_amount' => $tax_amount,
            'delivery_charge' => $delivery_charge,
            'discount_amount' => $order_discount,
            'grand_total' => $grand_total,
            'payment_type' => $order_type,
            'billing_id' => null,
            'shipping_id' => null,
            'status' => 'APT',
            'created_by' => $user_id
        ];

        $reference_number = uniqid();
        $transaction_log_data = [
            'user_id' => $user_id,
            'reference_number' => $reference_number,
            'razorpay_order_id' => '',
            'payment_amount' => $grand_total,
            'payment_status' => 'pending',
            'is_updated' => 0,
            'created_by' => $user_id
        ];
        foreach ($order_product as $product) {
            ProductAttribute::where('id', $product['product_attribute_id'])
                ->where('quantity', '>', 0)->decrement('quantity', $product['quantity']);
        }
        $this->razorpay = new Api($this->RAZORPAY_KEY, $this->RAZORPAY_SECRET);

        $order = $this->razorpay->order->create([
            'receipt' => $reference_number,
            'amount' => $grand_total * 100,
            'currency' => 'INR',
            'payment_capture' => 1
        ]);

        if($order['status'] == 'created'){
            if(!empty($coupon_data)){
                $is_coupon_available = OrderDiscountCoupon::where([
                    ['title',$coupon_data->title],
                    ['code',$coupon_data->code],
                    ['discount',$coupon_data->discount],
                    ['coupon_type',$coupon_data->coupon_type],
                    ['min_amount',$coupon_data->min_amount],
                ])->first();

                if(!empty($is_coupon_available)){
                    $is_coupon_available->description = $coupon_data->description;
                    $is_coupon_available->save();
                    $order_header_data['coupon_code'] = $is_coupon_available->id;
                }else{
                    $new_coupon = OrderDiscountCoupon::create([
                        'title' => $coupon_data->title,
                        'code' => $coupon_data->code,
                        'min_amount' => $coupon_data->min_amount,
                        'coupon_type' => $coupon_data->coupon_type,
                        'discount' => $coupon_data->discount,
                        'description' => $coupon_data->description,
                    ]);
                    $order_header_data['coupon_code'] = $new_coupon->id;
                }
            }

            $order_header = OrderHeader::create($order_header_data);
            if($order_header){
                $order_no = $this->generate_order_no($order_header->id);
                $user = apiUser();
                $options = [
                    'key' => $this->RAZORPAY_KEY,
                    'amount' => $order['amount'],
                    'currency' => 'INR',
                    'name' => config('app.APP_NAME') ?? 'ShopMate',
                    'image' => asset('assets/images/logo/logo-icon.png'),
                    'description' => 'RazorPay payment collection for the order no. '.$order_no,
                    'order_id' => $order['id'],
                    'prefill' => [
                        'name' => $user->first_name.' '.$user->last_name,
                        'email' => $user->email,
                        'contact' => $user->mobile_no,
                    ],
                    'theme' => [
                        'color' => '#48aaad'
                    ]
                ];

                $transaction_log_data['razorpay_order_id'] = $order['id'];
                $transaction_log_data['order_header_id'] = $order_header->id;
                $transaction_log_data['request_json'] = $options;
                $transaction_log = TransactionLog::create($transaction_log_data);
                unset($billing_address['state_id']);
                $billing_data = OrderAddress::create($billing_address);
                $order_header->billing_id = $billing_data->id;
                $order_header->shipping_id = $billing_data->id;
                $order_header->transaction_id = $transaction_log->id;
                if(!empty($shipping_id) && $billing_id != $shipping_id){
                    unset($shipping_address['state_id']);
                    $order_header->shipping_id = OrderAddress::create($shipping_address)->id;
                }
                $order_header->order_no = $order_no;
                $order_header->save();
                $order_header->order_details()->createMany($order_product);
                $order_header->order_tax()->createMany($order_tax);

                return $this->apiResponse(200,'Order placed succefully.',[
                    'order_no' => $order_header->order_no,
                    'transaction_id' => $order_header->transaction_id,
                    'options' => $options
                ]);
            }else{
                return $this->apiResponse(400,'Order not placed, please try again.');
            }
        }else{
            foreach ($order_product as $product) {
                ProductAttribute::where('id', $product['product_attribute_id'])
                    ->increment('quantity', $product['quantity']);
            }
            return $this->apiResponse(400,'Something went wrong, please try again.');
        }
    }

    function checkGST($order_tax, $gst_type, $gst_per) {
        $filtered = array_filter($order_tax, fn($tax) => $tax['gst_type'] == $gst_type && $tax['gst_per'] == $gst_per);
        $keys = array_keys($filtered);
        return !empty($keys) ? reset($keys) : -1;
    }

    function generate_order_no($id=''){
        $word = 'O';
        return $word. now()->format('Ymd') . (!empty($id)?str_pad($id, 4, '0', STR_PAD_LEFT):'');
    }

    function payment_verify(Request $request){
        $user_id = apiUser(true);
        try {
            $rules = [
                'razorpay_order_id' => 'required',
                'transaction_id' => 'required',
                'status' => 'required|in:success,failed',
            ];
            if($request->status == 'success'){
                $rules['razorpay_payment_id'] = 'required';
                $rules['razorpay_signature'] = 'required';
            }
            $validator = Validator::make(
                $request->all(),
                $rules
            );

            if($validator->fails()){
                return $this->apiResponse(400,'Validation failed.',[],$validator->errors()->first());
            }

            $transaction_log = TransactionLog::select('id','user_id','razorpay_order_id','reference_number','order_header_id','is_updated','payment_status')->where('razorpay_order_id',$request->razorpay_order_id)->where('user_id',$user_id)->find($request->transaction_id);
            if(empty($transaction_log)){
                return $this->apiResponse(400,'Transaction details not found.');
            }

            if($transaction_log->is_updated == 1){
                $order_header = OrderHeader::select('id','order_no')->where('user_id',$user_id)
                ->with(['order_details'=>function($q){
                    $q->select('id','order_header_id')->orderBy('id','desc');
                }])
                ->find($transaction_log->order_header_id);

                $order_hash = base64_encode($order_header->order_no.'-'.($order_header->order_details->first()->id??''));
                $response = [
                    'order_id'=>$order_header->id,
                    'order_no'=>$order_header->order_no,
                    'payment_id'=>$request->razorpay_payment_id,
                    'order_hash'=> $order_hash,
                ];

                return $this->apiResponse(200,'Transaction already '.$transaction_log->payment_status.'.',$response);
            }
            if($request->status == 'success'){
                $this->razorpay = new Api($this->RAZORPAY_KEY, $this->RAZORPAY_SECRET);
                $attributes = [
                    'razorpay_order_id' => $request->razorpay_order_id,
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature' => $request->razorpay_signature
                ];

                $verify = $this->razorpay->utility->verifyPaymentSignature($attributes);

                $payment = $this->razorpay->payment->fetch($request->razorpay_payment_id);
                if(empty($payment)){
                    return $this->apiResponse(400,'Transaction details not found.');
                }

                $order_header = OrderHeader::where('user_id',$user_id)
                ->with(['order_details'=>function($q){
                    $q->select('id','order_header_id')->orderBy('id','desc');
                }])->find($transaction_log->order_header_id);
                if(empty($order_header)){
                    return $this->apiResponse(400,'Order not found.');
                }

                $payment = $payment->toArray();

                $transaction_log_data = [
                    'payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature' => $request->razorpay_signature,
                    'payment_method' => $payment['method'],
                    'payment_datetime' => $payment['created_at'],
                    'response_json' => $payment,
                    'payment_status' => 'success',
                    'is_updated' => 1,
                    'updated_by' => $user_id,
                ];
                $transaction_log->update($transaction_log_data);

                $order_header->status = 'CNF';
                $order_header->updated_by = $user_id;
                $order_header->save();

                $cart = Cart::where('user_id', $user_id);
                $cart = $cart->delete();

                $order_hash = base64_encode($order_header->order_no.'-'.$order_header->order_details->first()->id);

                GenerateInvoiceJob::dispatch($order_header->id)->onQueue('invoice');

                $response = [
                    'order_id'=>$order_header->id,
                    'order_no'=>$order_header->order_no,
                    'payment_id'=>$request->razorpay_payment_id,
                    'order_hash'=> $order_hash,
                ];
                return $this->apiResponse(200,'Payment Successful.',$response);
            }else{
                $order_header = OrderHeader::where('user_id',$user_id)->find($transaction_log->order_header_id);
                if(empty($order_header)){
                    return $this->apiResponse(400,'Order not found.');
                }
                $transaction_log_data = [
                    'payment_status' => 'failed',
                    'is_updated' => 1,
                    'updated_by' => $user_id,
                ];
                $transaction_log->update($transaction_log_data);

                $order_header->status = 'FLD';
                $order_header->updated_by = $user_id;
                $order_header->save();

                $order_details = OrderDetails::where('order_header_id',$order_header->id)->orderBy('id','desc')->get(['id','product_attribute_id','quantity']);

                foreach ($order_details as $product) {
                    ProductAttribute::where('id', $product->product_attribute_id)
                        ->increment('quantity', $product->quantity);
                }

                $order_hash = base64_encode($order_header->order_no.'-'.$order_details->first()->id);

                $response = [
                    'order_id'=>$order_header->id,
                    'order_no'=>$order_header->order_no,
                    'payment_id'=>$request->razorpay_payment_id,
                    'order_hash'=> $order_hash,
                ];
                return $this->apiResponse(200,'Payment Failed.',$response);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'Payment Verification Failed','error'=>$e->getMessage()], 400);
        }
    }

    function get_coupons(){
        $data = DiscountCoupon::where('is_active',1)->where('is_public',1)
        ->where(function ($query) {
            $query->where('is_limited_time', 0)
                  ->orWhere(function ($q) {
                      $q->where('is_limited_time', 1)
                        ->whereDate('start_date', '<=', Carbon::today())
                        ->whereDate('end_date', '>=', Carbon::today());
                  });
        })->get(['id','title','description','code','is_limited_time',DB::raw('IFNULL(DATE_FORMAT(start_date,"%d-%m-%Y"),"") as start_date'),DB::raw('IFNULL(DATE_FORMAT(end_date,"%d-%m-%Y"),"") as end_date')]);

        return $this->apiResponse(200,'Discount Coupons.',$data);
    }
}
