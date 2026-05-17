<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Mail\NewOrderAdminMail;
use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\Product;
use App\Services\MailHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
        $shipping = 0;
        $total = $subtotal + $shipping;

        $customer = auth('customer')->user();

        return view('frontend.checkout.index', compact('cart', 'subtotal', 'shipping', 'total', 'customer'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_phone' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'shipping_address' => ['required', 'string', 'min:10'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'payment_method' => ['required', 'in:cod'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'customer_phone.regex' => 'Enter a valid 10-digit Indian mobile number.',
            'latitude.required' => 'Please pick your delivery location on the map.',
            'longitude.required' => 'Please pick your delivery location on the map.',
        ]);

        $customer = auth('customer')->user();
        $cart = session()->get('cart', []);

        if (!$customer || empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Unable to place order. Cart is empty.');
        }

        $productIds = array_map('intval', array_keys($cart));
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $subtotal = 0;
        $orderItems = [];

        foreach ($cart as $productId => $item) {
            $product = $products->get((int) $productId);

            if (!$product) {
                return back()->with('error', 'One of the cart products is no longer available.');
            }

            $qty = (int) $item['quantity'];
            if ($qty < 1 || $product->quantity < $qty) {
                return back()->with('error', "Insufficient stock for {$product->name}.");
            }

            $lineTotal = $product->price * $qty;
            $subtotal += $lineTotal;

            $orderItems[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_price' => $product->price,
                'quantity' => $qty,
                'line_total' => $lineTotal,
            ];
        }

        $shipping = 0;
        $total = $subtotal + $shipping;

        $order = DB::transaction(function () use ($customer, $request, $products, $orderItems, $subtotal, $shipping, $total) {
            $order = Order::create([
                'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                'customer_id' => $customer->id,
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => $request->customer_phone,
                'shipping_address' => $request->shipping_address,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'payment_method' => $request->payment_method,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'shipping_charge' => $shipping,
                'total_amount' => $total,
                'notes' => $request->notes,
            ]);

            foreach ($orderItems as $item) {
                $order->items()->create($item);
                $products[$item['product_id']]->decrement('quantity', $item['quantity']);
            }

            return $order;
        });

        session()->forget('cart');

        $order->load('items');

        if ($order->customer_email) {
            MailHelper::sendSafely(new OrderConfirmationMail($order), $order->customer_email);
        }

        MailHelper::sendSafely(new NewOrderAdminMail($order), config('furniture.admin_email'));

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('success', 'Order placed successfully.');
    }
}
