<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\CommonSetting;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductBrandModel;
use App\Models\ProductCategory;
use App\Models\ProductMedia;
use App\Models\ProductMediaAttribute;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    public $title = "Product";
    function index()
    {
        $pagetitle = 'Manage ' . $this->title;
        return view('product.index', ['title' => $pagetitle]);
    }

    function getDatatable()
    {
        $model = Product::select('id', 'code','name', 'default_price', 'is_active')
        ->get();

        return DataTables::of($model)
            ->addColumn('actions', function ($model) {
                return '<div class="action-menu text-center">
                <a href="' . route('product.form', ['id' => $model->id]) . '" class="btn btn-success btn-xs" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Edit"><i class="fas fa-edit"></i></a>
                <a href="' . route('product.model', ['id' => $model->id]) . '" class="btn btn-info btn-xs ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Details"><i class="fas fa-sliders-h"></i></a>
                <button type="button" data-url="' . route('product.delete', ['id' => $model->id]) . '" class="btn btn-danger btn_delete btn-xs ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"  data-bs-original-title="Delete"><i class="fas fa-trash"></i></button>
            </div>';
            })
            ->editColumn('is_active', function ($model) {
                $isChecked = $model->is_active ? 'checked' : '';
                return '<div class="custom-switch text-center icon-state switch-outline">
                        <label class="switch mb-0">
                          <input type="checkbox" class="status_switch" data-url="' . route('product.status', ['id' => $model->id]) . '" ' . $isChecked . '><span class="switch-state bg-success"></span>
                        </label>
                    </div>';
            })
            ->rawColumns(['actions', 'is_active'])
            ->make(true);
    }

    function form($id = '')
    {
        $data = array();
        $pagetitle = 'Add ' . $this->title;
        $setting  = CommonSetting::select('id','gst_per')->find(1);
        if (!empty($id)) {
            $data = Product::select('*')->find($id);
            if (empty($data)) {
                return redirect()->route('product.index')->with('error', $this->title . ' not found.');
            }
            $pagetitle = 'Edit ' . $this->title;
        }
        return view('product.form', ['data' => $data, 'title' => $pagetitle,'setting'=>$setting]);
    }

    function submit_form(ProductRequest $request)
    {
        if ($request->isMethod('POST')) {
            $id = $request->ID;

            $post_data = [
                'name' => $request->name,
                'default_price' => $request->default_price,
                'display_order' => $request->display_order,
                'short_description' => $request->short_description,
                'description' => $request->description,
                'product_details' => $request->product_details,
                'length' => $request->length,
                'width' => $request->width,
                'height' => $request->height,
                'weight' => $request->weight,
                'weight_mou' => $request->weight_mou,
                'is_active' => $request->is_active ?? 0,
                'is_feature' => $request->is_feature ?? 0,
                'is_new' => $request->is_new ?? 0,
                'is_warranty' => $request->is_warranty ?? 0,
                'gst_per' => $request->gst_per,
                'hsncode' => $request->hsncode,
                'meta_title' => $request->meta_title,
                'meta_keyword' => $request->meta_keyword,
                'meta_description' => $request->meta_description,
            ];

            if ($id > 0) {
                $post_data['updated_by'] = Auth::id();
                $model = Product::find($id)->update($post_data);
                if ($model) {
                    ProductCategory::where('product_id',$id)->delete();
                    $category = explode(',',$request->category_id);
                    $category_data = array();
                    foreach ($category as $key) {
                        $category_data[] = [
                            'product_id' => $id,
                            'category_id' => $key,
                            'created_by' => Auth::id(),
                            'created_at' => date('Y-m-d h:i:s'),
                        ];
                    }
                    ProductCategory::insert($category_data);
                    return self::response('ok', $this->title . ' details updated successfully.', [], 200);
                } else {
                    return self::response('error', $this->title . ' details not updated successfully.', [], 400);
                }
            } else {
                $post_data['created_by'] = Auth::id();
                $model = Product::create($post_data);
                if ($model) {
                    $category = explode(',',$request->category_id);
                    $category_data = array();
                    foreach ($category as $key) {
                        $category_data[] = [
                            'product_id' => $model->id,
                            'category_id' => $key,
                            'created_by' => Auth::id(),
                            'created_at' => date('Y-m-d h:i:s'),
                        ];
                    }
                    ProductCategory::insert($category_data);

                    return self::response('ok', $this->title . ' added successfully.', [], 200,route('product.model',$model->id));
                } else {
                    return self::response('error', $this->title . ' not added successfully.', [], 400);
                }
            }
        } else {
            return self::response('error', 'Invalid method', [], 400);
        }
    }

    function delete($id)
    {
        $data = Product::select('id')->find($id);
        if (empty($data)) {
            return self::response('error', $this->title . ' not found.', [], 404);
        }

        $media_attribute = ProductMediaAttribute::where('product_id',$id)->get(['id','product_id','product_media_id']);

        $media_id = collect($media_attribute)->pluck('product_media_id')->unique()->values();

        $media = ProductMedia::whereIn('id',$media_id)->with(['media_attribute'=>function($q) use($id){
            $q->where('product_id','!=',$id);
        }])->get(['id','media_type','media_url']);

        ProductCategory::where('product_id',$id)->delete();
        ProductMediaAttribute::where('product_id',$id)->delete();
        foreach ($media as $key => $value) {
            if(isset($value->media_attribute) && count($value->media_attribute) == 0)
            {
                deleteFile($value->media_url, getConst('PRODUCT_DIR'));
                ProductMedia::find($value->id)->delete();
            }
        }
        ProductAttribute::where('product_id',$id)->delete();
        ProductBrandModel::where('product_id',$id)->delete();
        $affectedRows = $data->delete();
        if ($affectedRows > 0) {
            return self::response('ok', $this->title . ' deleted successfully.', [], 200);
        } else {
            return self::response('error', $this->title . ' not deleted.', [], 404);
        }
    }

    function activated($id)
    {
        $data = Product::find($id);
        if (empty($data)) {
            return self::response('error', $this->title . ' not found.', [], 404);
        }

        $affectedRows = $data->update([
            'is_active' => !$data->is_active
        ]);

        $status = $data->is_active ? 'activated' : 'deactivated';
        if ($affectedRows > 0) {
            return self::response('ok', $this->title . ' ' . $status . ' successfully.', [], 200);
        } else {
            return self::response('error', $this->title . ' not ' . $status . '.', [], 404);
        }
    }

    function media()
    {
        $pagetitle = 'Product Gallery';
        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('PRODUCT_DIR'));

        $media = ProductMediaAttribute::with(['media' => function ($q) use ($file_path) {
            $q->select('id', 'media_type', 'video_url', 'alt_tag','media_url as old_media_url',
            DB::raw("CASE WHEN is_file_exists = 1 THEN CONCAT('" . $file_path . "', media_url) ELSE '" . getNoImageURL() . "' END as media_url"));
        }])
        ->selectRaw('MIN(id) as id, MIN(product_id) as product_id, product_media_id,
                     MIN(product_brand_model_id) as product_brand_model_id,
                     MIN(product_attribute_id) as product_attribute_id, MIN(is_default) as is_default')
        ->groupBy('product_media_id')
        ->orderBy('id','desc')
        ->get();

        [$images, $videos] = $media->partition(fn($item) => $item->media->media_type == 'image');

        $response = [
            'title' => $pagetitle,
            'images' => $images,
            'videos' => $videos,
        ];

        return view('product.media', $response);
    }

    function submit_media(Request $request){
        if($request->isMethod('POST')){
            $validator = Validator::make($request->all(), [
                'formType' => 'required|in:image,video',
                'images' => 'required|array',
                'images.*' => 'required',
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
                'product_id' => [
                    'required',
                    'array',
                    function ($attribute, $value, $fail) use($request) {
                        foreach ($request->file('images') as $k => $code) {
                            if (!empty($code) && isset($request->product_id[$k]) && empty($request->product_id[$k])) {
                                // print_r($k.' - '. $request->product_id[$k]);
                                $fail("Please select product.");
                            }
                        }
                    },
                ],
                'sku_id' => [
                    'required',
                    'array',
                    function ($attribute, $value, $fail) use($request) {
                        foreach ($request->file('images') as $k => $code) {
                            if (!empty($code) && isset($request->sku_id[$k]) && empty($request->sku_id[$k])) {
                                $fail("Please select product skus.");
                            }
                        }
                    },
                ],
            ],[
                'product_id.required' => 'Please select product.',
                'sku_id.required' => 'Please select sku.',
            ]);

            if ($validator->fails()) {
                return self::response('error', $validator->errors()->first(),$validator->errors(),400);
            }

            $all_product_id= array_values($request->product_id);
            $all_sku_id= array_values($request->sku_id);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $k => $image) {
                    $product_id = $all_product_id[$k] ?? [];
                    $sku_id = $all_sku_id[$k] ?? [];
                    $alt_tag = $request->alt_tag[$k];
                    $isDefaultArray = isset($request->is_default[$k])?$request->is_default[$k]:[];

                    $sku_list = ProductAttribute::whereIn('id',$sku_id)->get(['id','product_id','product_brand_model_id']);

                    $image_link = uploadFile($image,getConst('PRODUCT_DIR'));
                    if(!empty($image_link)){
                        $images_data = [
                            'media_type' => $request->formType,
                            'media_url' => $image_link,
                            'is_file_exists' => 1,
                            'alt_tag' => $alt_tag,
                            'created_by' => Auth::id(),
                        ];

                        if($request->formType == 'video'){
                            $images_data['video_url'] = $request->video_url[$k];
                        }

                        $query = ProductMedia::create($images_data);
                        if($query){
                            $maped_details = [];
                            foreach ($sku_list as $key => $value) {
                                $is_default = 0;
                                if(array_key_exists($value->id, $isDefaultArray)){
                                    ProductMediaAttribute::where('product_attribute_id',$value->id)->update(['is_default'=>0]);
                                    $is_default = 1;
                                }
                                $maped_details[] = [
                                    'product_id' => $value->product_id,
                                    'product_brand_model_id' => $value->product_brand_model_id,
                                    'product_attribute_id' => $value->id,
                                    'product_media_id' => $query->id,
                                    'is_default' => $is_default,
                                    'created_by' => Auth::id(),
                                    'created_at' => date('Y-m-d h:i:s'),
                                ];
                            }
                            ProductMediaAttribute::insert($maped_details);
                        }
                    }
                }
            }
            return self::response('ok', $request->formType.' added successfully.',[],200,route('product.gallery'));
        }else{
            return self::response('error', 'Invalid method',[],400);
        }
    }

    function delete_media($id)
    {
        $data = ProductMedia::where('id',$id)->get(['id','media_type','media_url'])->first();

        if (empty($data)) {
            return self::response('error', 'Media not found.', [], 404);
        }
        ProductMediaAttribute::where('product_media_id',$data->id)->delete();
        deleteFile($data->media_url, getConst('PRODUCT_DIR'));
        $affectedRows = ProductMedia::find($data->id)->delete();
        if ($affectedRows > 0) {
            return self::response('ok', 'Media deleted successfully.', [], 200,route('product.gallery'));
        } else {
            return self::response('error', 'Media not deleted.', [], 404);
        }
    }

    function get_media_details($id){
        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('PRODUCT_DIR'));

        $data = ProductMedia::with([
            'media_attribute'=>function($q){
                $q->select('id','product_id','product_brand_model_id','product_attribute_id','product_media_id','is_default');
            }
        ])->find($id,['id','media_type',DB::raw("CASE WHEN is_file_exists = 1 THEN CONCAT('" . $file_path . "', media_url) ELSE '" . getNoImageURL() . "' END as media_url"),'alt_tag','video_url']);

        if (empty($data)) {
            return self::response('error', 'Media not found.', [], 404);
        }

        $product_ids = $data->media_attribute->pluck('product_id')->unique()->toArray();
        $selectedSKU = $data->media_attribute->pluck('product_attribute_id')->unique()->toArray();

        $is_default_sku = $data->media_attribute
        ->where('is_default', 1)
        ->pluck('product_attribute_id')
        ->unique()
        ->toArray();

        $productOptionArray = [];
        $product = Product::orderBy('code','asc')->whereHas('skus',function($q){
            $q->where('is_active',1);
        })->get(['id','code']);

        foreach ($product as $mKey => $mValue) {
            $selected = in_array($mValue->id,$product_ids) ? true : false;
            $productOptionArray[] = ["value" => $mValue->id, "label" => $mValue->code, "selected" => $selected];
        }
        $skuOptionArray = [];
        $product = Product::with(['skus'=>function($q){
            $q->select('id','product_brand_model_id','sku_code','product_id');
            $q->with(['model'=>function($q){
                $q->select('id','model_id','brand_id','product_id')
                ->with(['model'=>function($q){
                    $q->select('id','name');
                }])
                ->with(['brands'=>function($q){
                    $q->select('id','name');
                }]);
            }]);
        }])->whereIn('id',$product_ids)->get(['id','code']);

        $tableHTML = '';
        foreach ($product as $mKey => $mValue) {
            if(count($mValue->skus)>0){
                $choices = [];
                foreach ($mValue->skus as $key => $value) {
                    $selected = in_array($value->id,$selectedSKU) ? true : false;
                    $label = isset($value->model) && isset($value->model->brands)?$value->model->brands->name:'';
                    $label .= isset($value->model) && isset($value->model->model)?' '.$value->model->model->name:'';
                    $label .= ' - '.$value->sku_code;
                    $choices[] = ["value" => $value->id, "label" => $label, "selected" => $selected];
                    if($selected){
                        $is_default = in_array($value->id,$is_default_sku) ? 'checked' : '';
                        $tableHTML .= $this->getSkuRowHtml(["value" => $value->id, "label" => $label],$is_default);
                    }
                }
                $groupArray = ["label"=>$mValue->code, "choices"=>$choices];
                $skuOptionArray[] = $groupArray;
            }
        }

        $response = [
            'id' => $data->id,
            'image' => $data->media_url,
            'alt_tag' => $data->alt_tag,
            'video_url' => $data->video_url,
            'media_type' => $data->media_type,
            'productOption'=> $productOptionArray,
            'skuOption'=> $skuOptionArray,
            'table' => $tableHTML
        ];
        return self::response('ok', 'Image data found successfully.', [], 200,'',$response);
    }

    function getSkuRowHtml($option,$is_default){
        $response = '<tr><td>'.$option['label'].'</td>';
        $response .= '<td><div class="is-default-box justify-content-center">';
        $response .= '<div class="custom-switch  icon-state switch-outline">';
        $response .= '<label class="switch mb-0">';
        $response .= '<input type="checkbox" class="is-default-input" name="is_default['.$option['value'].']" id="edit_is_default'.$option['value'].'" data-val="'.$option['value'].'" value="1" '.$is_default.'><span class="switch-state bg-success"></span>';
        $response .= '</label>';
        $response .= '</div>';
        $response .= '</div></td>';
        $response .= '</tr>';
        return $response;
    }

    function update_media(Request $request){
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
                'product_id' => [
                    'required',
                    'array'
                ],
                'sku_id' => [
                    'required',
                    'array'
                ]
            ],[
                'product_id.required' => 'Please select product.',
                'sku_id.required' => 'Please select sku.',
            ]);

            if ($validator->fails()) {
                return self::response('error', $validator->errors()->first(),$validator->errors(),400);
            }
            $id = $request->ID;

            $product_media = ProductMedia::select('id')->find($id);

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

            $sku_list = ProductAttribute::whereIn('id',$request->sku_id)->get(['id','product_id','product_brand_model_id']);
            $isDefaultArray = isset($request->is_default)?$request->is_default:[];
            $maped_details = [];
            foreach ($sku_list as $key => $value) {
                $is_default = 0;
                if(array_key_exists($value->id, $isDefaultArray)){
                    ProductMediaAttribute::where('product_attribute_id',$value->id)->update(['is_default'=>0]);
                    $is_default = 1;
                }
                $maped_details[] = [
                    'product_id' => $value->product_id,
                    'product_brand_model_id' => $value->product_brand_model_id,
                    'product_attribute_id' => $value->id,
                    'product_media_id' => $id,
                    'is_default' => $is_default,
                    'created_by' => Auth::id(),
                    'created_at' => date('Y-m-d h:i:s'),
                ];
            }
            ProductMediaAttribute::insert($maped_details);
            return self::response('ok', $request->formType.' data updated successfully.',[],200,route('product.gallery'));
        }else{
            return self::response('error', 'Invalid method',[],400);
        }
    }
}
