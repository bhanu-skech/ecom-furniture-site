<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('frontend.cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session()->get('cart', []);

        $product = Product::where('status', 1)->findOrFail($request->product_id);
        $requestedQty = (int) $request->quantity;
        $existingQty = (int) ($cart[$product->id]['quantity'] ?? 0);

        if ($product->quantity < ($existingQty + $requestedQty)) {
            return response()->json([
                'success' => false,
                'message' => "Only {$product->quantity} units are available for {$product->name}.",
            ], 422);
        }

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $requestedQty;
        } else {
            $cart[$product->id] = [
                "name" => $product->name,
                "price" => $product->price,
                "image" => $product->image,
                "quantity" => $requestedQty
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'count' => collect($cart)->sum('quantity')
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->id])) {
            $product = Product::where('status', 1)->find($request->id);
            if (!$product) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);

                return response()->json([
                    'success' => false,
                    'message' => 'This product is no longer available.',
                ], 422);
            }

            if ($product->quantity < (int) $request->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => "Only {$product->quantity} units are available for {$product->name}.",
                    'available' => $product->quantity,
                ], 422);
            }

            $cart[$request->id]['quantity'] = (int) $request->quantity;
            session()->put('cart', $cart);
        }

        return response()->json([
            'success' => true,
            'count' => collect($cart)->sum('quantity'),
        ]);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'id' => ['required', 'integer'],
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->id])) {
            unset($cart[$request->id]);
            session()->put('cart', $cart);
        }

        return response()->json([
            'success' => true,
            'count' => collect($cart)->sum('quantity'),
        ]);
    }
}
