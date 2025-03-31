<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetails extends Model
{
    protected $table = 'order_details';

    protected $guarded = [];
    function order_header(){
        return $this->belongsTo(OrderHeader::class,'order_header_id','id');
    }

    function order_review(){
        return $this->hasOne(OrderReview::class,'order_details_id','id');
    }

    function sku(){
        return $this->belongsTo(ProductAttribute::class,'product_attribute_id','id');
    }
}
