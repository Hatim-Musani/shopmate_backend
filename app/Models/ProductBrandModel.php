<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductBrandModel extends Model
{
    protected $guarded = [];

    public function model()
    {
        return $this->belongsTo(BrandModel::class,'model_id');
    }

    public function brands()
    {
        return $this->belongsTo(Brand::class,'brand_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function sku_list()
    {
        return $this->hasMany(ProductAttribute::class,'product_brand_model_id');
    }

    public function image_data()
    {
        return $this->belongsTo(ProductMedia::class,'product_media_id');
    }

    public function images()
    {
        return $this->hasMany(ProductMedia::class, 'product_brand_model_id', 'id');
    }
}
