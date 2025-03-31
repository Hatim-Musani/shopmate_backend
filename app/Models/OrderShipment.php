<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderShipment extends Model
{
    protected $guarded = [];

    function order_header(){
        return $this->belongsTo(OrderHeader::class,'order_header_id','id');
    }
}
