<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductBrandModel;
use App\Models\ProductMedia;
use App\Models\ProductMediaAttribute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProductMediaController extends Controller
{
    public $title = "Media";

    function index($id){
        $data = ProductBrandModel::select('*')->find($id);
        if (empty($data)) {
            return redirect()->route('product.index')->with('error', 'Model not found.');
        }
        $data = ProductBrandModel::select("id","product_id","brand_id","model_id","price","is_active","is_default")->with([
            'model'=>function($q){
                $q->select('id','name','brand_id');
            },
            'model.brand'=>function($q){
                $q->select('id','name');
            },
            'product:id,code,name'
        ])->find($id);

        $pagetitle = "Manage Product Media";

        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('PRODUCT_DIR'));

        $media = ProductMediaAttribute::where('product_brand_model_id',$id)->with('media',function($q) use($file_path){
            $q->select('id','media_type','video_url','alt_tag', DB::raw("CASE WHEN is_file_exists = 1 THEN CONCAT('" . $file_path . "', media_url) ELSE '" . getNoImageURL() . "' END as media_url"), 'media_url as old_media_url');
        })
        ->selectRaw('MIN(id) as id, MIN(product_id) as product_id, product_media_id,
                 MIN(product_brand_model_id) as product_brand_model_id,
                 MIN(product_attribute_id) as product_attribute_id, MIN(is_default) as is_default')
        ->groupBy('product_media_id')
        ->get();

        [$images, $videos] = $media->partition(fn($item) => $item->media->media_type == 'image');

        $response = [
            'data' => $data,
            'title' => $pagetitle,
            'images' => $images->values(),
            'videos' => $videos->values(),
        ];

        return view('product_media.index', $response);
    }

    function add_image(Request $request,$id){
        if($request->isMethod('POST')){
            $validator = Validator::make($request->all(), [
                'formType' => 'required|in:image,video',
                'images' => 'required|array',
                'images.*' => 'required|image|mimes:jpeg,png,jpg,webp',
                'video_url' => [
                    function ($attribute, $value, $fail) use ($request) {
                        if ($request->formType === 'video') {
                            if (!is_array($value)) {
                                $fail("The video url field must be an array.");
                            } else {
                                foreach ($value as $url) {
                                    if (!filter_var($url, FILTER_VALIDATE_URL)) {
                                        $fail("Please enter valid video url.");
                                    }
                                }
                            }
                        }
                    },
                ],
                'sku_id' => [
                    'required',
                    'array',
                    function ($attribute, $value, $fail) use($request) {
                        foreach ($value as $key => $code) {
                            if (is_null($code[0]) || empty($code[0])) {
                                $fail("Please select sku code.");
                            }
                        }
                    },
                ],
            ]);

            if ($validator->fails()) {
                return self::response('error', $validator->errors()->first(),$validator->errors(),400);
            }

            $product_model = ProductBrandModel::select('id','product_id')->find($id);

            if(empty($product_model)){
                return self::response('error', 'Product model not found.', [], 400);
            }
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $k => $image) {
                    $image_link = uploadFile($image,getConst('PRODUCT_DIR'));
                    if(!empty($image_link)){
                        $images_data = [
                            'media_type' => $request->formType,
                            'media_url' => $image_link,
                            'is_file_exists' => 1,
                            'alt_tag' => $request->alt_tag[$k],
                            'created_by' => Auth::id(),
                        ];

                        if($request->formType == 'video'){
                            $images_data['video_url'] = $request->video_url[$k];
                        }

                        $query = ProductMedia::create($images_data);
                        if($query){
                            $maped_details = [];
                            foreach ($request->sku_id as $key => $value) {
                                if(isset($request->is_default[$k]) && $request->is_default[$k][0]==1){
                                    ProductMediaAttribute::where('product_attribute_id',$value[0])->update(['is_default'=>0]);
                                }
                                $maped_details[] = [
                                    'product_id' => $product_model->product_id,
                                    'product_brand_model_id' => $id,
                                    'product_attribute_id' => $value[0],
                                    'product_media_id' => $query->id,
                                    'is_default' => isset($request->is_default[$k])?$request->is_default[$k][0]:0,
                                    'created_by' => Auth::id(),
                                    'created_at' => date('Y-m-d h:i:s'),
                                ];
                            }
                            ProductMediaAttribute::insert($maped_details);
                        }
                    }
                }
            }
            // if(!empty($images_list)){
                // $imgeas = EventImage::insert($images_list);
                return self::response('ok', $request->formType.' added successfully.',[],200,route('product.media',$id));
            // }else{
            //     return self::response('error', 'Images not upload.',[],400);
            // }
        }else{
            return self::response('error', 'Invalid method',[],400);
        }
    }

    function add_sku_line(Request $request,$id){
        if(isset($request->sku_id)){
            $validator = Validator::make($request->all(), [
                'sku_id' => [
                    'required',
                    'array',
                    function ($attribute, $value, $fail) use($request) {
                        foreach ($value as $key => $id) {
                            if (is_null($id[0]) || empty($id[0])) {
                                $fail("Please select previous sku first.");
                            }
                        }
                    },
                ]
            ]);
            if ($validator->fails()) {
                return self::response('error', $validator->errors()->first(),[],400);
            }
        }

        $currentSku = isset($request->sku_id)?array_map(function($subArray) {
            return $subArray[0] ?? null;
        }, $request->sku_id):[];
        $sku = ProductAttribute::whereNotIn('id',$currentSku)->where('product_brand_model_id',$id)->get(['id','sku_code']);
        if($sku->isNotEmpty()){
            $view_name = 'product_media.add_sku_item';
            if(isset($request->isEdit) && $request->isEdit == 1){
                $view_name = 'product_media.edit_sku_item';
            }
            $row = view($view_name, ['sku' => $sku,'media_type'=>$request->formType,'itemCount'=> isset($request->sku_id)?max(array_keys($request->sku_id))+1:0,'id'=>$id])->render();
            return self::response('ok', 'Line added successfully.', [], 200,'',$row);
        }
        return self::response('error', 'No sku remain.', [], 400);
    }

    function get_sku_details(Request $request){
        $sku = ProductAttribute::find($request->requestedSku,['id','sku_code','attributes']);
        if(!empty($sku)){
            $details = $sku->attributes_details_only;
            $html = '';
            foreach ($details as $key => $value) {
                $html .= '<div class="d-flex align-items-center">
                    <i class="fas fa-angle-double-right text-primary me-1"></i>
                    <h6>'.$value['attribute_name'].'&nbsp;-&nbsp;</h6>'.$value['attribute_value'].'</div>';
            }
            return self::response('ok', 'SKU details found.', [], 200,'',$html);
        }
        return self::response('error', 'SKU details not found.', [], 400);
    }

    function get_media_details($id,$sub_id){
        $model = ProductBrandModel::find($id,['id']);
        if (empty($model)) {
            return self::response('error', 'Product model not found.', [], 404);
        }

        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('PRODUCT_DIR'));

        $data = ProductMedia::with([
            'media_attribute'=>function($q) use($id){
                $q->select('id','product_id','product_brand_model_id','product_attribute_id','product_media_id','is_default');
                $q->where('product_brand_model_id',$id);
            },
            'media_attribute.attribute_data'=>function($q){
                $q->select('id','product_id','product_brand_model_id','sku_code','attributes');
            },
        ])->find($sub_id,['id','media_type',DB::raw("CASE WHEN is_file_exists = 1 THEN CONCAT('" . $file_path . "', media_url) ELSE '" . getNoImageURL() . "' END as media_url"),'alt_tag','video_url']);

        $data->media_attribute = $data->getTransformedMediaAttributes($data->media_attribute);
        if (empty($data)) {
            return self::response('error', 'Image not found.', [], 404);
        }
        // echo '<pre>';
        // print_r($data->media_attribute[1]['is_default']);die;
        // return $data;

        $row = view('product_media.edit_media_attribute', ['details' => $data,'id'=>$id,'sub_id'=>$sub_id])->render();

        $response = [
            'table'=> $row,
            'image' => $data->media_url,
            'alt_tag' => $data->alt_tag,
            'video_url' => $data->video_url,
            'media_type' => $data->media_type
        ];
        return self::response('ok', 'Image data found successfully.', [], 200,'',$response);
    }

    function update_media(Request $request,$id){
        if($request->isMethod('POST')){
            $validator = Validator::make($request->all(), [
                'ID' => 'required',
                'formType' => 'required|in:image,video',
                'video_url' => [
                    function ($attribute, $value, $fail) use ($request) {
                        if ($request->formType === 'video') {
                            if (!filter_var($value, FILTER_VALIDATE_URL)) {
                                $fail("Please enter valid video url.");
                            }
                        }
                    },
                ],
                'sku_id' => [
                    'required',
                    'array',
                    function ($attribute, $value, $fail) use($request) {
                        foreach ($value as $key => $code) {
                            if (is_null($code[0]) || empty($code[0])) {
                                $fail("Please select sku code.");
                            }
                        }
                    },
                ]
            ]);

            if ($validator->fails()) {
                return self::response('error', $validator->errors()->first(),$validator->errors(),400);
            }

            $model = ProductBrandModel::find($id,['id','product_id']);
            if (empty($model)) {
                return self::response('error', 'Product model not found.', [], 404);
            }

            $product_media = ProductMedia::select('id')->find($request->ID);

            if(empty($product_media)){
                return self::response('error', 'Image not found.', [], 400);
            }

            $update_data = [
                'alt_tag' => $request->alt_tag,
                'updated_by' => Auth::id(),
            ];

            if($request->formType == 'video'){
                $update_data['video_url'] = $request->video_url;
            }

            $product_media->update($update_data);

            ProductMediaAttribute::where('product_media_id',$request->ID)->delete();

            $maped_details = [];
            foreach ($request->sku_id as $key => $value) {
                if(isset($request->is_default[$key]) && $request->is_default[$key][0]==1){
                    ProductMediaAttribute::where('product_attribute_id',$value[0])->update(['is_default'=>0]);
                }
                $maped_details[] = [
                    'product_id' => $model->product_id,
                    'product_brand_model_id' => $model->id,
                    'product_attribute_id' => $value[0],
                    'product_media_id' => $product_media->id,
                    'is_default' => isset($request->is_default[$key])?$request->is_default[$key][0]:0,
                    'created_by' => Auth::id(),
                    'created_at' => date('Y-m-d h:i:s'),
                ];
            }
            ProductMediaAttribute::insert($maped_details);
            return self::response('ok', $request->formType.' data updated successfully.',[],200,route('product.media',$id));
        }else{
            return self::response('error', 'Invalid method',[],400);
        }
    }

    function delete($id,$sub_id)
    {
        $product_model = ProductBrandModel::find($id,['id']);
        if (empty($product_model)) {
            return self::response('error', 'Model not found.', [], 404);
        }

        $data = ProductMedia::where('id',$sub_id)->with(
            'media_attribute',function($q) use($id){
                $q->select('id','product_id','product_brand_model_id','product_attribute_id','product_media_id','is_default');
                $q->where('product_brand_model_id','!=',$id);
            }
        )->get(['id','media_type','media_url'])->first();

        if (empty($data)) {
            return self::response('error', 'Media not found.', [], 404);
        }
        $affectedRows = ProductMediaAttribute::where('product_media_id',$data->id)->where('product_brand_model_id',$id)->delete();

        if(isset($data->media_attribute) && count($data->media_attribute) == 0)
        {
            deleteFile($data->media_url, getConst('PRODUCT_DIR'));
            ProductMedia::find($data->id)->delete();
        }
        if ($affectedRows > 0) {
            return self::response('ok', 'Media deleted successfully.', [], 200,route('product.media', $id));
        } else {
            return self::response('error', 'Media not deleted.', [], 404);
        }
    }
}
