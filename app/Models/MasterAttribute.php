<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MasterAttribute extends Model
{
    protected $guarded = [];
    public static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->slug = Str::slug($model->name);
        });
    }

    public function values()
    {
        return $this->hasMany(MasterAttributeValue::class,'attribute_id','id');
    }

    public function category()
    {
        return $this->hasMany(CategoryAttribute::class,'attribute_id','id');
    }
}
