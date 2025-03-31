<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MasterAttributeValue extends Model
{
    protected $guarded = [];
    public static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->slug = Str::slug($model->name);
        });
    }

    public function attribute()
    {
        return $this->belongsTo(MasterAttribute::class,'attribute_id','id');
    }
}
