<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\FurnitureCategory;

class CategoryPageController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', 1)
            ->withCount('activeProducts')
            ->with('activeMainCategories')
            ->orderBy('name')
            ->get();
        $mainCategories = FurnitureCategory::where('status', 1)
            ->with(['activeSubcategories' => function ($query) {
                $query->withCount('activeProducts')->orderBy('name');
            }])
            ->withCount('activeSubcategories')
            ->orderBy('name')
            ->get();

        return view('frontend.categories.index', compact('categories', 'mainCategories'));
    }
}
