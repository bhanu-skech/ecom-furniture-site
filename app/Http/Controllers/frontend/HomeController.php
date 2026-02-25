<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', 1)
            ->orderBy('name')
            ->get();

        $popularProducts = Product::where('status', 1)
            ->where('is_popular', 1)
            ->latest()
            ->take(20)
            ->get();

        return view('frontend.index', compact('categories', 'popularProducts'));
    }
}