<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductMediaAttribute extends Model
{
    protected $table = 'product_media_attributes';

    protected $guarded = [];

    public function attribute_data()
    {
        return $this->belongsTo(ProductAttribute::class,'product_attribute_id','id');
    }

    public function media()
    {
        return $this->belongsTo(ProductMedia::class, 'product_media_id');
    }

    // protected $appends = ['attributes_details_only'];

    public function getAttributesDetailsOnlyAttribute()
    {
        if (isset($this->attribute_data->attributes)) {
            $decodedAttributes = $this->attribute_data->attributes; // Already an array
            dd($this);

            return collect($decodedAttributes)->map(function ($att) {
                $attributeMaster = MasterAttribute::find($att['id']);
                $attributeValue = MasterAttributeValue::find($att['value']);

                return [
                    'attribute_id' => $attributeMaster->id ?? null,
                    'attribute_name' => $attributeMaster->name ?? null,
                    'attribute_value_id' => $attributeValue->id ?? null,
                    'attribute_value' => $attributeValue->title ?? null
                ];
            })->toArray(); // Convert the collection back to an array
        }

        return [];
    }
}
