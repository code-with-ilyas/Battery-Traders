<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Self-healing follow-up for the Phase 3 catalog/inventory tables.
 *
 * On machines where a table with the same name already existed before
 * Phase 3 (for example an old `categories` table without a `name`
 * column in a shared `laravel` database), the Phase 3 migration saw
 * the table, skipped creating it, and the missing columns were never
 * added -- so CatalogSeeder failed with "Unknown column 'name'".
 *
 * This migration checks every Phase 3 table: a missing table is
 * created in full, an existing table only gets its missing columns
 * added. Nothing is dropped and no existing row is deleted, so it is
 * safe to run on a database that already has data. Running it again
 * is a no-op.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach ($this->definitions() as $table => $definition) {
            if (! Schema::hasTable($table)) {
                Schema::create($table, $definition['create']);

                continue;
            }

            foreach ($definition['columns'] as $column => $add) {
                if (! Schema::hasColumn($table, $column)) {
                    Schema::table($table, function (Blueprint $t) use ($add) {
                        $add($t);
                    });
                }
            }

            // Old rows get a readable placeholder name instead of NULL,
            // so lists/search never show a blank entry. Rows are kept.
            if (Schema::hasColumn($table, 'name') && Schema::hasColumn($table, 'id')) {
                foreach (DB::table($table)->whereNull('name')->orWhere('name', '')->pluck('id') as $id) {
                    DB::table($table)->where('id', $id)->update([
                        'name' => ucfirst(str_replace('_', ' ', rtrim($table, 's'))).' #'.$id,
                    ]);
                }
            }

            foreach ($definition['indexes'] ?? [] as $index) {
                try {
                    Schema::table($table, function (Blueprint $t) use ($index) {
                        $index($t);
                    });
                } catch (Throwable) {
                    // Index already exists, or old rows contain duplicates
                    // that cannot take a unique index yet. The columns are
                    // healed either way; app validation still guards names.
                }
            }
        }
    }

    public function down(): void
    {
        // Intentionally empty: healing only adds missing tables/columns.
        // Rolling back must never drop data that existed before Phase 3.
    }

    /** @return array<string, array{create: callable, columns: array<string, callable>, indexes?: array<int, callable>}> */
    private function definitions(): array
    {
        $timestamps = [
            'created_at' => fn (Blueprint $t) => $t->timestamp('created_at')->nullable(),
            'updated_at' => fn (Blueprint $t) => $t->timestamp('updated_at')->nullable(),
        ];

        return [
            'brands' => [
                'create' => function (Blueprint $t) {
                    $t->id();
                    $t->string('name')->unique();
                    $t->string('description')->nullable();
                    $t->boolean('is_active')->default(true);
                    $t->timestamps();
                },
                'columns' => [
                    'name' => fn (Blueprint $t) => $t->string('name')->nullable(),
                    'description' => fn (Blueprint $t) => $t->string('description')->nullable(),
                    'is_active' => fn (Blueprint $t) => $t->boolean('is_active')->default(true),
                ] + $timestamps,
                'indexes' => [fn (Blueprint $t) => $t->unique('name', 'brands_name_unique')],
            ],
            'categories' => [
                'create' => function (Blueprint $t) {
                    $t->id();
                    $t->string('name')->unique();
                    $t->string('description')->nullable();
                    $t->boolean('is_active')->default(true);
                    $t->timestamps();
                },
                'columns' => [
                    'name' => fn (Blueprint $t) => $t->string('name')->nullable(),
                    'description' => fn (Blueprint $t) => $t->string('description')->nullable(),
                    'is_active' => fn (Blueprint $t) => $t->boolean('is_active')->default(true),
                ] + $timestamps,
                'indexes' => [fn (Blueprint $t) => $t->unique('name', 'categories_name_unique')],
            ],
            'stock_locations' => [
                'create' => function (Blueprint $t) {
                    $t->id();
                    $t->string('name')->unique();
                    $t->boolean('is_active')->default(true);
                    $t->timestamps();
                },
                'columns' => [
                    'name' => fn (Blueprint $t) => $t->string('name')->nullable(),
                    'is_active' => fn (Blueprint $t) => $t->boolean('is_active')->default(true),
                ] + $timestamps,
                'indexes' => [fn (Blueprint $t) => $t->unique('name', 'stock_locations_name_unique')],
            ],
            'products' => [
                'create' => function (Blueprint $t) {
                    $t->id();
                    $t->foreignId('brand_id')->constrained()->restrictOnDelete();
                    $t->foreignId('category_id')->constrained()->restrictOnDelete();
                    $t->string('name');
                    $t->string('model')->nullable();
                    $t->string('type')->default('Car');
                    $t->decimal('ampere_ah', 10, 2)->nullable();
                    $t->decimal('voltage', 8, 2)->nullable();
                    $t->string('technology')->nullable();
                    $t->text('specifications')->nullable();
                    $t->string('sku')->unique();
                    $t->string('barcode')->nullable()->unique();
                    $t->boolean('serial_tracking')->default(false);
                    $t->decimal('purchase_price', 14, 2)->default(0);
                    $t->decimal('retail_price', 14, 2)->default(0);
                    $t->decimal('wholesale_price', 14, 2)->default(0);
                    $t->integer('min_stock')->default(0);
                    $t->integer('warranty_months')->default(0);
                    $t->string('image')->nullable();
                    $t->boolean('is_active')->default(true);
                    $t->integer('current_stock')->default(0);
                    $t->integer('damaged_stock')->default(0);
                    $t->integer('returned_stock')->default(0);
                    $t->timestamps();
                    $t->index(['is_active', 'current_stock'], 'products_active_stock_idx');
                },
                'columns' => [
                    'brand_id' => fn (Blueprint $t) => $t->unsignedBigInteger('brand_id')->nullable(),
                    'category_id' => fn (Blueprint $t) => $t->unsignedBigInteger('category_id')->nullable(),
                    'name' => fn (Blueprint $t) => $t->string('name')->nullable(),
                    'model' => fn (Blueprint $t) => $t->string('model')->nullable(),
                    'type' => fn (Blueprint $t) => $t->string('type')->default('Car'),
                    'ampere_ah' => fn (Blueprint $t) => $t->decimal('ampere_ah', 10, 2)->nullable(),
                    'voltage' => fn (Blueprint $t) => $t->decimal('voltage', 8, 2)->nullable(),
                    'technology' => fn (Blueprint $t) => $t->string('technology')->nullable(),
                    'specifications' => fn (Blueprint $t) => $t->text('specifications')->nullable(),
                    'sku' => fn (Blueprint $t) => $t->string('sku')->nullable(),
                    'barcode' => fn (Blueprint $t) => $t->string('barcode')->nullable(),
                    'serial_tracking' => fn (Blueprint $t) => $t->boolean('serial_tracking')->default(false),
                    'purchase_price' => fn (Blueprint $t) => $t->decimal('purchase_price', 14, 2)->default(0),
                    'retail_price' => fn (Blueprint $t) => $t->decimal('retail_price', 14, 2)->default(0),
                    'wholesale_price' => fn (Blueprint $t) => $t->decimal('wholesale_price', 14, 2)->default(0),
                    'min_stock' => fn (Blueprint $t) => $t->integer('min_stock')->default(0),
                    'warranty_months' => fn (Blueprint $t) => $t->integer('warranty_months')->default(0),
                    'image' => fn (Blueprint $t) => $t->string('image')->nullable(),
                    'is_active' => fn (Blueprint $t) => $t->boolean('is_active')->default(true),
                    'current_stock' => fn (Blueprint $t) => $t->integer('current_stock')->default(0),
                    'damaged_stock' => fn (Blueprint $t) => $t->integer('damaged_stock')->default(0),
                    'returned_stock' => fn (Blueprint $t) => $t->integer('returned_stock')->default(0),
                ] + $timestamps,
                'indexes' => [
                    fn (Blueprint $t) => $t->unique('sku', 'products_sku_unique'),
                    fn (Blueprint $t) => $t->unique('barcode', 'products_barcode_unique'),
                    fn (Blueprint $t) => $t->index(['is_active', 'current_stock'], 'products_active_stock_idx'),
                ],
            ],
            'product_stock_locations' => [
                'create' => function (Blueprint $t) {
                    $t->id();
                    $t->foreignId('product_id')->constrained()->cascadeOnDelete();
                    $t->foreignId('stock_location_id')->constrained()->restrictOnDelete();
                    $t->integer('quantity')->default(0);
                    $t->timestamps();
                    $t->unique(['product_id', 'stock_location_id'], 'prod_loc_unique');
                },
                'columns' => [
                    'product_id' => fn (Blueprint $t) => $t->unsignedBigInteger('product_id')->nullable(),
                    'stock_location_id' => fn (Blueprint $t) => $t->unsignedBigInteger('stock_location_id')->nullable(),
                    'quantity' => fn (Blueprint $t) => $t->integer('quantity')->default(0),
                ] + $timestamps,
                'indexes' => [fn (Blueprint $t) => $t->unique(['product_id', 'stock_location_id'], 'prod_loc_unique')],
            ],
            'product_serials' => [
                'create' => function (Blueprint $t) {
                    $t->id();
                    $t->foreignId('product_id')->constrained()->cascadeOnDelete();
                    $t->string('serial_number')->unique();
                    $t->string('status')->default('in_stock');
                    $t->string('note')->nullable();
                    $t->timestamps();
                },
                'columns' => [
                    'product_id' => fn (Blueprint $t) => $t->unsignedBigInteger('product_id')->nullable(),
                    'serial_number' => fn (Blueprint $t) => $t->string('serial_number')->nullable(),
                    'status' => fn (Blueprint $t) => $t->string('status')->default('in_stock'),
                    'note' => fn (Blueprint $t) => $t->string('note')->nullable(),
                ] + $timestamps,
                'indexes' => [fn (Blueprint $t) => $t->unique('serial_number', 'product_serials_serial_unique')],
            ],
            'inventory_transactions' => [
                'create' => function (Blueprint $t) {
                    $t->id();
                    $t->foreignId('product_id')->constrained()->restrictOnDelete();
                    $t->foreignId('stock_location_id')->nullable()->constrained()->nullOnDelete();
                    $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                    $t->string('type');
                    $t->integer('quantity');
                    $t->integer('stock_after');
                    $t->string('reference')->nullable();
                    $t->string('note')->nullable();
                    $t->timestamps();
                    $t->index(['product_id', 'created_at'], 'inv_tx_product_date_idx');
                },
                'columns' => [
                    'product_id' => fn (Blueprint $t) => $t->unsignedBigInteger('product_id')->nullable(),
                    'stock_location_id' => fn (Blueprint $t) => $t->unsignedBigInteger('stock_location_id')->nullable(),
                    'user_id' => fn (Blueprint $t) => $t->unsignedBigInteger('user_id')->nullable(),
                    'type' => fn (Blueprint $t) => $t->string('type')->nullable(),
                    'quantity' => fn (Blueprint $t) => $t->integer('quantity')->default(0),
                    'stock_after' => fn (Blueprint $t) => $t->integer('stock_after')->default(0),
                    'reference' => fn (Blueprint $t) => $t->string('reference')->nullable(),
                    'note' => fn (Blueprint $t) => $t->string('note')->nullable(),
                ] + $timestamps,
                'indexes' => [fn (Blueprint $t) => $t->index(['product_id', 'created_at'], 'inv_tx_product_date_idx')],
            ],
            'stock_adjustments' => [
                'create' => function (Blueprint $t) {
                    $t->id();
                    $t->foreignId('product_id')->constrained()->restrictOnDelete();
                    $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                    $t->string('type');
                    $t->integer('quantity');
                    $t->string('reason')->nullable();
                    $t->timestamps();
                },
                'columns' => [
                    'product_id' => fn (Blueprint $t) => $t->unsignedBigInteger('product_id')->nullable(),
                    'user_id' => fn (Blueprint $t) => $t->unsignedBigInteger('user_id')->nullable(),
                    'type' => fn (Blueprint $t) => $t->string('type')->nullable(),
                    'quantity' => fn (Blueprint $t) => $t->integer('quantity')->default(0),
                    'reason' => fn (Blueprint $t) => $t->string('reason')->nullable(),
                ] + $timestamps,
            ],
        ];
    }
};
