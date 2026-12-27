<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('brands')) Schema::create('brands', function (Blueprint $t) {
   $t->id(); $t->string('name')->unique(); $t->string('description')->nullable();
   $t->boolean('is_active')->default(true); $t->timestamps();
  });
  if (!Schema::hasTable('categories')) Schema::create('categories', function (Blueprint $t) {
   $t->id(); $t->string('name')->unique(); $t->string('description')->nullable();
   $t->boolean('is_active')->default(true); $t->timestamps();
  });
  if (!Schema::hasTable('stock_locations')) Schema::create('stock_locations', function (Blueprint $t) {
   $t->id(); $t->string('name')->unique(); $t->boolean('is_active')->default(true); $t->timestamps();
  });
  if (!Schema::hasTable('products')) Schema::create('products', function (Blueprint $t) {
   $t->id();
   $t->foreignId('brand_id')->constrained()->restrictOnDelete();
   $t->foreignId('category_id')->constrained()->restrictOnDelete();
   $t->string('name'); $t->string('model')->nullable(); $t->string('type')->default('Car');
   $t->decimal('ampere_ah',10,2)->nullable(); $t->decimal('voltage',8,2)->nullable();
   $t->string('technology')->nullable(); $t->text('specifications')->nullable();
   $t->string('sku')->unique(); $t->string('barcode')->nullable()->unique();
   $t->boolean('serial_tracking')->default(false);
   $t->decimal('purchase_price',14,2)->default(0); $t->decimal('retail_price',14,2)->default(0);
   $t->decimal('wholesale_price',14,2)->default(0);
   $t->integer('min_stock')->default(0); $t->integer('warranty_months')->default(0);
   $t->string('image')->nullable(); $t->boolean('is_active')->default(true);
   $t->integer('current_stock')->default(0); $t->integer('damaged_stock')->default(0); $t->integer('returned_stock')->default(0);
   $t->timestamps();
   $t->index(['is_active','current_stock'],'products_active_stock_idx');
  });
  if (!Schema::hasTable('product_stock_locations')) Schema::create('product_stock_locations', function (Blueprint $t) {
   $t->id();
   $t->foreignId('product_id')->constrained()->cascadeOnDelete();
   $t->foreignId('stock_location_id')->constrained()->restrictOnDelete();
   $t->integer('quantity')->default(0); $t->timestamps();
   $t->unique(['product_id','stock_location_id'],'prod_loc_unique');
  });
  if (!Schema::hasTable('product_serials')) Schema::create('product_serials', function (Blueprint $t) {
   $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete();
   $t->string('serial_number')->unique(); $t->string('status')->default('in_stock');
   $t->string('note')->nullable(); $t->timestamps();
  });
  if (!Schema::hasTable('inventory_transactions')) Schema::create('inventory_transactions', function (Blueprint $t) {
   $t->id(); $t->foreignId('product_id')->constrained()->restrictOnDelete();
   $t->foreignId('stock_location_id')->nullable()->constrained()->nullOnDelete();
   $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
   $t->string('type'); $t->integer('quantity'); $t->integer('stock_after');
   $t->string('reference')->nullable(); $t->string('note')->nullable(); $t->timestamps();
   $t->index(['product_id','created_at'],'inv_tx_product_date_idx');
  });
  if (!Schema::hasTable('stock_adjustments')) Schema::create('stock_adjustments', function (Blueprint $t) {
   $t->id(); $t->foreignId('product_id')->constrained()->restrictOnDelete();
   $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
   $t->string('type'); $t->integer('quantity'); $t->string('reason')->nullable(); $t->timestamps();
  });
 }
 public function down(): void {
  foreach (['stock_adjustments','inventory_transactions','product_serials','product_stock_locations','products','stock_locations','categories','brands'] as $table) Schema::dropIfExists($table);
 }
};
