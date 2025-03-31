<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\HomeSlider;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HomeController extends Controller
{
    function index(){
        $currentTime = date('Y-m-d H:i:s');
        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('HOME_SLIDER_DIR'));
        $top_slider = HomeSlider::where('scheduled_date', '<=', $currentTime)->orderBy('display_order','asc')->get(['id','alt_tag','banner_text1','banner_text2','redirect_link',DB::raw("CONCAT('" . $file_path . "', image_url) as image_url")]);

        $returnData = [
            'top_slider' => $top_slider,
            'feature_products' => $this->get_feature_products(),
            'testimonials' => $this->get_testimonials(),
        ];

        return $this->apiResponse(200,'Home data found.',$returnData);
    }

    function get_testimonials(){
        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('TESTIMONIAL_DIR'));
        $data = Testimonial::where('is_active',1)->orderBy('review_date','desc')->get(['id','customer_name','rating','description','review_date', DB::raw("IFNULL(CONCAT('" . $file_path . "', image_url),'".getNoUserURL()."') as image_url"),'alt_tag']);

        $data->each(function ($item) {
            $reviewDate = Carbon::parse($item->review_date);
            $formattedDate = $reviewDate->isToday() ? 'Today' : $reviewDate->diffForHumans();
            $item->review_date = $formattedDate;
        });
        return $data;
    }

    function get_feature_products(){
        $user_id = apiUser(true);
        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('PRODUCT_DIR'));
        $query = Product::select('id','id as product_id','code','name','slug','short_description','is_new','is_feature','display_order','is_active','is_warranty')
        ->orderBy('is_feature','desc')
        ->orderBy('is_new', 'desc')
        ->orderBy('display_order', 'asc')
        ->where('is_active',1);
        $query->with([
            'order_review' =>function($q){
                $q->select('id','user_id','product_id','product_attribute_id','rating');
            },
            'product_models'=>function($q){
                $q->orderBy('is_default','desc')
                ->where('is_active',1)
                ->select('id','id as product_brand_model_id','product_id','price','model_id','brand_id','is_active','is_default')
                ->limit(1);
                $q->whereHas('sku_list', function ($sub) {
                    $sub->where('is_active', 1);
                });
            },
            'product_models.sku_list'=>function($q){
                $q->orderBy('is_default','desc')
                ->where('is_active',1)
                ->select('id','id as sku_id','product_id','product_brand_model_id','sku_code','quantity','price','is_default','is_active','attributes')
                ->limit(1);
            },
            'product_models.sku_list.media_list'=>function($q){
                $q->select('id','id as media_attribute_id','product_id','product_brand_model_id','product_attribute_id','product_media_id','is_default')
                ->orderBy('is_default','desc')
                ->limit(1);
            },
            'product_models.sku_list.media_list.media'=>function($q) use($file_path){
                $q->select('id','id as media_id','media_type','video_url',DB::raw("CASE WHEN is_file_exists = 1 THEN CONCAT('" . $file_path . "', media_url) ELSE '" . getNoImageURL() . "' END as media_url"),'alt_tag');
            },
            'product_models.sku_list.cart'=>function($q) use($user_id){
                $q->where('user_id',$user_id??0);
                $q->select('id','id as cart_id','product_attribute_id','quantity as cart_quantity');
            },
            'product_models.sku_list.wishlist'=>function($q) use($user_id){
                $q->where('user_id',$user_id??0);
                $q->select('id','id as wishlist_id','product_attribute_id');
            },
        ]);
        $query->whereHas('product_models', function ($query) {
            $query->where('is_active', 1)->limit(1);
            $query->whereHas('sku_list', function ($sub) {
                $sub->where('is_active', 1);
            });
        });
        $query->whereHas('product_models.sku_list', function ($query) {
            $query->where('is_active', 1)->limit(1);
        });

        $data = $query->limit(10)->get();
        $data = $data->map(function ($item) {
            $product_models = $item->product_models->first();
            $sku = $product_models->sku_list->first();
            $encoded = encodeSKU($sku->sku_code ?? '');

            $averageRating = collect($item->order_review)->avg(function ($review) {
                return (float) $review['rating'];
            });
            $newReviews = [
                'average' => round($averageRating,1),
                'total' => $item->order_review->count()
            ];

            $response = [
                'product_id'=>$item->id,
                'code'=>$item->code,
                'name'=>$item->name,
                'slug'=>$item->slug.'&'.$encoded,
                'is_active'=>$item->is_active,
                'is_feature'=>$item->is_feature,
                'is_new'=>$item->is_new,
                'is_warranty'=>$item->is_warranty,
                'is_cart'=> !empty($sku->cart) ? true : false,
                'is_wishlist'=> !empty($sku->wishlist) ? true : false,
                'price'=>$sku->price ?? '',
                'quantity'=>$sku->quantity ?? '',
                'product_brand_model_id'=>$product_models->product_brand_model_id ?? '',
                'sku_id'=>$sku->sku_id ?? '',
                'sku_code'=>$sku->sku_code ?? '',
                'review' => $newReviews,
                'media_list' => !empty($sku->media_list) && count($sku->media_list)>0
                ? array_values(array_filter(array_map(fn($item) =>
                    !empty($item['media']) ? [
                        "media_attribute_id" => $item['media_attribute_id'],
                        "media_id" => $item['media']['media_id'],
                        "media_type" => $item['media']['media_type'],
                        "media_url" => $item['media']['media_url'],
                        "video_url" => $item['media']['video_url'],
                        "alt_tag" => $item['media']['alt_tag'],
                    ] : null, $sku->media_list->toArray())))
                : [get_no_image_data()]
            ];
            return $response;
        });
        return $data;
    }

    function get_latest_products(){
        $user_id = apiUser(true);
        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('PRODUCT_DIR'));
        $query = Product::select('id','id as product_id','code','name','slug','short_description','is_new','is_feature','display_order','is_active','is_warranty')
        ->orderBy('is_new', 'desc')
        ->orderBy('display_order', 'asc')
        ->where('is_active',1);
        $query->with([
            'product_models'=>function($q){
                $q->orderBy('is_default','desc')
                ->where('is_active',1)
                ->select('id','id as product_brand_model_id','product_id','price','model_id','brand_id','is_active','is_default')
                ->limit(1);
                $q->whereHas('sku_list', function ($sub) {
                    $sub->where('is_active', 1);
                });
            },
            'product_models.sku_list'=>function($q){
                $q->orderBy('is_default','desc')
                ->where('is_active',1)
                ->select('id','id as sku_id','product_id','product_brand_model_id','sku_code','quantity','price','is_default','is_active','attributes')
                ->limit(1);
            },
            'product_models.sku_list.media_list'=>function($q){
                $q->select('id','id as media_attribute_id','product_id','product_brand_model_id','product_attribute_id','product_media_id','is_default')
                ->orderBy('is_default','desc')
                ->limit(1);
            },
            'product_models.sku_list.media_list.media'=>function($q) use($file_path){
                $q->select('id','id as media_id','media_type','video_url',DB::raw("CASE WHEN is_file_exists = 1 THEN CONCAT('" . $file_path . "', media_url) ELSE '" . getNoImageURL() . "' END as media_url"),'alt_tag');
            },
            'product_models.sku_list.cart'=>function($q) use($user_id){
                $q->where('user_id',$user_id??0);
                $q->select('id','id as cart_id','product_attribute_id','quantity as cart_quantity');
            },
            'product_models.sku_list.wishlist'=>function($q) use($user_id){
                $q->where('user_id',$user_id??0);
                $q->select('id','id as wishlist_id','product_attribute_id');
            },
        ]);
        $query->whereHas('product_models', function ($query) {
            $query->where('is_active', 1)->limit(1);
            $query->whereHas('sku_list', function ($sub) {
                $sub->where('is_active', 1);
            });
        });
        $query->whereHas('product_models.sku_list', function ($query) {
            $query->where('is_active', 1)->limit(1);
        });

        $data = $query->limit(20)->get();
        $data = $data->map(function ($item) {
            $product_models = $item->product_models->first();
            $sku = $product_models->sku_list->first();
            $encoded = encodeSKU($sku->sku_code ?? '');
            $response = [
                'product_id'=>$item->id,
                'code'=>$item->code,
                'name'=>$item->name,
                'slug'=>$item->slug.'&'.$encoded,
                'is_active'=>$item->is_active,
                'is_feature'=>$item->is_feature,
                'is_new'=>$item->is_new,
                'is_warranty'=>$item->is_warranty,
                'is_cart'=> !empty($sku->cart) ? true : false,
                'is_wishlist'=> !empty($sku->wishlist) ? true : false,
                'price'=>$sku->price ?? '',
                'quantity'=>$sku->quantity ?? '',
                'product_brand_model_id'=>$product_models->product_brand_model_id ?? '',
                'sku_id'=>$sku->sku_id ?? '',
                'sku_code'=>$sku->sku_code ?? '',
                'media_list' => !empty($sku->media_list) && count($sku->media_list)>0
                ? array_values(array_filter(array_map(fn($item) =>
                    !empty($item['media']) ? [
                        "media_attribute_id" => $item['media_attribute_id'],
                        "media_id" => $item['media']['media_id'],
                        "media_type" => $item['media']['media_type'],
                        "media_url" => $item['media']['media_url'],
                        "video_url" => $item['media']['video_url'],
                        "alt_tag" => $item['media']['alt_tag'],
                    ] : null, $sku->media_list->toArray())))
                : [get_no_image_data()]
            ];
            return $response;
        });

        if($data->isEmpty()){
            return $this->apiResponse(400,'Products not found.');
        }
        return $this->apiResponse(200,'Products data found.',$data);
    }

    function testimonials(){
        $returnData = $this->get_testimonials();
        return $this->apiResponse(200,'Testimonia data.',$returnData);
    }
}
