<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Services\FurnitureCategoryCatalog;

class CategoryPageController extends Controller
{
    public function index()
    {
        $categories = collect(FurnitureCategoryCatalog::all())
            ->map(function (array $item) {
                $item['url'] = FurnitureCategoryCatalog::shopUrlFor($item);

                return $item;
            });

        return view('frontend.categories.index', compact('categories'));
    }
}
