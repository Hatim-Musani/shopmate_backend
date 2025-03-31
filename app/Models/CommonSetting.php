<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommonSetting extends Model
{
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = [
        'pickup_address' => 'json'
    ];
}
