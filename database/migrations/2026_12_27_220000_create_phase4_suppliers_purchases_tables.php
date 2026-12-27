<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('suppliers')) Schema::create('suppliers', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('phone')->nullable(); $t->string('whatsapp')->nullable();
            $t->string('address')->nullable(); $t->string('image')->nullable();
            $t->decimal('opening_balance', 14, 2)->default(0); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        if (!Schema::hasTable('purchases')) Schema::create('purchases', function (Blueprint $t) {
            $t->id(); $t->foreignId('supplier_id')->constrained()->restrictOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('invoice_no')->nullable(); $t->date('purchase_date');
            $t->decimal('subtotal', 14, 2)->default(0); $t->decimal('discount', 14, 2)->default(0);
            $t->decimal('other_charges', 14, 2)->default(0); $t->decimal('total', 14, 2)->default(0);
            $t->decimal('paid_amount', 14, 2)->default(0); $t->string('payment_method')->default('Cash');
            $t->string('note')->nullable(); $t->timestamps();
        });
        if (!Schema::hasTable('purchase_items')) Schema::create('purchase_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('purchase_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->restrictOnDelete();
            $t->unsignedInteger('quantity'); $t->decimal('unit_price', 14, 2); $t->decimal('total', 14, 2); $t->timestamps();
        });
        if (!Schema::hasTable('supplier_payments')) Schema::create('supplier_payments', function (Blueprint $t) {
            $t->id(); $t->foreignId('supplier_id')->constrained()->restrictOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->date('payment_date'); $t->decimal('amount', 14, 2);
            $t->string('payment_method')->default('Cash'); $t->string('note')->nullable(); $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('supplier_payments'); Schema::dropIfExists('purchase_items');
        Schema::dropIfExists('purchases'); Schema::dropIfExists('suppliers');
    }
};
