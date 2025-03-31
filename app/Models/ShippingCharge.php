<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingCharge extends Model
{
    protected $guarded = [];
    protected $table = 'shipping_charges';

    public function state()
    {
        return $this->belongsTo(State::class,'state_id','id');
    }
}
