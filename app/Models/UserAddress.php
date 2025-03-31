<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    protected $guarded = [];

    public function state()
    {
        return $this->belongsTo(State::class,'state_id','id');
    }

    public function pincode()
    {
        return $this->belongsTo(Pincode::class,'pincode_id','id');
    }
}
