<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $guarded = [];
    public static function boot()
    {
        parent::boot();

        static::saving(function ($product) {
            $product->slug = Str::slug($product->name);
        });
        static::saved(function ($model) {
            if (!$model->code) {
                $model->code = 'P' . str_pad($model->id, 4, '0', STR_PAD_LEFT);
                $model->save();
            }
        });
    }

    public function map_category()
    {
        return $this->hasMany(ProductCategory::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_categories', 'product_id', 'category_id');
    }

    public function product_models(){
        return $this->hasMany(ProductBrandModel::class,'product_id');
    }

    public function skus(){
        return $this->hasMany(ProductAttribute::class,'product_id');
    }

    public function order_review(){
        return $this->hasMany(OrderReview::class,'product_id');
    }
}
