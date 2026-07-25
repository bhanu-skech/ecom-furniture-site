<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('sale_channel')->default('online')->after('order_number');
            $table->string('invoice_number')->nullable()->unique()->after('sale_channel');
            $table->timestamp('billed_at')->nullable()->after('invoice_number');
            $table->decimal('discount_amount', 12, 2)->default(0)->after('shipping_charge');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['invoice_number']);
            $table->dropColumn(['sale_channel', 'invoice_number', 'billed_at', 'discount_amount']);
        });
    }
};
