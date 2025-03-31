<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\ProductAttribute;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class WishlistController extends Controller
{
    function index(){
        $user_id = apiUser(true);
        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('PRODUCT_DIR'));
        $query = Wishlist::where('user_id', $user_id)->orderBy('id','desc');

        $query->with([
            'sku_data'=>function($q){
                $q->select('id','id as sku_id','product_id','product_brand_model_id','sku_code','quantity','price','is_default','is_active');
                $q->where('is_active',1);
            },
            'sku_data.product'=>function($q){
                $q->select('id','id as product_id','code','name','slug','short_description','is_new','is_feature','display_order','is_active','is_warranty')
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
            return $this->apiResponse(400,'Wishlist is empty.');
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
                'price'=>$sku_data->price ?? '',
                'quantity'=>$sku_data->quantity ?? '',
                'wishlistID'=>$item->id ?? '',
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
        return $this->apiResponse(200, 'Wishlist data.', $data);
    }

    function store(Request $request){
        $validator = Validator::make(
            $request->all(),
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

        $user_id = apiUser(true);
        $post_data = [];

        if(!ProductAttribute::where('id', $request->sku_id)->exists()){
            return $this->apiResponse(404, 'Product not found.');
        }

        if(Wishlist::where('user_id', $user_id)->where('product_attribute_id', $request->sku_id)->exists()){
            return $this->apiResponse(200, 'Product already in wishlist.');
        }

        $post_data = [
            'user_id' => $user_id,
            'product_attribute_id' => $request->sku_id,
            'created_by' => $user_id,
        ];

        if(Wishlist::create($post_data)){
            return $this->apiResponse(200, 'Product added to wishlist.');
        }else{
            return $this->apiResponse(400, 'Something went wrong, Please try again.');
        }
    }

    function delete($sku_id=''){
        $user_id = apiUser(true);
        $wishlist = Wishlist::where('user_id', $user_id);
        if($wishlist->count() == 0){
            return $this->apiResponse(400, 'Wishlist is empty.');
        }
        if(empty($sku_id)){
            $wishlist = $wishlist->delete();
            return $this->apiResponse(200, 'All products removed from wishlist.');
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
            return $this->apiResponse(422, $validator->errors()->first(),[],$validator->errors());
        }

        if(!ProductAttribute::where('id', $sku_id)->exists()){
            return $this->apiResponse(404, 'Product not found.');
        }

        $wishlist = Wishlist::where('user_id', $user_id)->where('product_attribute_id', $sku_id)->first();

        if(!empty($wishlist)){
            $wishlist->delete();
            return $this->apiResponse(200, 'Product removed from wishlist.');
        }
        return $this->apiResponse(400, 'Product not found in wishlist.');
    }
}
