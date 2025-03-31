<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderReview extends Model
{
    protected $guarded = [];

    function user_data(){
        return $this->belongsTo(User::class,'user_id','id');
    }

    function sku(){
        return $this->belongsTo(ProductAttribute::class,'product_attribute_id','id');
    }
}
