<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrandModel extends Model
{
    protected $table = 'models';

    protected $guarded = [];

    public function brand()
    {
        return $this->belongsTo(Brand::class,'brand_id');
    }

    public function productModels()
    {
        return $this->hasMany(ProductBrandModel::class,'model_id');
    }
}
