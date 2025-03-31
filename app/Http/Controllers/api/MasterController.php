<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\CompanyDetails;
use App\Models\CompanyPolicy;
use App\Models\DiscountCoupon;
use App\Models\Pincode;
use App\Models\ProductCategory;
use App\Models\State;
use App\Models\Wishlist;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MasterController extends Controller
{
    function category_list($isResponse=true){
        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('CATEGORY_DIR'));
        $data = Category::where([
            ['parent_id',0],
            ['is_active',1],
        ])
        ->orderBy('display_order','asc')
        ->with('childs')->get(['id','parent_id','code','name','slug',DB::raw("CONCAT('" . $file_path . "', image_url) image_url"),DB::raw("CONCAT('" . $file_path . "', icon_image_url) as icon_image_url")])
        ->map(function ($category) {
            $this->addProductCountsToCategory($category);
            $category->childs = $this->removeProductIdsRecursively($category->childs);
            unset($category->product_ids);
            return $category;
        });
        if($isResponse){
            if($data->isNotEmpty()){
                return $this->apiResponse(200,'Category data found.',$data);
            }
            return $this->apiResponse(400,'Category data not found.');
        }else{
            return $data;
        }
    }

    function addProductCountsToCategory(&$category)
    {
        // Get unique product IDs for the current category
        $categoryProductIds = ProductCategory::where('category_id', $category->id)
            ->pluck('product_id')
            ->unique();

        // If the category has children, calculate unique product counts for them as well
        if (!empty($category->childs)) {
            $category->childs = $category->childs->map(function ($childCategory) {
                $this->addProductCountsToCategory($childCategory); // Recursive call
                return $childCategory;
            });

            // Merge child product IDs with the current category's product IDs
            $childProductIds = $category->childs->flatMap(function ($child) {
                return $child->product_ids ?? [];
            })->unique();

            $categoryProductIds = $categoryProductIds->merge($childProductIds)->unique();
        }

        // Attach the unique product count and product IDs to the category
        $category->product_count = $categoryProductIds->count();
        $category->product_ids = $categoryProductIds;
    }

    function removeProductIdsRecursively($children) {
        return collect($children)->map(function ($childCategory) {
            // Remove product_ids from the current child category
            unset($childCategory->product_ids);

            // If the child has its own children, recursively remove product_ids from them
            if (isset($childCategory->childs) && count($childCategory->childs) > 0) {
                $childCategory->childs = $this->removeProductIdsRecursively($childCategory->childs);
            }

            return $childCategory;
        });
    }

    function brand_model_list($id=''){
        $query = Brand::select('id','name','display_order')
        ->orderBy('name')
        ->where('is_active',1);
        if(!empty($id)){
            $query->where('id',$id);
        }
        $data = $query->with(['models'=>function($q){
            $q->where('is_active',1)->select('id','brand_id','name','is_active')->orderBy('name');
        }])->get();
        return $data;
    }

    function get_common(){
        $policy_list = CompanyPolicy::where('is_active',1)->orderBy('slug')->get(['id','slug','title']);

        $company_details = CompanyDetails::select('phone_number','email','address','map_address',DB::raw('COALESCE(facebook_link, "") as facebook_link'),DB::raw('COALESCE(twitter_link, "") as twitter_link'),DB::raw('COALESCE(linkedin_link, "") as linkedin_link'),DB::raw('COALESCE(youtube_link, "") as youtube_link'),DB::raw('COALESCE(instagram_link, "") as instagram_link'))->find(1);

        $discount_data = DiscountCoupon::where('is_active',1)->where('is_public',1)
        ->where(function ($query) {
            $query->where('is_limited_time', 0)
                  ->orWhere(function ($q) {
                      $q->where('is_limited_time', 1)
                        ->whereDate('start_date', '<=', Carbon::today())
                        ->whereDate('end_date', '>=', Carbon::today());
                  });
        })->get(['id','title']);

        $wishlist_count = 0;
        $user_id = apiUser(true);
        $cart_data = [];
        if(!empty($user_id)){
            $wishlist_count = Wishlist::where('user_id', $user_id)->count();
            $cart_data = $this->get_user_cart($user_id);
        }

        $returnData = [
            'policy_list' => $policy_list,
            'company_details' => $company_details,
            'wishlist_count' => $wishlist_count,
            'discount_data' => $discount_data,
            'category_list' => $this->category_list(false),
            'cart_data' => $cart_data
        ];

        return $this->apiResponse(200,'Common data found.',$returnData);
    }

    function get_user_cart($id){
        return Cart::where('user_id', $id)->get(['product_attribute_id as sku_id','quantity']);
    }

    function policy_details($slug){
        $policy = CompanyPolicy::where('slug',$slug)->where('is_active',1)->get(['id','slug','title','description',DB::raw('IF(updated_at != null,DATE_FORMAT(updated_at,"%d %M, %Y"),DATE_FORMAT(created_at,"%d %M, %Y")) as effective_date')]);

        if($policy->isNotEmpty()){
            return $this->apiResponse(200,'Policy details found.',$policy->first());
        }

        return $this->apiResponse(400,'Policy details not found.');
    }

    function state_list(){
        $state = State::orderBy('name','asc')->get(['id','name','code']);

        if($state->isNotEmpty()){
            return $this->apiResponse(200,'State list found.',$state);
        }

        return $this->apiResponse(400,'State list not found.');
    }

    function pincode_details(Request $request){
        $validator = Validator::make($request->all(), [
            'pincode' => 'required|between:6,6'
        ],['pincode.between'=>'Pincode length must be 6 digit.']);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->first()
            ],422);
        }
        $pincode = get_pincodes($request->pincode);

        if(!empty($pincode)){
            return $this->apiResponse(200,'Pincode details found.',$pincode);
        }

        return $this->apiResponse(400,'Pincode details not found.');
    }
}
