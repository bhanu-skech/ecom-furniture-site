<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'image',
        'status',
    ];

    protected static function booted()
    {
        static::creating(function ($category) {
            $category->slug = Str::slug($category->name);
        });

        static::updating(function ($category) {
            $category->slug = Str::slug($category->name);
        });
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function activeProducts()
    {
        return $this->hasMany(Product::class)->where('status', 1);
    }

    public function mainCategories()
    {
        return $this->belongsToMany(FurnitureCategory::class, 'category_furniture_category')
            ->withTimestamps();
    }

    public function activeMainCategories()
    {
        return $this->belongsToMany(FurnitureCategory::class, 'category_furniture_category')
            ->where('furniture_categories.status', 1)
            ->withTimestamps();
    }
}
