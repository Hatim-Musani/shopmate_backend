<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductMedia extends Model
{
    protected $table = 'product_medias';
    protected $guarded = [];

    public function media_attribute()
    {
        return $this->hasMany(ProductMediaAttribute::class,'product_media_id','id');
    }

    public function model()
    {
        return $this->belongsTo(ProductBrandModel::class, 'product_brand_model_id', 'id');
    }

    public function imageAttributes()
    {
        return $this->hasMany(ProductMediaAttribute::class, 'product_media_id');
    }

    public function getTransformedMediaAttributes($mediaAttributes)
    {
        return collect($mediaAttributes)->map(function ($media) {
            if (isset($media['attribute_data']['attributes'])) {
                $media['attribute_data']['attributes'] = collect($media['attribute_data']['attributes'])->map(function ($att) {
                    $attributeMaster = MasterAttribute::find($att['id']);
                    $attributeValue = MasterAttributeValue::find($att['value']);

                    return [
                        'attribute_id' => $attributeMaster->id ?? null,
                        'attribute_name' => $attributeMaster->name ?? null,
                        'attribute_value_id' => $attributeValue->id ?? null,
                        'attribute_value' => $attributeValue->title ?? null,
                    ];
                })->toArray();
            }
            return $media;
        })->toArray();
    }
}
