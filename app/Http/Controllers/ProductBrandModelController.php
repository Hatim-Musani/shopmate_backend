<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductBrandModel;
use App\Models\ProductMedia;
use App\Models\ProductMediaAttribute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProductBrandModelController extends Controller
{
    public $title = "Product";

    function model_form($id)
    {
        $data = Product::select('*')->find($id);
        if (empty($data)) {
            return redirect()->route('product.index')->with('error', $this->title . ' not found.');
        }
        $ProductModel = ProductBrandModel::where('product_id',$id)->with([
            'model'=>function($q){
                $q->select('id','name','brand_id');
            },
            'model.brand'=>function($q){
                $q->select('id','name');
            }
        ])
        ->orderBy('is_default','desc')
        ->get(["id","product_id","brand_id","model_id","price","is_active","is_default"]);
        // return $ProductModel;
        $brands = Brand::get(['id','name']);
        $pagetitle = 'Manage Brand & Models';
        return view('product.model_form', ['data' => $data, 'title' => $pagetitle,'brands'=>$brands,'ProductModel'=>$ProductModel]);
    }

    function submit_model_form(Request $request)
    {
        if ($request->isMethod('POST')) {
            $id = $request->ID;
            $validator = Validator::make($request->all(), [
                'ID' => 'required',
                'brand_id' => 'required|array',
                'model_id' => 'required|array',
            ],
            [
                'ID.required' => 'key not found',
                'brand_id.required' => 'Please select brand.',
                'model_id.required' => 'Please select model.',
            ]);
            if ($validator->fails()) {
                return self::response('error', 'Validation failed!',$validator->errors(),400);
            }

            $product = Product::select('id','default_price','is_active')->find($id);

            $models = BrandModel::whereIn('id',$request->model_id)->get(['id','name','brand_id']);

            $model_data = [];

            foreach ($models as $key => $value) {
                $model_data[] = [
                    'product_id' => $id,
                    'price' => $product->default_price,
                    'brand_id' => $value->brand_id,
                    'model_id' => $value->id,
                    'is_active' => 1,
                    'created_by' => Auth::id(),
                    'created_at' => date('Y-m-d h:i:s'),
                ];
            }
            $query = ProductBrandModel::insert($model_data);
            if($query){
                return self::response('ok', 'Models added into product successfully.', [], 200,route('product.model', $id));
            }else{
                return self::response('error', 'Models not added into product.', [], 400);
            }
        } else {
            return self::response('error', 'Invalid method', [], 400);
        }
    }

    function update_model_form(Request $request)
    {
        if ($request->isMethod('POST')) {
            $id = $request->ID;
            $validator = Validator::make($request->all(), [
                'ID' => 'required',
                'price' => [
                    'required',
                    'array',
                    function ($attribute, $value, $fail) use($request) {
                        foreach ($value as $key => $price) {
                            if (is_null($price) || $price === 0 || $price === "0") {
                                $fail("The price for {$request->name[$key]} must not be null or zero.");
                            }
                        }
                    },
                ]
            ],
            [
                'ID.required' => 'key not found',
            ]);
            if ($validator->fails()) {
                return self::response('error', $validator->errors()->first(),[],400);
            }

            $product = Product::select('id','default_price','is_active')->find($id);

            if (empty($product)) {
                return self::response('error', $this->title . ' not found.', [], 404);
            }

            foreach ($request->price as $key => $value) {
                $model_data = [
                    'price' => $value,
                    'is_active' => isset($request->is_active[$key])??0,
                    'updated_by' => Auth::id()
                ];

                ProductBrandModel::find($key)->update($model_data);
            }
            return self::response('ok', 'Models data updated successfully.', [], 200,route('product.model', $id));
        } else {
            return self::response('error', 'Invalid method', [], 400);
        }
    }

    function set_default($id)
    {
        $data = ProductBrandModel::find($id,['id','product_id','is_default']);
        if (empty($data)) {
            return self::response('error', 'Model not found.', [], 404);
        }

        $product = Product::find($data->product_id,['id']);
        if (empty($product)) {
            return self::response('error', 'Product not found.', [], 404);
        }

        ProductBrandModel::where('product_id',$data->product_id)->update(['is_default'=>0]);

        $affectedRows = $data->update([
            'is_default' => 1
        ]);
        if ($affectedRows > 0) {
            return self::response('ok', 'Model set as default successfully.', [], 200,route('product.model', $data->product_id));
        } else {
            return self::response('error', 'Model not set as default.', [], 404);
        }
    }

    function delete($id)
    {
        $data = ProductBrandModel::find($id,['id','product_id']);
        if (empty($data)) {
            return self::response('error', 'Model not found.', [], 404);
        }

        $product = Product::find($data->product_id,['id']);
        if (empty($product)) {
            return self::response('error', 'Product not found.', [], 404);
        }

        $media_attribute = ProductMediaAttribute::where('product_brand_model_id',$id)->get(['id','product_brand_model_id','product_media_id']);

        $media_id = collect($media_attribute)->pluck('product_media_id')->unique()->values();

        $media = ProductMedia::whereIn('id',$media_id)->with(['media_attribute'=>function($q) use($id){
            $q->where('product_brand_model_id','!=',$id);
        }])->get(['id','media_type','media_url']);

        ProductMediaAttribute::where('product_brand_model_id',$id)->delete();

        foreach ($media as $key => $value) {
            if(isset($value->media_attribute) && count($value->media_attribute) == 0)
            {
                deleteFile($value->media_url, getConst('PRODUCT_DIR'));
                ProductMedia::find($value->id)->delete();
            }
        }

        ProductAttribute::where('product_brand_model_id',$id)->delete();
        $affectedRows = $data->delete();
        if ($affectedRows > 0) {
            return self::response('ok', 'Model deleted successfully.', [], 200,route('product.model', $data->product_id));
        } else {
            return self::response('error', 'Model not deleted.', [], 404);
        }
    }
}
