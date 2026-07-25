<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class FurnitureCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'image',
        'status',
    ];

    protected static function booted()
    {
        static::saving(function ($category) {
            $category->slug = Str::slug($category->name);
        });
    }

    public function subcategories()
    {
        return $this->belongsToMany(Category::class, 'category_furniture_category')
            ->withTimestamps();
    }

    public function activeSubcategories()
    {
        return $this->belongsToMany(Category::class, 'category_furniture_category')
            ->where('categories.status', 1)
            ->withTimestamps();
    }
}
