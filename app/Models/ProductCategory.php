<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    protected $guarded = [];

    public function categories()
    {
        return $this->belongsTo(Category::class, 'product_id', 'category_id');
    }
}
