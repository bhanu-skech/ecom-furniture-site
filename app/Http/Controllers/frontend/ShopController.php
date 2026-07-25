<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\FurnitureCategory;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('q', ''));
        $sort = $request->input('sort', 'latest');

        $categories = Category::where('status', 1)
            ->withCount('activeProducts')
            ->with('activeMainCategories')
            ->orderBy('name')
            ->get();
        $mainCategories = FurnitureCategory::where('status', 1)
            ->withCount('activeSubcategories')
            ->orderBy('name')
            ->get();

        $selectedCategory = null;
        $selectedMainCategory = null;
        $productsQuery = Product::with('category')
            ->where('status', 1);

        if ($request->filled('main_category')) {
            $selectedMainCategory = FurnitureCategory::where('status', 1)
                ->where('slug', $request->main_category)
                ->firstOrFail();

            $productsQuery->whereHas('category.mainCategories', function ($query) use ($selectedMainCategory) {
                $query->where('furniture_categories.id', $selectedMainCategory->id);
            });
        }

        if ($request->filled('category')) {
            $selectedCategory = Category::where('status', 1)
                ->where('slug', $request->category)
                ->firstOrFail();

            $productsQuery->where('category_id', $selectedCategory->id);
        }

        if ($search !== '') {
            $productsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        match ($sort) {
            'price_low' => $productsQuery->orderBy('price'),
            'price_high' => $productsQuery->orderByDesc('price'),
            'popular' => $productsQuery->orderByDesc('is_popular')->latest(),
            default => $productsQuery->latest(),
        };

        $products = $productsQuery->paginate(24)->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('frontend.shop._products', compact('products'))->render(),
                'title' => $selectedCategory
                    ? $selectedCategory->name . ' Products'
                    : ($selectedMainCategory ? $selectedMainCategory->name : 'All Products'),
                'summary' => $selectedCategory
                    ? $products->total() . ' item' . ($products->total() === 1 ? '' : 's') . ' available in ' . $selectedCategory->name
                    : $products->total() . ' active product' . ($products->total() === 1 ? '' : 's') . ($selectedMainCategory ? ' available for ' . $selectedMainCategory->name : ' available'),
                'category' => $selectedCategory?->slug,
            ]);
        }

        return view('frontend.shop.index', compact('products', 'categories', 'mainCategories', 'selectedCategory', 'selectedMainCategory', 'search', 'sort'));
    }
}
