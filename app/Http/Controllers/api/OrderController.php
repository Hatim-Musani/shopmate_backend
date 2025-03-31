<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\DiscountCoupon;
use App\Models\OrderDetails;
use App\Models\OrderHeader;
use App\Models\OrderReview;
use App\Models\OrderShipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Arr;

class OrderController extends Controller
{
    function index(Request $request){
        $user_id = apiUser(true);
        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('PRODUCT_DIR'));
        $invoice_path = getUploadLink(getConst('STORAGE_DIR') . getConst('INVOICE_DIR'));

        $query =  OrderDetails::select('id','order_header_id','product_attribute_id','quantity','price','grand_total','status')
        // ->where('order_header_id','!=',7)
            ->with([
                'order_header' => function($q) use($user_id){
                    $q->select('id','user_id','order_no',DB::raw('DATE_FORMAT(created_at,"%d %M, %Y") as order_date'),'payment_type','billing_id','shipping_id','status','transaction_id');
                    $q->where('user_id',$user_id)->where('status','!=','APT');
                },
                'order_header.invoice' => function($q) use($invoice_path){
                    $q->select('id','order_header_id','invoice_no',DB::raw('DATE_FORMAT(invoice_date,"%d %M, %Y") as invoice_date'),'payment_mode','status','status',DB::raw("CONCAT('" . $invoice_path . "', invoice_url) as invoice_url"));
                },
                'order_header.order_shipment' => function($q){
                    $q->select('id','order_header_id','airwaybill_no',DB::raw('TO_BASE64(airwaybill_no) as airwaybill_hash'),'courier','is_pickup_cancel',DB::raw('IF(is_pickup_cancel=1,"",IFNULL(DATE_FORMAT(exp_delivery,"%d-%m-%Y"),"")) as expected_delivery'),'latest_status',DB::raw('DATE_FORMAT(created_at,"%d-%m-%Y %h:%i%p") as shipment_date'));
                    $q->whereNotNull('airwaybill_no');
                },
                'order_header.order_status:status_name,status_code,status_color_code',
                'order_header.transaction'=>function($q){
                    $q->select('id','reference_number','payment_status','payment_id','payment_method',DB::raw('CASE WHEN payment_status = "success" THEN "#48aaad" WHEN payment_status = "failed" THEN "#F74040" ELSE "#FF7B0C" END AS status_color'));
                },
                'order_header.billing'=>function($q){
                    $q->select('id','first_name','last_name','address_line1','address_line2','landmark','pincode_id','postal_code','country','mobile_no')
                    ->with(['pincode:id,state_id,city_id,postofficename','pincode.state:id,name,code','pincode.city:id,name']);
                },
                'order_header.shipping'=>function($q){
                    $q->select('id','first_name','last_name','address_line1','address_line2','landmark','pincode_id','postal_code','country','mobile_no')
                    ->with(['pincode:id,state_id,city_id,postofficename','pincode.state:id,name,code','pincode.city:id,name']);
                },
                'order_review' => function($q) use($user_id){
                    $q->select('id','order_header_id','order_details_id','rating',DB::raw('DATE_FORMAT(review_date,"%d %M, %Y") as review_date'),'rating','description');
                },
                'sku'=>function($q){
                    $q->select('id','product_id','sku_code','product_brand_model_id');
                },
                'sku.model:id,product_id,brand_id,model_id',
                'sku.model.model'=>function($q){
                    $q->select('id','name');
                },
                'sku.model.brands'=>function($q){
                    $q->select('id','name');
                },
                'sku.product'=>function($q){
                    $q->select('id','code','name','slug');
                },
                'sku.media_list'=>function($q){
                    $q->select('id','id as media_attribute_id','product_id','product_brand_model_id','product_attribute_id','product_media_id','is_default')
                    ->orderBy('is_default','desc')
                    ->limit(1);
                },
                'sku.media_list.media'=>function($q) use($file_path){
                    $q->select('id','id as media_id','media_type','video_url',DB::raw("CASE WHEN is_file_exists = 1 THEN CONCAT('" . $file_path . "', media_url) ELSE '" . getNoImageURL() . "' END as media_url"),'alt_tag');
                },
            ])
            ->orderBy('id','desc')
            ->whereHas('order_header',function($q) use($user_id){
                $q->where('user_id',$user_id)->where('status','!=','APT');
            });
        $data = $query->get();

        if($data->isEmpty()){
            return $this->apiResponse(400,'No order found.');
        }

        // return $data;

        $data->each(function ($order) {
            $order_header = $order->order_header;
            $order->order_no = $order_header->order_no;
            $order_hash = base64_encode($order_header->order_no.'-'.$order->id);
            $order->order_hash = $order_hash;
            $order->order_date = $order_header->order_date;
            $order->grand_total = $order->grand_total;
            $order->payment_type = $order_header->payment_type;
            // $order->status = $order_header->status;
            if($order->status == 'cancelled' || $order->status == 'refunded'){
                $order->status_name = ucfirst($order->status);
            }else{
                $order->status_name = $order_header->order_status->status_name;
            }
            $order->status_color_code = $order_header->order_status->status_color_code;
            unset($order_header->order_status);

            if(!empty($order_header->billing)){
                $city_name = $order_header->billing->pincode->city->name;
                    if($order_header->billing->pincode->postofficename != $order_header->billing->pincode->city->name){
                        $city_name = $order_header->billing->pincode->postofficename.' - '.$order_header->billing->pincode->city->name;
                    }
                $order_header->billing->city = $city_name;
                $order_header->billing->state = $order_header->billing->pincode->state;
                $order->billing = $order_header->billing;
            }

            if(!empty($order_header->shipping)){
                $city_name = $order_header->shipping->pincode->city->name;
                    if($order_header->shipping->pincode->postofficename != $order_header->shipping->pincode->city->name){
                        $city_name = $order_header->shipping->pincode->postofficename.' - '.$order_header->shipping->pincode->city->name;
                    }
                $order_header->shipping->city = $city_name;
                $order_header->shipping->state = $order_header->shipping->pincode->state;
                $order->shipping = $order_header->shipping;
            }

            $order->transaction = $order_header->transaction??[];
            $order->invoice = $order_header->invoice??[];
            $order->shipment = $order_header->order_shipment??[];
            $order->setRelation('order_review', collect($order->order_review??[]));
            unset($order->order_header);

            $encoded = encodeSKU($order->sku->sku_code ?? '');
            $returnArray = [
                'sku_id'=> $order->sku->id,
                'sku_code'=> $order->sku->sku_code,
                'name'=> $order->sku->product->name,
                'model'=> $order->sku->model->model->name??'',
                'brands'=> $order->sku->model->brands->name??'',
                'slug'=>$order->sku->product->slug.'&'.$encoded,
                'media_list' => []
            ];

            if(!empty($order->sku->media_list) && count($order->sku->media_list)>0){
                $media_list = $order->sku->media_list->first();
                $returnArray['media_list'][] = [
                    "media_attribute_id" => $media_list->media_attribute_id,
                    "media_id" => $media_list->media->media_id,
                    "media_type" => $media_list->media->media_type,
                    "media_url" => $media_list->media->media_url,
                    "video_url" => $media_list->media->video_url,
                    "alt_tag" => $media_list->media->alt_tag,
                ];
            }else{
                $returnArray['media_list'][] = get_no_image_data();
            }
            $order->setRelation('details', collect($returnArray));
            unset($order->sku);
        });

        $returnData = [
            'records' => $data,
        ];
        return $this->apiResponse(200,'Order data found.',$returnData);
    }

    function details(Request $request){
        if(empty($request->order_hash)){
            return $this->apiResponse(400,'invalid inputs.');
        }

        $user_id = apiUser(true);
        $decoded_hash = explode('-',base64_decode($request->order_hash));
        if(count($decoded_hash) != 2){
            return $this->apiResponse(404,'Order not found.');
        }
        $order_no = $decoded_hash[0];
        $order_details_id = $decoded_hash[1];

        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('PRODUCT_DIR'));

        $invoice_path = getUploadLink(getConst('STORAGE_DIR') . getConst('INVOICE_DIR'));

        $query =  OrderDetails::select('id','order_header_id','product_attribute_id','quantity','price','total_discount','sub_total',DB::raw('IFNULL(cgst_per,0) as cgst_per'),DB::raw('IFNULL(sgst_per,0) as sgst_per'),DB::raw('IFNULL(igst_per,0) as igst_per'),DB::raw('IFNULL(cgst_amount,0) as cgst_amount'),DB::raw('IFNULL(sgst_amount,0) as sgst_amount'),DB::raw('IFNULL(igst_amount,0) as igst_amount'),'grand_total','status')
            ->with([
                'order_header' => function($q) use($user_id,$order_no){
                    $q->select('id','user_id','order_no',DB::raw('DATE_FORMAT(created_at,"%d %M, %Y") as order_date'),'sub_total','tax_amount','delivery_charge','discount_amount','grand_total','payment_type','billing_id','shipping_id','status','transaction_id','coupon_code');
                    $q->where('user_id',$user_id)->where('status','!=','APT')->where('order_no',$order_no);
                },
                'order_header.coupon_data' => function($q){
                    $q->select('id','title','description','code');
                },
                'order_header.invoice' => function($q) use($invoice_path){
                    $q->select('id','order_header_id','invoice_no',DB::raw('DATE_FORMAT(invoice_date,"%d %M, %Y") as invoice_date'),'payment_mode','status','status',DB::raw("CONCAT('" . $invoice_path . "', invoice_url) as invoice_url"));
                },
                'order_header.order_shipment' => function($q){
                    $q->select('id','order_header_id','airwaybill_no',DB::raw('TO_BASE64(airwaybill_no) as airwaybill_hash'),'courier','is_pickup_cancel',DB::raw('IF(is_pickup_cancel=1,"",IFNULL(DATE_FORMAT(exp_delivery,"%d-%m-%Y"),"")) as expected_delivery'),'latest_status',DB::raw('DATE_FORMAT(created_at,"%d-%m-%Y %h:%i%p") as shipment_date'));
                    $q->whereNotNull('airwaybill_no');
                },
                'order_header.order_status:status_name,status_code,status_color_code',
                'order_header.transaction'=>function($q){
                    $q->select('id','reference_number','payment_status','payment_id','payment_method',DB::raw('CASE WHEN payment_status = "success" THEN "#48aaad" WHEN payment_status = "failed" THEN "#F74040" ELSE "#FF7B0C" END AS status_color'));
                },
                'order_header.billing'=>function($q){
                    $q->select('id','first_name','last_name','address_line1','address_line2','landmark','pincode_id','postal_code','country','mobile_no')
                    ->with(['pincode:id,state_id,city_id,postofficename','pincode.state:id,name,code','pincode.city:id,name']);
                },
                'order_header.shipping'=>function($q){
                    $q->select('id','first_name','last_name','address_line1','address_line2','landmark','pincode_id','postal_code','country','mobile_no')
                    ->with(['pincode:id,state_id,city_id,postofficename','pincode.state:id,name,code','pincode.city:id,name']);
                },
                'order_review' => function($q){
                    $q->select('id','order_header_id','order_details_id','rating',DB::raw('DATE_FORMAT(review_date,"%d %M, %Y") as review_date'),'rating','description');
                },
                'sku'=>function($q){
                    $q->select('id','product_id','sku_code','product_brand_model_id');
                },
                'sku.model:id,product_id,brand_id,model_id',
                'sku.model.model'=>function($q){
                    $q->select('id','name');
                },
                'sku.model.brands'=>function($q){
                    $q->select('id','name');
                },
                'sku.product'=>function($q){
                    $q->select('id','code','name','slug');
                },
                'sku.media_list'=>function($q){
                    $q->select('id','id as media_attribute_id','product_id','product_brand_model_id','product_attribute_id','product_media_id','is_default')
                    ->orderBy('is_default','desc')
                    ->limit(1);
                },
                'sku.media_list.media'=>function($q) use($file_path){
                    $q->select('id','id as media_id','media_type','video_url',DB::raw("CASE WHEN is_file_exists = 1 THEN CONCAT('" . $file_path . "', media_url) ELSE '" . getNoImageURL() . "' END as media_url"),'alt_tag');
                },
                'order_header.details'=>function($q) use($order_details_id,$file_path){
                    $q->where('id', '!=',$order_details_id);
                    $q->with([
                        'sku'=>function($q){
                            $q->select('id','product_id','sku_code','product_brand_model_id');
                        },
                        'sku.model:id,product_id,brand_id,model_id',
                        'sku.model.model'=>function($q){
                            $q->select('id','name');
                        },
                        'sku.model.brands'=>function($q){
                            $q->select('id','name');
                        },
                        'sku.product'=>function($q){
                            $q->select('id','code','name','slug');
                        },
                        'sku.media_list'=>function($q){
                            $q->select('id','id as media_attribute_id','product_id','product_brand_model_id','product_attribute_id','product_media_id','is_default')
                            ->orderBy('is_default','desc')
                            ->limit(1);
                        },
                        'sku.media_list.media'=>function($q) use($file_path){
                            $q->select('id','id as media_id','media_type','video_url',DB::raw("CASE WHEN is_file_exists = 1 THEN CONCAT('" . $file_path . "', media_url) ELSE '" . getNoImageURL() . "' END as media_url"),'alt_tag');
                        }
                    ]);
                }
            ])
            ->orderBy('id','desc')
            ->whereHas('order_header',function($q) use($user_id,$order_no){
                $q->where('user_id',$user_id)->where('status','!=','APT')->where('order_no',$order_no);
            });
        $data = $query->find($order_details_id);

        if(empty($data)){
            return $this->apiResponse(404,'Order not found.');
        }

        $order_header = $data->order_header;
        $order_hash = base64_encode($order_header->order_no.'-'.$data->id);
        $returnData = [
            "id" => $data->id,
            "user_id" => $order_header->user_id,
            "order_no" => $order_header->order_no,
            "order_hash" => $order_hash,
            "order_date" => $order_header->order_date,
            "sub_total" => $data->sub_total,
            "tax_amount" => format_value(floatval($data->cgst_amount) + floatval($data->sgst_amount) + floatval($data->igst_amount)),
            "delivery_charge" => 0,
            "discount_amount"=> format_value(floatval($data->total_discount)),
            "coupon_data" => $order_header->coupon_data??[],
            "grand_total"=> format_value($data->grand_total),
            "payment_type"=> $order_header->payment_type,
            "status"=> $order_header->status,
        ];

        $returnData['order_summary'] = [
            'sub_total'=>$order_header->sub_total,
            'tax_amount'=>$order_header->tax_amount,
            'delivery_charge'=>$order_header->delivery_charge,
            'discount_amount'=>$order_header->discount_amount,
            'grand_total'=>$order_header->grand_total
        ];

        if(!empty($order_header->billing)){
            $city_name = $order_header->billing->pincode->city->name;
                if($order_header->billing->pincode->postofficename != $order_header->billing->pincode->city->name){
                    $city_name = $order_header->billing->pincode->postofficename.' - '.$order_header->billing->pincode->city->name;
                }
            $order_header->billing->city = $city_name;
            $order_header->billing->state = $order_header->billing->pincode->state;
            unset($order_header->billing->pincode);
        }

        if(!empty($order_header->shipping)){
            $city_name = $order_header->shipping->pincode->city->name;
                if($order_header->shipping->pincode->postofficename != $order_header->shipping->pincode->city->name){
                    $city_name = $order_header->shipping->pincode->postofficename.' - '.$order_header->shipping->pincode->city->name;
                }
            $order_header->shipping->city = $city_name;
            $order_header->shipping->state = $order_header->shipping->pincode->state;
            unset($order_header->shipping->pincode);
        }

        $encoded = encodeSKU($data->sku->sku_code ?? '');
        $newDetails = [
            'sku_id'=> $data->sku->id,
            'sku_code'=> $data->sku->sku_code,
            'name'=> $data->sku->product->name,
            'slug'=>$data->sku->product->slug.'&'.$encoded,
            'price'=> $data->price,
            'quantity'=> $data->quantity,
            'model'=> $data->sku->model->model->name??'',
            'brands'=> $data->sku->model->brands->name??'',
            'media_list' => []
        ];

        if(!empty($data->sku->media_list) && count($data->sku->media_list)>0){
            $media_list = $data->sku->media_list->first();
            $newDetails['media_list'][] = [
                "media_attribute_id" => $media_list->media_attribute_id,
                "media_id" => $media_list->media->media_id,
                "media_type" => $media_list->media->media_type,
                "media_url" => $media_list->media->media_url,
                "video_url" => $media_list->media->video_url,
                "alt_tag" => $media_list->media->alt_tag,
            ];
        }else{
            $newDetails['media_list'][] = get_no_image_data();
        }

        if($data->status == 'cancelled' || $data->status == 'refunded'){
            $returnData['order_status'] = [
                "status_name" => ucfirst($data->status),
                "status_code" => "",
                "status_color_code" => $data->order_header->order_status->status_color_code
            ];
        }else{
            $returnData['order_status'] = $data->order_header->order_status;
        }

        $returnData['transaction']= $data->order_header->transaction;
        $returnData['invoice']= $data->order_header->invoice??[];
        $returnData['shipment']= $data->order_header->order_shipment??[];
        $returnData['billing']= $data->order_header->billing;
        $returnData['shipping']= $data->order_header->shipping;
        $returnData['details']= collect($newDetails);
        $returnData['order_review']= $data->order_review ??[];

        $otherProduct = $order_header->details->map(function ($item) use($order_header){
            $encoded = encodeSKU($item->sku->sku_code ?? '');
            $order_hash = base64_encode($order_header->order_no.'-'.$item->id);
            $returnArray = [
                'sku_id'=> $item->sku->id,
                'order_hash' => $order_hash,
                'sku_code'=> $item->sku->sku_code,
                'name'=> $item->sku->product->name,
                'slug'=>$item->sku->product->slug.'&'.$encoded,
                'price'=> $item->price,
                'quantity'=> $item->quantity,
                'model'=> $item->sku->model->model->name??'',
                'brands'=> $item->sku->model->brands->name??'',
                'media_list' => []
            ];

            if(!empty($item->sku->media_list) && count($item->sku->media_list)>0){
                $media_list = $item->sku->media_list->first();
                $returnArray['media_list'][] = [
                    "media_attribute_id" => $media_list->media_attribute_id,
                    "media_id" => $media_list->media->media_id,
                    "media_type" => $media_list->media->media_type,
                    "media_url" => $media_list->media->media_url,
                    "video_url" => $media_list->media->video_url,
                    "alt_tag" => $media_list->media->alt_tag,
                ];
            }else{
                $returnArray['media_list'][] = get_no_image_data();
            }
            return $returnArray;
        });
        $returnData['other_product'] = collect($otherProduct);

        return $this->apiResponse(200,'Order data found.',$returnData);
    }

    function save_review(Request $request){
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
            [
                'order_hash' => 'required',
                'rating' => 'required|in:1,1.5,2,2.5,3,3.5,4,4.5,5',
                'description' => 'required',
            ],
            [
                'rating.in' => 'Invalid rating.'
            ]
        );

        if($validator->fails()){
            return $this->apiResponse(400,'Validation failed.',[],$validator->errors()->first());
        }

        $user_id = apiUser(true);

        $decoded_hash = explode('-',base64_decode($request->order_hash));
        if(count($decoded_hash) != 2){
            return $this->apiResponse(404,'Order not found.');
        }
        $order_no = $decoded_hash[0];
        $order_details_id = $decoded_hash[1];

        $query =  OrderDetails::select('id','order_header_id','product_id','product_attribute_id')
        ->with([
            'order_header' => function($q) use($user_id,$order_no){
                $q->select('id','user_id');
                $q->where('user_id',$user_id)->where('order_no',$order_no);
            },
            'order_review' => function($q) use($user_id,$order_details_id){
                $q->select('id','order_header_id','order_details_id');
                $q->where('user_id',$user_id);
            },
        ])->whereHas('order_header',function($q) use($user_id,$order_no){
            $q->where('user_id',$user_id)->where('order_no',$order_no);
        });
        $order = $query->find($order_details_id);

        if(empty($order)){
            return $this->apiResponse(404,'Order not found.');
        }

        $post_data = [
            'user_id' => $order->order_header->user_id,
            'order_header_id' => $order->order_header->id,
            'order_details_id' => $order->id,
            'product_id' => $order->product_id,
            'product_attribute_id' => $order->product_attribute_id,
            'rating' => $request->rating,
            'review_date' => date('Y-m-d'),
            'description' => $request->description,
            'created_by' => $user_id
        ];

        if(!empty($order->order_review)){
            $affectedRow = OrderReview::find($order->order_review->id)->update($post_data);
            if ($affectedRow) {
                return $this->apiResponse(200,'Review details updated successfully.');
            } else {
                return $this->apiResponse(400,'Review details not updated successfully.');
            }
        }else{
            $affectedRow = OrderReview::create($post_data);
            if($affectedRow){
                return $this->apiResponse(200,'Review submitted successfully.');
            } else {
                return $this->apiResponse(400,'Review not submitted successfully.');
            }
        }
    }

    function track_order(Request $request){
        $validator = Validator::make(
            $request->all(),
            [
                'airwaybill_hash' => 'required'
            ]
        );

        if($validator->fails()){
            return $this->apiResponse(400,'Validation failed.',[],$validator->errors()->first());
        }

        $user_id = apiUser(true);

        $decoded_hash = base64_decode($request->airwaybill_hash);

        $order_shipment = OrderShipment::select('id','order_header_id','airwaybill_no',DB::raw('TO_BASE64(airwaybill_no) as airwaybill_hash'),'courier','is_pickup_cancel',DB::raw('IF(is_pickup_cancel=1,"",IFNULL(DATE_FORMAT(exp_delivery,"%d-%m-%Y"),"")) as expected_delivery'),'latest_status',DB::raw('DATE_FORMAT(created_at,"%d-%m-%Y %h:%i%p") as shipment_date'))
        ->whereNotNull('airwaybill_no')
        ->where('airwaybill_no',$decoded_hash)
        ->with(['order_header'=>function($q){
            $q->select('id','order_no',DB::raw('DATE_FORMAT(created_at,"%d %M, %Y") as order_date'),'status');
        },
        'order_header.order_status:status_name,status_code,status_color_code'])
        ->first();

        if(empty($order_shipment)){
            return $this->apiResponse(404,'Order tracking not available.');
        }

        if(empty($order_shipment->order_header)){
            return $this->apiResponse(404,'Order not found.');
        }

        if(!empty($order_shipment->airwaybill_no)){
            $vendor_data = track_shipment($order_shipment->airwaybill_no);
            if($vendor_data['success']){
                $tracking_history = array_reverse($vendor_data['data']['tracking_history']);
                $order_shipment->latest_status = $vendor_data['data']['latest_status'];
                $order_shipment->exp_delivery = $vendor_data['data']['exp_delivery'];
                $order_shipment->save();

                $order_data = [
                    "order_no" => $order_shipment->order_header->order_no,
                    "order_date" => $order_shipment->order_header->order_date,
                    "status" => $order_shipment->order_header->order_status->status_name,
                    "status_code" => $order_shipment->order_header->order_status->status_code,
                    "status_color_code" => $order_shipment->order_header->order_status->status_color_code
                ];

                foreach ($tracking_history as &$item) {
                    $item['status'] = strtoupper($item['lsp_status']);
                    unset($item['lsp_status']);
                    $item['updated_at'] = getFormattedDate($item['updated_at'],false);
                    $item['updated_text'] = getFormattedDate($item['updated_at']);
                }
                $order_shipment->order_data = $order_data;
                $order_shipment->history = $tracking_history;
                unset($order_shipment->order_header);
                unset($order_shipment->updated_at);
                return $this->apiResponse(200,'Order tracking history found.',$order_shipment);
            }else{
                return $this->apiResponse(400,$vendor_data['error']);
            }
        }else{
            return $this->apiResponse(400,'Airwaybill number not found.');
        }
    }
}
