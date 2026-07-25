<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function index()
    {
        $orders = Order::query()->latest()->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function createOffline()
    {
        $products = Product::query()
            ->where('status', 1)
            ->orderBy('name')
            ->get(['id', 'name', 'price', 'quantity']);

        return view('admin.orders.offline-create', compact('products'));
    }

    public function storeOffline(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:20'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'shipping_address' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:cash,upi,card,bank_transfer,cod'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'product_ids' => ['required', 'array', 'min:1'],
            'product_ids.*' => ['required', 'exists:products,id'],
            'quantities' => ['required', 'array', 'min:1'],
            'quantities.*' => ['required', 'integer', 'min:1'],
            'prices' => ['required', 'array', 'min:1'],
            'prices.*' => ['required', 'numeric', 'min:0'],
        ]);

        if (count($data['product_ids']) !== count($data['quantities']) || count($data['product_ids']) !== count($data['prices'])) {
            return back()->withInput()->withErrors(['items' => 'Please complete all bill item rows.']);
        }

        try {
            $order = DB::transaction(function () use ($data) {
                $customer = $this->findOrCreateOfflineCustomer($data);
                $products = Product::query()
                    ->whereIn('id', $data['product_ids'])
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $items = [];
                $subtotal = 0;
                $requestedQuantities = [];

                foreach ($data['product_ids'] as $index => $productId) {
                    $requestedQuantities[(int) $productId] = ($requestedQuantities[(int) $productId] ?? 0)
                        + (int) $data['quantities'][$index];
                }

                foreach ($requestedQuantities as $productId => $quantity) {
                    $product = $products->get($productId);
                    if (!$product) {
                        throw new \RuntimeException('Selected product was not found.');
                    }

                    if ($product->quantity < $quantity) {
                        throw new \RuntimeException($product->name . ' has only ' . $product->quantity . ' in stock.');
                    }
                }

                foreach ($data['product_ids'] as $index => $productId) {
                    $product = $products->get((int) $productId);
                    $quantity = (int) $data['quantities'][$index];
                    $price = (float) $data['prices'][$index];

                    $lineTotal = $price * $quantity;
                    $subtotal += $lineTotal;

                    $items[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_price' => $price,
                        'quantity' => $quantity,
                        'line_total' => $lineTotal,
                    ];

                    $product->decrement('quantity', $quantity);
                }

                $discount = min((float) ($data['discount_amount'] ?? 0), $subtotal);
                $total = max(0, $subtotal - $discount);

                $order = Order::create([
                    'order_number' => $this->generateOrderNumber('OFF'),
                    'sale_channel' => 'offline',
                    'invoice_number' => $this->generateInvoiceNumber(),
                    'billed_at' => now(),
                    'customer_id' => $customer->id,
                    'customer_name' => $customer->name,
                    'customer_email' => $customer->email,
                    'customer_phone' => $customer->phone,
                    'shipping_address' => $data['shipping_address'] ?: 'In-store sale',
                    'payment_method' => $data['payment_method'],
                    'status' => 'delivered',
                    'subtotal' => $subtotal,
                    'shipping_charge' => 0,
                    'discount_amount' => $discount,
                    'total_amount' => $total,
                    'notes' => $data['notes'] ?? null,
                ]);

                foreach ($items as $item) {
                    $order->items()->create($item);
                }

                return $order;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['items' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.orders.invoice', $order)
            ->with('success', 'Offline bill created successfully.');
    }

    public function show(Order $order)
    {
        $order->load('items.product');

        return view('admin.orders.view', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => ['required', 'in:pending,confirmed,shipped,delivered,cancelled'],
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Order status updated.');
    }

    public function invoice(Order $order)
    {
        $order->load('items.product', 'customer');
        $this->ensureInvoice($order);

        return view('admin.orders.invoice', compact('order'));
    }

    private function findOrCreateOfflineCustomer(array $data): Customer
    {
        $query = Customer::query();

        if (!empty($data['customer_email'])) {
            $existing = (clone $query)->where('email', $data['customer_email'])->first();
            if ($existing) {
                return tap($existing)->update([
                    'name' => $data['customer_name'],
                    'phone' => $data['customer_phone'] ?: $existing->phone,
                    'is_verified' => true,
                    'is_active' => true,
                ]);
            }
        }

        if (!empty($data['customer_phone'])) {
            $existing = Customer::query()->where('phone', $data['customer_phone'])->first();
            if ($existing) {
                return tap($existing)->update([
                    'name' => $data['customer_name'],
                    'email' => $data['customer_email'] ?: $existing->email,
                    'is_verified' => true,
                    'is_active' => true,
                ]);
            }
        }

        return Customer::create([
            'name' => $data['customer_name'],
            'email' => $data['customer_email'] ?: null,
            'phone' => $data['customer_phone'] ?: null,
            'password' => null,
            'is_verified' => true,
            'is_active' => true,
        ]);
    }

    private function ensureInvoice(Order $order): void
    {
        if ($order->invoice_number && $order->billed_at) {
            return;
        }

        $order->update([
            'invoice_number' => $order->invoice_number ?: $this->generateInvoiceNumber(),
            'billed_at' => $order->billed_at ?: now(),
        ]);
    }

    private function generateOrderNumber(string $prefix = 'ORD'): string
    {
        do {
            $number = $prefix . '-' . now()->format('Ymd') . '-' . random_int(1000, 9999);
        } while (Order::query()->where('order_number', $number)->exists());

        return $number;
    }

    private function generateInvoiceNumber(): string
    {
        do {
            $number = 'INV-' . now()->format('Ymd') . '-' . random_int(1000, 9999);
        } while (Order::query()->where('invoice_number', $number)->exists());

        return $number;
    }
}
