<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\ShopSearchParser;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __construct(
        private ShopSearchParser $parser
    ) {}

    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        if ($q === '') {
            return redirect()->route('shop')->with('info', 'Type something to search.');
        }

        $parsed = $this->parser->parse($q);

        $hasPrice = $parsed['max_price'] !== null
            || $parsed['min_price'] !== null
            || ($parsed['between_min'] !== null && $parsed['between_max'] !== null);
        $hasTokens = count($parsed['tokens']) > 0;

        if (!$hasPrice && !$hasTokens) {
            return redirect()->route('shop')->with('info', 'Add a product name, category, or price (e.g. bed under 10000).');
        }

        $baseQuery = function () use ($parsed) {
            $query = Product::query()
                ->where('status', 1)
                ->with('category');

            if ($parsed['between_min'] !== null && $parsed['between_max'] !== null) {
                $lo = min($parsed['between_min'], $parsed['between_max']);
                $hi = max($parsed['between_min'], $parsed['between_max']);
                $query->whereBetween('price', [$lo, $hi]);
            }

            if ($parsed['max_price'] !== null) {
                $query->where('price', '<=', $parsed['max_price']);
            }

            if ($parsed['min_price'] !== null) {
                $query->where('price', '>=', $parsed['min_price']);
            }

            if (count($parsed['tokens']) > 0) {
                $query->where(function ($outer) use ($parsed) {
                    foreach ($parsed['tokens'] as $token) {
                        $like = '%' . $token . '%';
                        $outer->orWhere(function ($sub) use ($like, $token) {
                            $sub->where('name', 'like', $like)
                                ->orWhere('slug', 'like', $like)
                                ->orWhereHas('category', function ($cat) use ($like, $token) {
                                    $cat->where('name', 'like', $like)
                                        ->orWhere('slug', 'like', '%' . $token . '%');
                                });
                        });
                    }
                });
            }

            return $query;
        };

        $productsQuery = $baseQuery();

        // Prefer results closest to max budget when "under" style search
        if ($parsed['max_price'] !== null && $parsed['max_price'] > 0) {
            $productsQuery->orderByRaw('ABS(price - ?) ASC', [$parsed['max_price']])
                ->orderBy('price');
        } else {
            $productsQuery->orderBy('name');
        }

        $products = $productsQuery->paginate(24)->withQueryString();

        $nearbyProducts = collect();
        if ($parsed['max_price'] !== null && $parsed['max_price'] > 0) {
            $ceiling = $parsed['max_price'];
            $upper = (int) round($ceiling * 1.25);

            $nearQuery = Product::query()
                ->where('status', 1)
                ->with('category')
                ->where('price', '>', $ceiling)
                ->where('price', '<=', max($upper, $ceiling + 1));

            if (count($parsed['tokens']) > 0) {
                $nearQuery->where(function ($outer) use ($parsed) {
                    foreach ($parsed['tokens'] as $token) {
                        $like = '%' . $token . '%';
                        $outer->orWhere(function ($sub) use ($like, $token) {
                            $sub->where('name', 'like', $like)
                                ->orWhere('slug', 'like', $like)
                                ->orWhereHas('category', function ($cat) use ($like, $token) {
                                    $cat->where('name', 'like', $like)
                                        ->orWhere('slug', 'like', '%' . $token . '%');
                                });
                        });
                    }
                });
            }

            $nearbyProducts = $nearQuery
                ->orderByRaw('ABS(price - ?) ASC', [$ceiling])
                ->limit(12)
                ->get();
        }

        $relatedProducts = collect();
        if ($products->total() === 0) {
            $relatedProducts = $this->relatedProducts($parsed);
        }

        $categories = Category::where('status', 1)->get();
        $searchQuery = $q;
        $parsedMeta = $parsed;

        return view('frontend.search.index', compact(
            'products',
            'nearbyProducts',
            'relatedProducts',
            'categories',
            'searchQuery',
            'parsedMeta'
        ));
    }

    /**
     * Suggested products when the main query returns nothing.
     */
    private function relatedProducts(array $parsed)
    {
        $query = Product::query()
            ->where('status', 1)
            ->with('category');

        if (count($parsed['tokens']) > 0) {
            $query->where(function ($outer) use ($parsed) {
                foreach ($parsed['tokens'] as $token) {
                    $like = '%' . $token . '%';
                    $outer->orWhere(function ($sub) use ($like, $token) {
                        $sub->where('name', 'like', $like)
                            ->orWhere('slug', 'like', $like)
                            ->orWhereHas('category', function ($cat) use ($like, $token) {
                                $cat->where('name', 'like', $like)
                                    ->orWhere('slug', 'like', '%' . $token . '%');
                            });
                    });
                }
            });
        }

        $results = $query->orderByDesc('is_popular')->orderBy('name')->limit(12)->get();

        if ($results->isNotEmpty()) {
            return $results;
        }

        return Product::query()
            ->where('status', 1)
            ->with('category')
            ->orderByDesc('is_popular')
            ->orderBy('name')
            ->limit(12)
            ->get();
    }
}
