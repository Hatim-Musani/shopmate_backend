<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CommonSetting;
use App\Models\ProductAttribute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    function index(){
        $user_id = apiUser(true);
        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('PRODUCT_DIR'));
        $query = Cart::where('user_id', $user_id)->orderBy('id','desc');
        $query->with([
            'sku_data'=>function($q){
                $q->select('id','id as sku_id','product_id','product_brand_model_id','sku_code','quantity','price','is_default','is_active');
                $q->where('is_active',1);
            },
            'sku_data.product'=>function($q){
                $q->select('id','id as product_id','code','name','slug','short_description','is_new','is_feature','display_order','is_active','is_warranty','gst_per')
                ->orderBy('display_order')
                ->where('is_active',1);
            },
            'sku_data.model'=>function($q){
                $q->orderBy('is_default','desc')
                ->where('is_active',1)
                ->orWhere('is_default',1)
                ->select('id','id as product_brand_model_id','product_id','price','model_id','brand_id','is_active','is_default');
            },
            'sku_data.model.model'=>function($q){
                $q->select('id','name');
            },
            'sku_data.model.brands'=>function($q){
                $q->select('id','name');
            },
            'sku_data.media_list'=>function($q){
                $q->select('id','id as media_attribute_id','product_id','product_brand_model_id','product_attribute_id','product_media_id','is_default')
			    ->orderBy('is_default','desc')
                ->limit(1);
            },
            'sku_data.media_list.media'=>function($q) use($file_path){
                $q->select('id','id as media_id','media_type','video_url',DB::raw("CASE WHEN is_file_exists = 1 THEN CONCAT('" . $file_path . "', media_url) ELSE '" . getNoImageURL() . "' END as media_url"),'alt_tag');
            }
        ]);

        $query->whereHas('sku_data', function ($query) {
            $query->where('is_active',1);
        });

        $query->whereHas('sku_data.product', function ($query) {
            $query->where('is_active',1);
        });

        $query->whereHas('sku_data.model',function($q){
            $q->orderBy('is_default','desc')
            ->where('is_active',1);
        });

        $data = $query->get();
        if($data->isEmpty()){
            return $this->apiResponse(400,'Cart is empty.');
        }

        $data = $data->map(function ($item) {
            $sku_data = $item->sku_data;
            $product_models = $sku_data->model;
            $product = $sku_data->product;
            $encoded = encodeSKU($sku_data->sku_code ?? '');
            $response = [
                'product_id'=>$product->id,
                'code'=>$product->code,
                'name'=>$product->name,
                'slug'=>$product->slug.'&'.$encoded,
                'short_description'=>$product->short_description,
                'is_active'=>$product->is_active,
                'is_feature'=>$product->is_feature,
                'is_new'=>$product->is_new,
                'is_warranty'=>$product->is_warranty,
                'gst_per'=>$product->gst_per,
                'price'=>$sku_data->price ?? '',
                'quantity'=>$sku_data->quantity ?? '',
                'cart_id'=>$item->id ?? '',
                'cart_quantity'=>$item->quantity ?? '',
                'product_brand_model_id'=>$product_models->product_brand_model_id ?? '',
                'brands'=>$product_models->brands ?? [],
                'model'=>$product_models->model ?? [],
                'sku_id'=>$sku_data->sku_id ?? '',
                'sku_code'=>$sku_data->sku_code ?? '',
                'media_list' => !empty($sku_data->media_list) && count($sku_data->media_list)>0
                ? array_values(array_filter(array_map(fn($item) =>
                    !empty($item['media']) ? [
                        "media_attribute_id" => $item['media_attribute_id'],
                        "media_id" => $item['media']['media_id'],
                        "media_type" => $item['media']['media_type'],
                        "media_url" => $item['media']['media_url'],
                        "video_url" => $item['media']['video_url'],
                        "alt_tag" => $item['media']['alt_tag'],
                    ] : null, $sku_data->media_list->toArray())))
                : [get_no_image_data()]
            ];
            return $response;
        });

        $extraData = ['calculation' => $this->get_cart_calculation($data)];

        return $this->apiResponse(200,'Cart data found.',$data,[],$extraData);
    }

    function only_cart(Request $request){
        $validator = Validator::make(
            $request->all(),
            [
                '*.sku_id'   => 'required|integer',
                '*.quantity' => 'required|integer|min:1',
            ],
            [
                '*.sku_id.required' => 'SKU is required',
                '*.sku_id.integer' => 'SKU must be numeric',
                '*.quantity.required' => 'Quantity is required',
                '*.quantity.integer' => 'Quantity must be numeric',
                '*.quantity.min' => 'Quantity must be one or more',
            ]
        );
        if($validator->fails()){
            return $this->apiResponse(422, $validator->errors()->first(),[],$validator->errors());
        }

        $skuIds = collect($request)->pluck('sku_id')->unique()->values();

        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('PRODUCT_DIR'));

        $query = ProductAttribute::select('id','id as sku_id','product_id','product_brand_model_id','sku_code','quantity','price','is_default','is_active');
        $query->where('is_active',1);
        $query->whereIn('id',$skuIds);
        $query->with([
            'product'=>function($q){
                $q->select('id','id as product_id','code','name','slug','short_description','is_new','is_feature','display_order','is_active','is_warranty','gst_per')
                ->orderBy('display_order')
                ->where('is_active',1);
            },
            'model'=>function($q) use($request){
                $q->orderBy('is_default','desc')
                ->where('is_active',1)
                ->orWhere('is_default',1)
                ->select('id','id as product_brand_model_id','product_id','price','model_id','brand_id','is_active','is_default');
            },
            'model.model'=>function($q){
                $q->select('id','name');
            },
            'model.brands'=>function($q){
                $q->select('id','name');
            },
            'media_list'=>function($q){
                $q->select('id','id as media_attribute_id','product_id','product_brand_model_id','product_attribute_id','product_media_id','is_default')
			    ->orderBy('is_default','desc')
                ->limit(1);
            },
            'media_list.media'=>function($q) use($file_path){
                $q->select('id','id as media_id','media_type','video_url',DB::raw("CASE WHEN is_file_exists = 1 THEN CONCAT('" . $file_path . "', media_url) ELSE '" . getNoImageURL() . "' END as media_url"),'alt_tag');
            }
        ]);

        $query->whereHas('product', function ($query) {
            $query->where('is_active',1);
        });

        $query->whereHas('model',function($q){
            $q->orderBy('is_default','desc')
            ->where('is_active',1);
        });

        $data = $query->get();

        if($data->isEmpty()){
            return $this->apiResponse(400,'Product data not found.');
        }
        $data = $query->get()->map(function ($item) use ($request) {
            $cartItem = collect($request)->firstWhere('sku_id', $item->sku_id);
            $item->cart_quantity = $cartItem['quantity'] ?? 0;
            return $item;
        });

        $data  = arrangeCartList($data);

        $extraData = ['calculation' => $this->get_cart_calculation($data)];

        return $this->apiResponse(200,'Product data found.',$data,[],$extraData);
    }

    function store(Request $request){
        $validator = Validator::make(
            $request->all(),
            [
                '*.sku_id'   => 'required|integer',
                '*.quantity' => 'required|integer|min:1',
            ],
            [
                '*.sku_id.required' => 'SKU is required',
                '*.sku_id.integer' => 'SKU must be numeric',
                '*.quantity.required' => 'Quantity is required',
                '*.quantity.integer' => 'Quantity must be numeric',
                '*.quantity.min' => 'Quantity must be one or more',
            ]
        );
        if($validator->fails()){
            return $this->apiResponse(422, $validator->errors()->first(),[],$validator->errors());
        }

        //validation for cart
        $message = 'Cart details updated successfully.';
        $isValid = true;
        $allData = $request->all();
        foreach ($allData as $key => $value) {
            $sku = ProductAttribute::where('is_active',1)->with([
                'product'=>function($q){
                    $q->select('id','name','code')->where('is_active',1);
                }
            ])->whereHas('product', function ($query) {
                $query->where('is_active',1);
            })
            ->find($value['sku_id'],['id','product_id','sku_code','quantity','price']);

            if(empty($sku)){
                return $this->apiResponse(404, 'Product not found.');
            }
            if($sku->quantity == 0){
                $allData[$key]['quantity'] = 0;
                $message = $sku->sku_code.' - '.$sku->product->name.' is out of stock.';
                $isValid = false;
            }
            else if($value['quantity']>$sku->quantity){
                $allData[$key]['quantity'] = $sku->quantity;
                $message = 'Only '.$sku->quantity.' quantity available for '.$sku->product->name;
                $isValid = false;
            }
        }

        $post_data = [];
        $user_id = apiUser(true);
        $affectedRows = 0;
        foreach ($allData as $item) {
            $cart = Cart::where('user_id', $user_id)->where('product_attribute_id', $item['sku_id'])->first();
            if($cart){
                if($cart->quantity != $item['quantity']){
                    $post_data = [
                        'quantity' => $item['quantity'],
                        'updated_by' => $user_id,
                    ];
                    $cart->update($post_data);
                }
                $affectedRows++;
            }else{
                $post_data = [
                    'user_id' => $user_id,
                    'product_attribute_id' => $item['sku_id'],
                    'quantity' => $item['quantity'],
                    'created_by' => $user_id,
                ];
                if(Cart::create($post_data)){
                    $affectedRows++;
                }
            }
        }
        if($affectedRows>0){
            return $this->apiResponse(200, $message,['data'=>$allData,'isValid'=>$isValid]);
        }else{
            return $this->apiResponse(500, 'Something went wrong, Please try again.');
        }
    }

    function delete($sku_id=''){
        $user_id = apiUser(true);
        $cart = Cart::where('user_id', $user_id);
        if($cart->count() == 0){
            return $this->apiResponse(400, 'cart is empty.');
        }
        if(empty($sku_id)){
            $cart = $cart->delete();
            return $this->apiResponse(200, 'All products removed from cart.');
        }
        $validator = Validator::make(
            ['sku_id' => $sku_id],
            [
                'sku_id'   => 'required|integer',
            ],
            [
                'sku_id.required' => 'Product is required',
            ]
        );
        if($validator->fails()){
            return $this->apiResponse(400, $validator->errors()->first(),[],$validator->errors());
        }

        if(!ProductAttribute::where('id', $sku_id)->exists()){
            return $this->apiResponse(404, 'Product not found.');
        }

        $cart = Cart::where('user_id', $user_id)->where('product_attribute_id', $sku_id)->first();

        if(!empty($cart)){
            $cart->delete();
            return $this->apiResponse(200, 'Product removed from cart.');
        }
        return $this->apiResponse(400, 'Product not found in cart.');
    }

    function get_cart_calculation($data){
        $setting = CommonSetting::select('delivery_charges','gst_per')->first();
        $sub_total = 0;
        $tax_amount = 0;
        foreach ($data as $item) {
            $total = (float)$item['price'] * (int)$item['cart_quantity'];
            $sub_total += $total;
            $gst_per = !empty($item['gst_per'])?$item['gst_per']:$setting->gst_per;
            // $tax_amount += round_value($total * ($gst_per / 100));
        }


        $discount = 0;
        $delivery_charge = $setting->delivery_charges;
        $grand_total = ceil($sub_total + $delivery_charge + $tax_amount);
        // $tax = [
        //     [
        //         'gst_type'=> 'IGST',
        //         'gst_amount'=> format_value($tax_amount),
        //     ]
        // ];
        $calculation = [
            'total_products' => count($data),
            'sub_total' => format_value($sub_total),
            'discount' => format_value($discount),
            'delivery_charge' => format_value($delivery_charge),
            // 'tax' => $tax,
            'grand_total' => format_value($grand_total),
        ];

        return $calculation;
    }
}
