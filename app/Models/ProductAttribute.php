<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ProductAttribute extends Model
{
    protected $guarded = [];

    protected $casts = [
        'attributes' => 'json'
    ];

    public function getAttributesDetailsAttribute()
    {
        $decodedAttributes = json_decode($this->attributes['attributes'], true);
        return collect($decodedAttributes)->map(function ($att) {
            $attributeMaster = MasterAttribute::find($att['id']);
            $attributeValue = MasterAttributeValue::find($att['value']);
            $allAttributeValue = MasterAttributeValue::where('attribute_id',$att['id'])->select('id','title','attribute_id',DB::raw('IF(id='.$attributeValue->id.',1,0) as selected'))->get();

            return [
                'attribute_id' => $attributeMaster->id ?? null,
                'attribute_name' => $attributeMaster->name ?? null,
                'attribute_value_id' => $attributeValue->id ?? null,
                'attribute_value' => $attributeValue->title ?? null,
                'other_value'=> $allAttributeValue
            ];
        });
    }

    public function getAttributesDetailsOnlyAttribute()
    {
        $decodedAttributes = json_decode($this->attributes['attributes'], true);
        return collect($decodedAttributes)->map(function ($att) {
            $attributeMaster = MasterAttribute::find($att['id']);
            $attributeValue = MasterAttributeValue::find($att['value']);

            return [
                'attribute_id' => $attributeMaster->id ?? null,
                'attribute_name' => $attributeMaster->name ?? null,
                'attribute_value_id' => $attributeValue->id ?? null,
                'attribute_value' => $attributeValue->title ?? null
            ];
        });
    }

    public function media_list()
    {
        return $this->hasMany(ProductMediaAttribute::class,'product_attribute_id');
    }

    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    public function wishlist()
    {
        return $this->hasOne(Wishlist::class);
    }

    public function model()
    {
        return $this->belongsTo(ProductBrandModel::class, 'product_brand_model_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
