<?php

use App\Models\CommonSetting;
use App\Models\DiscountCoupon;
use App\Models\Pincode;
use App\Models\SMSTemplate;
use App\Models\User;
use App\Models\UserSMSLog;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Facades\Image;

if (!function_exists('getUserInfo')) {
    function getUserInfo()
    {
        if (Auth::check()) {
            $user = User::with('role:name,id')->find(Auth::id(),['first_name','last_name','role_id']);
            return [
                'username' => $user->first_name.' '.$user->last_name,
                'role' => $user->role->name,
                'role_id' => $user->role->id,
            ];
        }
        return [
            'username' => 'Guest',
            'role' => 'Guest',
            'role_id' => 0,
        ];
    }
}

if (!function_exists('getConst')) {
    function getConst($name){
        return config('constants.'.$name);
    }
}

if (!function_exists('getUploadLink')) {
    function getUploadLink($path){
        return rtrim(asset($path), '/') . '/';
    }
}

if (!function_exists('getPublicPath')) {
    function getPublicPath($path){
        return storage_path('app/public/' . $path);
    }
}

if (!function_exists('convertAmountToWord')) {
    function convertAmountToWord($amount){
        $formatter = new \NumberFormatter('en', \NumberFormatter::SPELLOUT);

            // Format the number
        $formatted = $formatter->format($amount);

        return ucfirst($formatted) . ' only';
    }
}

if (!function_exists('uploadFile')) {
    function uploadFile($new_file, $upload_path, $old_file = ''){
        try {
            if ($old_file && Storage::disk('public')->exists($upload_path.$old_file)) {
                Storage::disk('public')->delete($upload_path.$old_file);
            }
            if($new_file){
                if (!$new_file->isValid()) {
                    throw new HttpResponseException(
                        response()->json([
                            'success' => 'error',
                            'message' => 'Invalid file upload.',
                        ], 400)
                    );
                }
                $manager = new ImageManager(new Driver());

                // Load and process the image
                $image = $manager->read($new_file->getRealPath());
                $encoded = $image->toPng();

                // Generate a unique filename
                $filename = Str::random(8).time() . '.jpeg';

                // Save the compressed image to the specified path
                $path = $upload_path . $filename;
                Storage::disk('public')->put($path, $encoded);

                return $filename; // Return the filename
            }
        } catch (Exception $e) {
            throw new HttpResponseException(
                response()->json([
                    'success' => 'error',
                    'message' => 'Image upload failed. Please try again.'
                ], 500)
            );
        }
    }
}

if (!function_exists('createDirectory')) {
    function createDirectory($path){
        if (!Storage::disk('public')->exists($path)) {
            Storage::disk('public')->makeDirectory($path);
        }
        return true;
    }
}

if (!function_exists('deleteFile')) {
    function deleteFile($file_name, $upload_path){
        if ($file_name && Storage::disk('public')->exists($upload_path.$file_name)) {
            Storage::disk('public')->delete($upload_path.$file_name);
        }
        return true;
    }
}


if (!function_exists('INR')) {
    function INR(){
        return '<i class="fa-solid fa-indian-rupee-sign" style="font-size:12px"></i>';
    }
}

if (!function_exists('apiUser')) {
    function apiUser($isId =false){
        if(!empty($isId)){
            return Auth::guard('sanctum')->id();
        }
        return Auth::guard('sanctum')->user();
    }
}

if (!function_exists('getUserRole')) {
    function getUserRole(){
        return Auth::guard('sanctum')->user()->role_id;
    }
}

if (!function_exists('getNotificationTokens')) {
    function getNotificationTokens(){
        $user = User::select('id','first_name','notification_token')->whereIn('role_id', [3,4])
        ->whereNotNull('notification_token')->get();
        $tokens = array();
        foreach ($user as $key => $value) {
            $tokens[] = $value->notification_token;
        }
        return $tokens;
    }
}

if (!function_exists('one_signal_notification')) {
    function one_signal_notification($playerId,$title,$message='',$image_url='',$additionalData=''){
        $client = new Client();
        $url = "https://onesignal.com/api/v1/notifications";

        try {
            $response = $client->post($url, [
                'headers' => [
                    'Authorization' => 'Basic '.config('app.ONESIGNAL_REST_KEY'),
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'app_id' => config('app.ONESIGNAL_APP_ID'),
                    'include_player_ids' => is_array($playerId)?$playerId:[$playerId],
                    'contents' => ['en' => $message],
                    'headings' => ['en' => $title],
                    'big_picture' => $image_url,
                    'data' => $additionalData
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            return $result;
        } catch (Exception $e) {
            throw new HttpResponseException(
                response()->json(['success' => false, 'error' => $e->getMessage()], 500)
            );
        }
    }
}


if (!function_exists('sendSMSMessage')) {
    function sendSMSMessage($sms_type,$mobile_number,$otp=''){
        $common_setting = CommonSetting::find(1);
        // $sms_template = SMSTemplate::where('template_type',$sms_type)->first();

        if(empty($common_setting)){
            return false;
        }
        $client = new Client();

        $base_url = $common_setting->sms_url;
        $sms_api_key = $common_setting->sms_api_key;
        $sms_host = $common_setting->sms_client_id;

        // $message = $sms_template->template_body;
        // $is_unicode = $sms_template->is_unicode?'true':'false';
        // $is_flash = $sms_template->is_flash?'true':'false';

        // $message = str_replace('$otp', $otp, $message);

        $headers = [
            'Content-Type' => 'application/json',
            'x-rapidapi-host' => $sms_host,
            'x-rapidapi-key' => $sms_api_key
        ];

        try {
            $is_testing_sms = config('app.IS_TESTING_SMS');
            if($is_testing_sms){
                $sms_body = $otp." is your verification code. Dont't share.";
                $result = ['status'=> 'success'];
            }else{
                if (!str_starts_with($mobile_number, '+91')) {
                    $mobileNumber = '+91 ' . ltrim($mobile_number, '+');
                }
                $response = $client->post($base_url, [
                    'headers' => $headers,
                    'json' => [
                        'target' => $mobileNumber
                    ]
                ]);

                $result = json_decode($response->getBody()->getContents(), true);
                $sms_body = $result['message'];
                $otp = $result['verify_code'];
            }

            $post_data = [
                'mobile_no' => $mobile_number,
                'otp' => $otp,
                'sms_url' => $base_url,
                'sms_body' => $sms_body,
            ];

            if($result['status'] == 'success'){
                $post_data['status'] = 'success';
            }else{
                $post_data['status'] = 'failed';
            }
            $sms_log = UserSMSLog::create($post_data);
            return $sms_log;
        } catch (Exception $e) {
            throw new HttpResponseException(
                response()->json(['success' => false, 'error' => $e->getMessage()], 500)
            );
        }
    }
}

if (!function_exists('generateOTP')) {
    function generateOTP($length,$is_testing=false){
        if($is_testing){
            return '123456';
        }
        $digits = '123456789';
        return substr(str_shuffle(str_repeat($digits, $length)), 0, $length);
    }
}

if (!function_exists('reorderData')) {
    function reorderData($table, $primaryKey, $productId, $orderField, $newOrder)
    {
        DB::beginTransaction();

        try {
            // Get the current display order of the product to be moved
            $product = DB::table($table)
                ->where($primaryKey, $productId)
                ->select($orderField)
                ->first();

            if (!$product) {
                return false; // Product not found
            }

            $currentOrder = $product->$orderField;

            if ($newOrder < $currentOrder) {
                // Moving Up: Shift display orders up by 1 in the range [newOrder, currentOrder)
                DB::table($table)
                    ->where($orderField, '>=', $newOrder)
                    ->where($orderField, '<', $currentOrder)
                    ->increment($orderField);
            } else {
                // Moving Down: Shift display orders down by 1 in the range (currentOrder, newOrder]
                DB::table($table)
                    ->where($orderField, '>', $currentOrder)
                    ->where($orderField, '<=', $newOrder)
                    ->decrement($orderField);
            }

            // Set the new display order for the selected product
            DB::table($table)
                ->where($primaryKey, $productId)
                ->update([$orderField => $newOrder]);

            // Normalize the display_order values (to avoid gaps or duplicates)
            $rowNumber = 0; // Initialize the row number variable

            DB::table($table)
                ->orderBy($orderField, 'asc')
                ->get()
                ->each(function ($item) use ($table, $orderField, $primaryKey, &$rowNumber) {
                    // Update the row_number for each item in order
                    DB::table($table)
                        ->where($primaryKey, $item->$primaryKey)
                        ->update([$orderField => ++$rowNumber]);
                });

            DB::commit(); // Complete the transaction

            return true; // Success
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback in case of any error
            return false; // Transaction failed
        }
    }
}

if (!function_exists('getCategoryHierarchy')) {
    function getCategoryHierarchy($category)
    {
        $hierarchy = [];

        // Traverse through the ancestors recursively
        while ($category) {
            $hierarchy[] = [
                'id' => $category->id,
                'parent_id' => $category->parent_id,
                'code' => $category->code,
                'name' => $category->name,
            ];
            $category = $category->ancestors; // Move to the next ancestor
        }

        // Reverse the hierarchy to display main category first
        return array_reverse($hierarchy);
    }
}

if (!function_exists('getNoImageURL')) {
    function getNoImageURL()
    {
        return asset('assets/images/No_Image_Available.jpg');
    }
}

if (!function_exists('getNoUserURL')) {
    function getNoUserURL()
    {
        return asset('assets/images/No_User.jpg');
    }
}

if (!function_exists('arrangeProductDetails')) {
    function arrangeProductDetails($data)
    {
        // return $data;
        $product_models = $data->product_models->first();
        $sku = $product_models->sku_list->first();
        return [
            'product_id'=>$data->id,
            'code'=>$data->code,
            'name'=>$data->name,
            'slug'=>$data->slug,
            'short_description'=>$data->short_description,
            'description'=>$data->description,
            'product_details'=>$data->product_details,
            'is_active'=>$data->is_active,
            'is_feature'=>$data->is_feature,
            'is_new'=>$data->is_new,
            'is_warranty'=>$data->is_warranty,
            'is_cart'=> !empty($sku->cart) ? true : false,
            'is_wishlist'=> !empty($sku->wishlist) ? true : false,
            'meta_title'=>$data->meta_title,
            'meta_keyword'=>$data->meta_keyword,
            'meta_description'=>$data->meta_description,
            'price'=>$sku->price??'',
            'quantity'=>$sku->quantity??'',
            'product_brand_model_id'=>$product_models->product_brand_model_id??'',
            'brands'=>$product_models->brands??[],
            'model'=>$product_models->model??[],
            'sku_id'=>$sku->sku_id??'',
            'sku_code'=>$sku->sku_code??'',
            'attributes'=>$sku->attributes??[],
            'categories'=>$data->categories??[],
            'order_review'=>$data->order_review??[],
            'media_list' => array_filter(array_map(function ($item) {
                if(!is_null($item['media'])){
                    return [
                        "media_attribute_id" => $item['media_attribute_id'],
                        "media_id" => $item['media']['media_id'],
                        "media_type" => $item['media']['media_type'],
                        "media_url" => $item['media']['media_url'],
                        "video_url" => $item['media']['video_url'],
                        "alt_tag" => $item['media']['alt_tag'],
                    ];
                }
            }, $sku->media_list->toArray()))
        ];
    }
}

if (!function_exists('encodeSKU')) {
    function encodeSKU($data){
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}

if (!function_exists('decodeSKU')) {
    function decodeSKU($data){
        return base64_decode(strtr($data, '-_', '+/'));
    }
}

if (!function_exists('arrangeProductList')) {
    function arrangeProductList($data)
    {
        foreach ($data as $key => $value) {
            $product_models = $value->model;
            $product = $value->product;
            $encoded = encodeSKU($value->sku_code ?? '');
            $data[$key] = [
                'product_id'=>$product->id,
                'code'=>$product->code,
                'name'=>$product->name,
                'slug'=>$product->slug.'&'.$encoded,
                'short_description'=>$product->short_description,
                'is_active'=>$product->is_active,
                'is_feature'=>$product->is_feature,
                'is_new'=>$product->is_new,
                'is_warranty'=>$product->is_warranty,
                'price'=>$value->price ?? '',
                'quantity'=>$value->quantity ?? '',
                'is_cart'=> !empty($value->cart) ? true : false,
                'is_wishlist'=> !empty($value->wishlist) ? true : false,
                'product_brand_model_id'=>$product_models->product_brand_model_id ?? '',
                'brands'=>$product_models->brands ?? [],
                'model'=>$product_models->model ?? [],
                'sku_id'=>$value->sku_id ?? '',
                'sku_code'=>$value->sku_code ?? '',
                'attributes'=>$value->attributes ?? [],
                'categories'=>$product->categories ?? [],
                'review'=>$product->review ?? [],
                'media_list' => array_filter(array_map(function ($item) {
                    if(!is_null($item['media'])){
                        return [
                            "media_attribute_id" => $item['media_attribute_id'],
                            "media_id" => $item['media']['media_id'],
                            "media_type" => $item['media']['media_type'],
                            "media_url" => $item['media']['media_url'],
                            "video_url" => $item['media']['video_url'],
                            "alt_tag" => $item['media']['alt_tag'],
                        ];
                    }
                }, $value->media_list->toArray()))
            ];
        }
        return $data;
    }
}

if (!function_exists('arrangeCartList')) {
    function arrangeCartList($data)
    {
        foreach ($data as $key => $value) {
            $product_models = $value->model;
            $product = $value->product;
            $encoded = encodeSKU($value->sku_code ?? '');
            $data[$key] = [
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
                'price'=>$value->price ?? '',
                'quantity'=>$value->quantity ?? '',
                'cart_quantity'=>$value->cart_quantity ?? '',
                'product_brand_model_id'=>$product_models->product_brand_model_id ?? '',
                'brands'=>$product_models->brands ?? [],
                'model'=>$product_models->model ?? [],
                'sku_id'=>$value->sku_id ?? '',
                'sku_code'=>$value->sku_code ?? '',
                'media_list' => array_filter(array_map(function ($item) {
                    if(!is_null($item['media'])){
                        return [
                            "media_attribute_id" => $item['media_attribute_id'],
                            "media_id" => $item['media']['media_id'],
                            "media_type" => $item['media']['media_type'],
                            "media_url" => $item['media']['media_url'],
                            "video_url" => $item['media']['video_url'],
                            "alt_tag" => $item['media']['alt_tag'],
                        ];
                    }
                }, $value->media_list->toArray()))
            ];
        }
        return $data;
    }
}

if (!function_exists('arrangeRelatedProductList')) {
    function arrangeRelatedProductList($data)
    {
        foreach ($data as $key => $value) {
            $product_models = $value->product_models->first();
            $sku = $product_models->sku_list->first();
            $encoded = encodeSKU($sku->sku_code ?? '');
            $data[$key] = [
                'product_id'=>$value->id,
                'code'=>$value->code,
                'name'=>$value->name,
                'slug'=>$value->slug.'&'.$encoded,
                'short_description'=>$value->short_description,
                'is_active'=>$value->is_active,
                'is_feature'=>$value->is_feature,
                'is_new'=>$value->is_new,
                'is_warranty'=>$value->is_warranty,
                'is_cart'=> !empty($sku->cart) ? true : false,
                'is_wishlist'=> !empty($sku->wishlist) ? true : false,
                'price'=>$sku->price ?? '',
                'quantity'=>$sku->quantity ?? '',
                'product_brand_model_id'=>$product_models->product_brand_model_id ?? '',
                'brands'=>$product_models->brands ?? [],
                'model'=>$product_models->model ?? [],
                'sku_id'=>$sku->sku_id ?? '',
                'sku_code'=>$sku->sku_code ?? '',
                'attributes'=>$sku->attributes ?? [],
                'categories'=>$value->categories ?? [],
                'review'=>$value->review ?? [],
                'media_list' => array_filter(array_map(function ($item) {
                    if(!is_null($item['media'])){
                        return [
                            "media_attribute_id" => $item['media_attribute_id'],
                            "media_id" => $item['media']['media_id'],
                            "media_type" => $item['media']['media_type'],
                            "media_url" => $item['media']['media_url'],
                            "video_url" => $item['media']['video_url'],
                            "alt_tag" => $item['media']['alt_tag'],
                        ];
                    }
                }, $sku->media_list->toArray()))
            ];
        }
        return $data;
    }
}

if (!function_exists('getPolicyList')) {
    function getPolicyList()
    {
        $data = [
            [
                'slug' => 'privacy-policy',
                'name' => 'Privacy Policy'
            ],
            [
                'slug' => 'terms-and-conditions',
                'name' => 'Terms and Conditions'
            ],
            [
                'slug' => 'refund-and-return-policy',
                'name' => 'Refund and Return Policy'
            ],
            [
                'slug' => 'shipping-policy',
                'name' => 'Payment Policy'
            ],
            [
                'slug' => 'cookie-policy',
                'name' => 'Cookie Policy'
            ],
            [
                'slug' => 'security-policy',
                'name' => 'Security Policy'
            ]
        ];

        usort($data, function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });

        return $data;
    }
}

if (!function_exists('round_value')) {
    function round_value($val,$pre=2){
        return round($val, $pre);
    }
}

if (!function_exists('format_value')) {
    function format_value($val,$pre=2){
        $decimalPart = strstr($val, '.');
        $points = $decimalPart ? strlen(substr($decimalPart, 1)) : 0;
        return number_format($val, $points);
    }
}

if (!function_exists('format_blade_value')) {
    function format_blade_value($val, $pre = 2) {
        if (strpos($val, '.') !== false) {
            $decimalPart = substr(strrchr($val, '.'), 1);
            if ((int)$decimalPart === 0) {
                return number_format($val,0);
            } else {
                return number_format($val, strlen($decimalPart));
            }
        }
        return number_format($val,0);
    }
}

if (!function_exists('getTaxablePrice')) {
    function getTaxablePrice($price,$gst)
    {
        $per = 1 + $gst /100;
        return round($price / $per,2);
    }
}

// if (!function_exists('getDiscountedPrice')) {
//     function getDiscountedPrice($sub_total,$actual_price,$quantity,$coupan)
//     {
//         $per = 1 + $gst /100;
//         return round($price / $per,2);
//     }
// }

if (!function_exists('getDiscount')) {
    function getDiscount($sub_total,$actual_price,$quantity,$coupon_data)
    {
        if($coupon_data->coupon_type == 'percentage'){
            return round($actual_price / $coupon_data->discount,2);
        }else{
            $product_total = round_value($actual_price * $quantity);
            $discount_per = round_value(($product_total / $sub_total) * 100);
            $total_discount = round_value(($discount_per * $coupon_data->discount) / 100);
            return round_value($total_discount / $quantity);
        }
    }
}

if (!function_exists('generateNo')) {
    function generateNo($type='order',$id=''){
        if($type == 'order'){
            $word = 'O';
        }
        else if($type == 'invoice'){
            $word = 'INV';
        }
        return $word. now()->format('Ymd') . (!empty($id)?str_pad($id, 4, '0', STR_PAD_LEFT):'');
    }
}

if (!function_exists('getCouponData')) {
    function getCouponData($code)
    {
        return DiscountCoupon::where('is_active',1)
            ->where('code',$code)
            ->where(function ($query) {
                $query->where('is_limited_time', 0)
                      ->orWhere(function ($q) {
                          $q->where('is_limited_time', 1)
                            ->whereDate('start_date', '<=', Carbon::today())
                            ->whereDate('end_date', '>=', Carbon::today());
                      });
            })->get(['*','is_limited_time',DB::raw('IFNULL(DATE_FORMAT(start_date,"%d-%m-%Y"),"") as start_date'),DB::raw('IFNULL(DATE_FORMAT(end_date,"%d-%m-%Y"),"") as end_date')])->first();
    }
}

if (!function_exists('get_pincodes')) {
    function get_pincodes($pincode,$pincode_id=''){
        $current_pincode = [];
        if(!empty($pincode_id)){
            $current_pincode = Pincode::find($pincode_id);
        }
        $data = Pincode::where('pincode',$pincode)
        ->with(['city:id,name','state:id,name','district:id,name'])
        ->orderBy('postofficename','asc')
        ->get(['id as pincode_id','postofficename','city_id','state_id','district_id']);

        if($data->isNotEmpty()){
            $city = $data->map(function ($item) use($current_pincode) {
                $is_selected = !empty($current_pincode) && $current_pincode->id == $item->pincode_id?1:0;
                $city_name = $item->city->name;
                if($item->postofficename != $item->city->name){
                    $city_name = $item->postofficename.' - '.$item->city->name;
                }
                return [
                    'pincode_id' => $item->pincode_id,
                    'city_id' => $item->city_id,
                    'city_name' => $city_name ?? null,
                    'district_id' => $item->district_id,
                    'district_name' => $item->district->name ?? null,
                    'is_selected' => $is_selected
                ];
            });

            $states = $data->unique('state_id')->map(function ($item) use($current_pincode) {
                $is_selected = !empty($current_pincode) && $current_pincode->state_id == $item->state_id?1:0;
                return [
                    'id' => $item->state_id,
                    'name' => $item->state->name ?? null,
                    'is_selected' => $is_selected
                ];
            })->values();

            $cities = $data->unique('city_id')->map(function ($item) {
                return [
                    'pincode_id' => $item->pincode_id,
                    'city_id' => $item->city_id,
                    'city_name' => $item->city->name ?? null,
                    'district_id' => $item->district_id,
                    'district_name' => $item->district->name ?? null,
                ];
            })->values();

            // $mergedCity = $city->merge($cities);

            return [
                'state' => $states,
                'city' => $city->unique('city_name')->values(),
            ];
        }else{
            return [];
        }
    }
}
?>
