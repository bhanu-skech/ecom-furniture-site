<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('status', 1)->get();
        $productsQuery = Product::where('status', 1);

        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $productsQuery->where('category_id', $category->id);
            }
        }

        $products = $productsQuery->paginate(24);

        if ($request->ajax()) {
            return view('frontend.shop._products', compact('products'))->render();
        }

        return view('frontend.shop.index', compact('products', 'categories'));
    }
}