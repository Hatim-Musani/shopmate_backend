<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $guarded = [];

    public function sku_data()
    {
        return $this->belongsTo(ProductAttribute::class, 'product_attribute_id');
    }
}
