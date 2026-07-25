<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class productController extends Controller
{
    public function show(Product $product)
    {
        $product->load(['category', 'images']);

        // security: only active products
        abort_if($product->status != 1, 404);

        // related products (same category)
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 1)
            ->take(4)
            ->get();

        return view('frontend.product.show', compact('product', 'relatedProducts'));
    }
}
