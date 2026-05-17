<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('shop'), 'priority' => '0.9'],
            ['loc' => route('categories'), 'priority' => '0.9'],
            ['loc' => route('about'), 'priority' => '0.7'],
            ['loc' => route('contact'), 'priority' => '0.7'],
        ];

        foreach (Category::where('status', 1)->get() as $category) {
            $urls[] = [
                'loc' => route('shop', ['category' => $category->slug]),
                'priority' => '0.8',
            ];
        }

        foreach (Product::where('status', 1)->get(['id']) as $product) {
            $urls[] = [
                'loc' => route('product.show', $product),
                'priority' => '0.7',
            ];
        }

        $xml = view('sitemap', compact('urls'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
