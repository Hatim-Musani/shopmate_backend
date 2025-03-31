<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderRefund extends Model
{
    protected $guarded = [];

    protected $casts = [
        'response_json' => 'json',
    ];

    function order_header(){
        return $this->belongsTo(OrderHeader::class,'order_header_id','id');
    }
}
