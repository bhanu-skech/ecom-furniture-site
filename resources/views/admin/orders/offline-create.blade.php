@extends('admin.layouts.admin')

@section('title','Create Offline Bill')

@section('content')

<div class="product-edit-page">
    <div class="order-head mb-3">
        <div>
            <h4>Create Offline Bill</h4>
            <p>Record an in-store sale and print a customer invoice.</p>
        </div>

        <div class="product-detail-actions">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    @if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.orders.offline.store') }}" data-offline-bill-form>
        @csrf

        <div class="offline-bill-layout">
            <div class="product-edit-card">
                <div class="product-edit-card-head">
                    <span class="product-edit-icon"><i class="bi bi-person"></i></span>
                    <div>
                        <h6>Customer Details</h6>
                        <p>Use phone or email to connect this bill with a customer profile.</p>
                    </div>
                </div>

                <div class="product-form-grid">
                    <div class="product-form-field">
                        <label>Customer Name</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="form-control" required>
                    </div>
                    <div class="product-form-field">
                        <label>Phone</label>
                        <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" class="form-control">
                    </div>
                    <div class="product-form-field">
                        <label>Email</label>
                        <input type="email" name="customer_email" value="{{ old('customer_email') }}" class="form-control">
                    </div>
                    <div class="product-form-field">
                        <label>Payment Method</label>
                        <select name="payment_method" class="form-select" required>
                            @foreach(['cash' => 'Cash', 'upi' => 'UPI', 'card' => 'Card', 'bank_transfer' => 'Bank Transfer', 'cod' => 'COD'] as $value => $label)
                            <option value="{{ $value }}" {{ old('payment_method', 'cash') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="product-form-field full">
                        <label>Address / Notes for Delivery</label>
                        <textarea name="shipping_address" class="form-control" rows="2">{{ old('shipping_address') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="product-edit-card offline-total-card">
                <div class="product-edit-card-head">
                    <span class="product-edit-icon"><i class="bi bi-receipt"></i></span>
                    <div>
                        <h6>Bill Summary</h6>
                        <p>Totals update automatically from line items.</p>
                    </div>
                </div>

                <div class="offline-total-row">
                    <span>Subtotal</span>
                    <strong>&#8377;<span data-subtotal>0.00</span></strong>
                </div>
                <div class="offline-total-row">
                    <span>Discount</span>
                    <input type="number" name="discount_amount" value="{{ old('discount_amount', 0) }}" min="0" step="0.01" class="form-control" data-discount>
                </div>
                <div class="offline-total-row offline-grand-total">
                    <span>Total</span>
                    <strong>&#8377;<span data-total>0.00</span></strong>
                </div>

                <div class="product-form-field mt-3">
                    <label>Internal Notes</label>
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="product-edit-card mt-3">
            <div class="product-gallery-head">
                <div>
                    <h6>Bill Items</h6>
                    <p>Select products, quantity and sale price for this offline order.</p>
                </div>
                <button type="button" class="btn-admin-back" data-add-item>
                    <i class="bi bi-plus"></i> Add Item
                </button>
            </div>

            <div class="offline-items" data-items>
                <div class="offline-item-row" data-item-row>
                    <div class="product-form-field">
                        <label>Product</label>
                        <select name="product_ids[]" class="form-select" data-product-select required>
                            <option value="">Select product</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->quantity }}">
                                {{ $product->name }} - &#8377;{{ number_format($product->price, 2) }} ({{ $product->quantity }} in stock)
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="product-form-field">
                        <label>Qty</label>
                        <input type="number" name="quantities[]" value="1" min="1" class="form-control" data-quantity required>
                    </div>
                    <div class="product-form-field">
                        <label>Price</label>
                        <input type="number" name="prices[]" value="0" min="0" step="0.01" class="form-control" data-price required>
                    </div>
                    <div class="product-form-field">
                        <label>Line Total</label>
                        <div class="offline-line-total">&#8377;<span data-line-total>0.00</span></div>
                    </div>
                    <button type="button" class="offline-remove-btn" data-remove-item title="Remove item">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="product-edit-actions">
            <button class="btn-admin-primary" type="submit">
                <i class="bi bi-check2-circle"></i> Save & Print Bill
            </button>
            <a href="{{ route('admin.orders.index') }}" class="btn-admin-back">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
(function () {
    const form = document.querySelector('[data-offline-bill-form]');
    if (!form) return;

    const items = form.querySelector('[data-items]');
    const addBtn = form.querySelector('[data-add-item]');
    const discountInput = form.querySelector('[data-discount]');
    const subtotalEl = form.querySelector('[data-subtotal]');
    const totalEl = form.querySelector('[data-total]');

    function money(value) {
        return Number(value || 0).toFixed(2);
    }

    function updateRow(row, forceProductPrice = false) {
        const product = row.querySelector('[data-product-select]');
        const quantity = row.querySelector('[data-quantity]');
        const price = row.querySelector('[data-price]');
        const lineTotal = row.querySelector('[data-line-total]');
        const selected = product.options[product.selectedIndex];

        if (selected && selected.dataset.price && (forceProductPrice || Number(price.value) === 0)) {
            price.value = selected.dataset.price;
        }

        const stock = Number(selected?.dataset.stock || 0);
        if (stock > 0) quantity.max = stock;

        const total = Number(quantity.value || 0) * Number(price.value || 0);
        lineTotal.textContent = money(total);
        return total;
    }

    function updateTotals(forceRow = null) {
        let subtotal = 0;
        form.querySelectorAll('[data-item-row]').forEach(row => {
            subtotal += updateRow(row, row === forceRow);
        });

        const discount = Math.min(Number(discountInput.value || 0), subtotal);
        subtotalEl.textContent = money(subtotal);
        totalEl.textContent = money(Math.max(0, subtotal - discount));
    }

    addBtn.addEventListener('click', function () {
        const clone = items.querySelector('[data-item-row]').cloneNode(true);
        clone.querySelectorAll('input').forEach(input => {
            input.value = input.matches('[data-quantity]') ? 1 : 0;
        });
        clone.querySelector('[data-product-select]').value = '';
        clone.querySelector('[data-line-total]').textContent = '0.00';
        items.appendChild(clone);
        updateTotals();
    });

    form.addEventListener('click', function (event) {
        const remove = event.target.closest('[data-remove-item]');
        if (!remove) return;
        if (items.querySelectorAll('[data-item-row]').length === 1) return;
        remove.closest('[data-item-row]').remove();
        updateTotals();
    });

    form.addEventListener('input', updateTotals);
    form.addEventListener('change', function (event) {
        const row = event.target.closest('[data-item-row]');
        updateTotals(event.target.matches('[data-product-select]') ? row : null);
    });
    updateTotals();
})();
</script>
@endpush
