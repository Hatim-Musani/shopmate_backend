<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $guarded = [];
    public static function boot()
    {
        parent::boot();

        static::saving(function ($category) {
            $category->slug = Str::slug($category->name);
        });
    }

    public function sub_category()
    {
        return $this->hasMany(Category::class,'parent_id','id');
    }

    public function parent_category()
    {
        return $this->belongsTo(Category::class,'parent_id','id');
    }

    public function childs()
    {
        return $this->sub_category()->select('code','name','id','parent_id','slug')->with('childs');
    }

    public function ancestors()
    {
        return $this->parent_category()->select('code','name','id','parent_id','slug')->with('ancestors');
    }
}
