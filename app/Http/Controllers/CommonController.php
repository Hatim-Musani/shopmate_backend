<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductBrandModel;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class CommonController extends Controller
{
    function get_category_list(Request $request){
        $selected = [];
        if(isset($request->pid) && !empty($request->pid)){
            $category = ProductCategory::where('product_id',$request->pid)->get(['id','category_id']);
            $selected = collect($category)->pluck('category_id');
        }
        $model = Category::where('parent_id',0)->with('childs');

        $category = $model->get(['code','name','id','parent_id']);
        if($category->isNotEmpty()){
            $returnData = $this->formatCategories($category);
            if(count($returnData)>0){
                return self::response('ok', 'Category data found.',[],200,'',['record'=>$returnData,'selected'=>$selected]);
            }
        }
    }

    function formatCategories($categories) {
        $result = [];
        foreach ($categories as $category) {
            $entry = [
                'id' => $category['id'],
                'text' => $category['name'],
                'children' => []
            ];
            if (!empty($category['childs'])) {
                $entry['children'] = $this->formatCategories($category['childs']);
            }
            $result[] = $entry;
        }
        return $result;
    }

    function brand_list(Request $request){
        $alreadySelected = ProductBrandModel::where('product_id',$request->pid)->get(['id','model_id']);
        $alreadySelected = collect($alreadySelected)->pluck('model_id');
        $query = Brand::whereIn('id',explode(',',$request->brand_id))->with(['models'=>function($q) use($alreadySelected){
            $q->select('id','name','brand_id')->whereNotIn('id',$alreadySelected);
        }]);

        $models = explode(',',$request->model_id);
        if(!empty($models)){
            $query->whereNotIn('id',$models);
        }
        $brands = $query->get(['id','name']);
        $optionArray = [];
        foreach ($brands as $mKey => $mValue) {
            if(count($mValue->models)>0){
                $choices = [];
                foreach ($mValue->models as $key => $value) {
                    $selected = in_array($value->id,$models) ? true : false;
                    $choices[] = ["value" => $value->id, "label" => $value->name, "selected" => $selected];
                }
                $groupArray = ["label"=>$mValue->name, "choices"=>$choices];
                $optionArray[] = $groupArray;
            }
        }

        return self::response('ok', 'Model data found.',[],200,'',$optionArray);
    }

    function product_code(){
        $product = Product::orderBy('code','asc')->whereHas('skus',function($q){
            $q->where('is_active',1);
        })->get(['id','code']);
        $optionArray = [];
        foreach ($product as $mKey => $mValue) {
            $optionArray[] = ["value" => $mValue->id, "label" => $mValue->code];
        }
        return self::response('ok', 'Product data found.',[],200,'',$optionArray);
    }

    function product_sku(Request $request){
        $optionArray = [];
        if(!empty($request->product_id)){
            $selectedSKU = explode(',',$request->sku_id);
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
            }])->whereIn('id',explode(',',$request->product_id))->get(['id','code']);
            foreach ($product as $mKey => $mValue) {
                if(count($mValue->skus)>0){
                    $choices = [];
                    foreach ($mValue->skus as $key => $value) {
                        $selected = in_array($value->id,$selectedSKU) ? true : false;
                        $label = isset($value->model) && isset($value->model->brands)?$value->model->brands->name:'';
                        $label .= isset($value->model) && isset($value->model->model)?' '.$value->model->model->name:'';
                        $label .= ' - '.$value->sku_code;
                        $choices[] = ["value" => $value->id, "label" => $label, "selected" => $selected];
                    }
                    $groupArray = ["label"=>$mValue->code, "choices"=>$choices];
                    $optionArray[] = $groupArray;
                }
            }
        }
        return self::response('ok', 'Product sku data found.',[],200,'',$optionArray);
    }
}
