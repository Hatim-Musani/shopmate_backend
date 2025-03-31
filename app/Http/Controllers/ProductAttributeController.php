<?php

namespace App\Http\Controllers;

use App\Models\MasterAttribute;
use App\Models\MasterAttributeValue;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductBrandModel;
use App\Models\ProductMedia;
use App\Models\ProductMediaAttribute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProductAttributeController extends Controller
{
    public $title = "Varients";

    function attribute_form($id)
    {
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

        $attribute = ProductAttribute::where('product_brand_model_id',$id)->orderBy('is_default','desc')->get(['id','product_id','sku_code','quantity','price','is_active','is_default']);

        $pagetitle = "Manage Varients";

        $response = [
            'data' => $data,
            'title' => $pagetitle,
            'attribute' => $attribute
        ];
        // return $response;
        return view('product_attribute.form', $response);
    }

    function attribute_add_form($id){
        $attribute = MasterAttribute::whereHas('values')->get(['id','name']);

        $pagetitle = "Add Varients";

        $response = [
            'id' => $id,
            'title' => $pagetitle,
            'attribute' => $attribute
        ];
        return view('product_attribute.add_form', $response);
    }

    function add_form_row(Request $request){
        $data = ProductBrandModel::find($request->ID,['id','product_id','price']);
        if (empty($data)) {
            return self::response('error', 'Model not found.', [], 400);
        }
        $itemCount = $request->itemCount+1;
        $attribute = MasterAttribute::whereHas('values')->get(['id','name']);
        $row = view('product_attribute.single_item', ['attribute' => $attribute,'itemCount'=>$itemCount,'id'=>$request->ID,'default_price'=>$data->price])->render();
        return self::response('ok', 'Line added successfully.', [], 200,'',['html'=>$row,'itemCount'=>$itemCount]);
    }

    function add_item_row(Request $request){
        $validator = Validator::make($request->all(), [
            'attribute_id' => [
                'required',
                'array',
                function ($attribute, $value, $fail) use($request) {
                    foreach ($value[$request->requestedRow] as $key => $id) {
                        if (is_null($id) || empty($id)) {
                            $fail("Please select previous attributes first.");
                        }
                    }
                },
            ]
        ]);
        if ($validator->fails()) {
            return self::response('error', $validator->errors()->first(),[],400);
        }

        $currentAttribute = $request->attribute_id[$request->requestedRow];
        $itemCount = $request->requestedRow;
        $attribute = MasterAttribute::whereNotIn('id',$currentAttribute)->whereHas('values')->get(['id','name']);
        if($attribute->isNotEmpty()){
            $row = view('product_attribute.single_table_item', ['attribute' => $attribute,'itemCount'=>$itemCount,'itemIndex'=>count($currentAttribute),'id'=>$request->ID])->render();
            return self::response('ok', 'Line added successfully.', [], 200,'',['html'=>$row,'rowCount'=>$itemCount]);
        }
        return self::response('error', 'No attributes remain.', [], 400);
    }

    function get_attribute_value(Request $request){
        $requestedAttr = $request->requestedAttr;
        // $attribute = MasterAttribute::select('id','name')->find($requestedAttr);
        // $attributeOption = '<option value="'.$attribute->id.'">'.$attribute->name.'</option>';
        $values = MasterAttributeValue::where('attribute_id',$requestedAttr)->get(['id','title','attribute_id']);

        if($values->isNotEmpty()){
            $option = '<option value="">--SELECT--</option>';
            foreach ($values as $key => $val) {
                $option .= '<option value="'.$val->id.'">'.$val->title.'</option>';
            }
            return self::response('ok', 'Data found.', [], 200,'',
            [
                'values'=>$option,
                // 'main'=>$attributeOption
            ]);
        }
    }

    function submit_add_attribute(Request $request){
        if ($request->isMethod('POST')) {
            $validator = Validator::make($request->all(), [
                'ID' => 'required',
                'sku_code' => [
                    'required',
                    'array',
                    function ($field, $values, $fail) {
                        $cnt = 1;
                        foreach ($values as $index => $value) {
                            if (empty($value)) {
                                $fail("Item " . ($cnt) . " - SKU code required.");
                            }
                            $cnt++;
                        }
                    },
                ],
                'quantity' => [
                    'required',
                    'array',
                    function ($field, $values, $fail) use ($request) {
                        $this->validateArrayField($values, $request->sku_code, $fail, "Quantity required.");
                    },
                ],
                'price' => [
                    'required',
                    'array',
                    function ($field, $values, $fail) use ($request) {
                        $this->validateArrayField($values, $request->sku_code, $fail, "Price required.");
                    },
                ],
                'attribute_id' => [
                    'required',
                    'array',
                    function ($field, $values, $fail) use ($request) {
                        foreach ($values as $index => $attributes) {
                            $code = $request->sku_code[$index] ?? 'Item';
                            foreach ($attributes as $attribute) {
                                if (empty($attribute)) {
                                    $fail("$code - Please select attribute type.");
                                }
                            }
                        }
                    },
                ],
                'attribute_value_id' => [
                    'required',
                    'array',
                    function ($field, $values, $fail) use ($request) {
                        foreach ($values as $index => $attributeValues) {
                            $code = $request->sku_code[$index] ?? 'Item';
                            foreach ($attributeValues as $value) {
                                if (empty($value)) {
                                    $fail("$code - Please select attributes value.");
                                }
                            }
                        }
                    },
                ],
            ], [
                'sku_code.required' => 'Please add at least one data.',
                'attribute_id.required' => 'Please add at least one data.',
            ]);

            if ($validator->fails()) {
                return self::response('error', $validator->errors()->first(), [], 400);
            }

            $product_model = ProductBrandModel::select('id','product_id')->find($request->ID);

            if(empty($product_model)){
                return self::response('error', 'Product model not found.', [], 400);
            }

            foreach ($request->sku_code as $key => $value) {
                $attribute_id = $request->attribute_id[$key];
                $attribute_value_id = $request->attribute_value_id[$key];

                $query = ProductAttribute::select('*')->where('product_brand_model_id',$request->ID);
                foreach ($attribute_value_id as $sub) {
                    $query->whereJsonContains('attributes', [['value' => $sub]]);
                }
                $attributes = $query->get();
                if($attributes->isNotEmpty()){
                    return self::response('error', "$value - Another sku available with same attributes.", [], 400);
                }
            }

            $attribute_data = [];

            foreach ($request->sku_code as $key => $value) {
                $quantity = $request->quantity[$key];
                $price = $request->price[$key];
                $attribute_id = $request->attribute_id[$key];
                $attribute_value_id = $request->attribute_value_id[$key];

                $attribute_data[] = [
                    'product_id' => $product_model->product_id,
                    'product_brand_model_id' => $product_model->id,
                    'sku_code' => $value,
                    'quantity' => $quantity,
                    'price' => $price,
                    'attributes' => json_encode($this->mergeArraysByIndex($attribute_id,$attribute_value_id)),
                    'created_by' => Auth::id(),
                    'created_at' => date('Y-m-d h:i:s'),
                ];
            }

            $query = ProductAttribute::insert($attribute_data);
            if($query){
                return self::response('ok', 'Attributes added into product successfully.', [], 200,route('product.attribute', $product_model->id));
            }else{
                return self::response('error', 'Attributes not added into product.', [], 400);
            }
        } else {
            return self::response('error', 'Invalid method', [], 400);
        }
    }

    private function validateArrayField($values, $skuCodes, $fail, $message)
    {
        foreach ($values as $index => $value) {
            $code = $skuCodes[$index] ?? 'Item';
            if ($value =='' || $value<0) {
                $fail("$code - $message");
            }
        }
    }

    function mergeArraysByIndex($attributeId, $attributeValueId) {
        return array_map(function($id, $value) {
            return ['id' => $id, 'value' => $value];
        }, $attributeId, $attributeValueId);
    }

    function set_default($id,$sub_id)
    {
        $data = ProductAttribute::find($sub_id,['id','is_default']);
        if (empty($data)) {
            return self::response('error', 'SKU not found.', [], 404);
        }

        $model = ProductBrandModel::find($id,['id']);
        if (empty($model)) {
            return self::response('error', 'Product model not found.', [], 404);
        }

        ProductAttribute::where('product_brand_model_id',$id)->update(['is_default'=>0]);

        $affectedRows = $data->update([
            'is_default' => 1
        ]);
        if ($affectedRows > 0) {
            return self::response('ok', 'SKU set as default successfully.', [], 200,route('product.attribute', $id));
        } else {
            return self::response('error', 'SKU not set as default.', [], 404);
        }
    }

    function update_attribute_form(Request $request)
    {
        if ($request->isMethod('POST')) {
            $id = $request->ID;
            $validator = Validator::make($request->all(), [
                'ID' => 'required',
                'sku_code' => [
                    'required',
                    'array',
                    function ($field, $values, $fail) {
                        $cnt = 1;
                        foreach ($values as $index => $value) {
                            if (empty($value)) {
                                $fail("Item " . ($cnt) . " - SKU code required.");
                            }
                            $cnt++;
                        }
                    },
                ],
                'quantity' => [
                    'required',
                    'min:0',
                    'array',
                    function ($field, $values, $fail) use ($request) {
                        $this->validateArrayField($values, $request->sku_code, $fail, "Quantity required.");
                    },
                ],
                'price' => [
                    'required',
                    'array',
                    function ($field, $values, $fail) use ($request) {
                        $this->validateArrayField($values, $request->sku_code, $fail, "Price required.");
                    },
                ]
            ],
            [
                'ID.required' => 'key not found',
            ]);
            if ($validator->fails()) {
                return self::response('error', $validator->errors()->first(),[],400);
            }

            $product = ProductBrandModel::select('id')->find($id);

            if (empty($product)) {
                return self::response('error', 'Product model not found.', [], 404);
            }

            foreach ($request->sku_code as $key => $value) {
                $model_data = [
                    'sku_code' => $value,
                    'price' => $request->price[$key],
                    'quantity' => $request->quantity[$key],
                    'is_active' => isset($request->is_active[$key])??0,
                    'updated_by' => Auth::id()
                ];

                ProductAttribute::find($key)->update($model_data);
            }
            return self::response('ok', 'Attributes data updated successfully.', [], 200,route('product.attribute', $id));
        } else {
            return self::response('error', 'Invalid method', [], 400);
        }
    }

    function get_attribute($id,$sub_id)
    {
        $data = ProductAttribute::find($sub_id,['id','attributes']);
        if (empty($data)) {
            return self::response('error', 'SKU not found.', [], 404);
        }

        $model = ProductBrandModel::find($id,['id']);
        if (empty($model)) {
            return self::response('error', 'Product model not found.', [], 404);
        }

        $details = $data->attributes_details;
        $html = view('product_attribute.attribute_edit_table', ['details' => $details,'itemIndex'=>count($details),'id'=>$id,'sub_id'=>$sub_id])->render();
        return self::response('ok', 'Attributes details found.', [], 200,'',$html);
    }

    function save_attribute(Request $request,$id){
        if ($request->isMethod('POST')) {
            $validator = Validator::make($request->all(), [
                'ID' => 'required',
                'attribute_id' => [
                    'required',
                    'array',
                    function ($field, $values, $fail) use ($request) {
                        foreach ($values as $index => $attributes) {
                            foreach ($attributes as $attribute) {
                                if (empty($attribute)) {
                                    $fail("Please select attribute type.");
                                }
                            }
                        }
                    },
                ],
                'attribute_value_id' => [
                    'required',
                    'array',
                    function ($field, $values, $fail) use ($request) {
                        foreach ($values as $index => $attributeValues) {
                            foreach ($attributeValues as $value) {
                                if (empty($value)) {
                                    $fail("Please select attributes value.");
                                }
                            }
                        }
                    },
                ],
            ], [
                'attribute_id.required' => 'Please add at least one data.',
            ]);

            if ($validator->fails()) {
                return self::response('error', $validator->errors()->first(), [], 400);
            }

            $product_attribute = ProductAttribute::select('id')->find($request->ID);

            if(empty($product_attribute)){
                return self::response('error', 'SKU not found.', [], 400);
            }

            $attribute_id = $request->attribute_id[0];
            $attribute_value_id = $request->attribute_value_id[0];

            $attribute_data = [
                'attributes' => $this->mergeArraysByIndex($attribute_id,$attribute_value_id),
                'updated_by' => Auth::id()
            ];

            $query = $product_attribute->update($attribute_data);
            if($query){
                return self::response('ok', 'Attributes updated successfully.', [], 200,route('product.attribute', $id));
            }else{
                return self::response('error', 'Attributes not updated successfully.', [], 400);
            }
        } else {
            return self::response('error', 'Invalid method', [], 400);
        }
    }

    function delete($id,$sub_id)
    {
        $data = ProductAttribute::find($sub_id,['id','attributes']);
        if (empty($data)) {
            return self::response('error', 'SKU not found.', [], 404);
        }

        $model = ProductBrandModel::find($id,['id']);
        if (empty($model)) {
            return self::response('error', 'Product model not found.', [], 404);
        }

        $media_attribute = ProductMediaAttribute::where('product_attribute_id',$sub_id)->get(['id','product_attribute_id','product_media_id']);

        $media_id = collect($media_attribute)->pluck('product_media_id')->unique()->values();


        $media = ProductMedia::whereIn('id',$media_id)->with(['media_attribute'=>function($q) use($sub_id){
            $q->where('product_attribute_id','!=',$sub_id);
        }])->get(['id','media_type','media_url']);

        ProductMediaAttribute::where('product_attribute_id',$sub_id)->delete();

        foreach ($media as $key => $value) {
            if(isset($value->media_attribute) && count($value->media_attribute) == 0)
            {
                deleteFile($value->media_url, getConst('PRODUCT_DIR'));
                ProductMedia::find($value->id)->delete();
            }
        }

        $affectedRows = $data->delete();
        if ($affectedRows > 0) {
            return self::response('ok', 'SKU deleted successfully.', [], 200,route('product.attribute', $id));
        } else {
            return self::response('error', 'SKU not deleted.', [], 404);
        }
    }
}
