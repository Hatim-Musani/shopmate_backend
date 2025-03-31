<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderHeader extends Model
{
    protected $table = 'order_header';

    protected $guarded = [];

    function order_details(){
        return $this->hasMany(OrderDetails::class);
    }

    function details(){
        return $this->hasMany(OrderDetails::class);
    }

    function order_tax(){
        return $this->hasMany(OrderTax::class);
    }
    function coupon_data(){
        return $this->belongsTo(OrderDiscountCoupon::class,'coupon_code','id');
    }

    function transaction(){
        return $this->belongsTo(TransactionLog::class,'transaction_id','id');
    }

    function order_status(){
        return $this->belongsTo(OrderStatus::class,'status','status_code');
    }

    function order_shipment(){
        return $this->belongsTo(OrderShipment::class,'id','order_header_id');
    }

    function billing(){
        return $this->belongsTo(OrderAddress::class,'billing_id','id');
    }

    function shipping(){
        return $this->belongsTo(OrderAddress::class,'shipping_id','id');
    }

    function invoice(){
        return $this->hasOne(OrderInvoice::class,'order_header_id','id');
    }

    function refunds(){
        return $this->hasMany(OrderRefund::class);
    }

    function user(){
        return $this->belongsTo(User::class,'user_id','id');
    }
}
