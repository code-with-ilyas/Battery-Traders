<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Self-healing follow-up for the Phase 4 + Phase 5 tables.
 *
 * On machines where a table with the same name already existed before
 * Phase 4/5 (for example an old `sales` table without a `total`
 * column in a shared `laravel` database), those migrations saw the
 * table, skipped creating it, and the missing columns were never
 * added -- so the dashboard failed with "Unknown column 'total'"
 * on sum(total) for today.
 *
 * This migration checks every Phase 4/5 table: a missing table is
 * created in full, an existing table only gets its missing columns
 * added. Nothing is dropped and no existing row is deleted, so it
 * is safe to run on a database that already has data. Running it
 * again is a no-op.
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
                        'name' => ucfirst(rtrim($table, 's')).' #'.$id,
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
                    // healed either way; app validation still guards values.
                }
            }
        }
    }

    public function down(): void
    {
        // Intentionally empty: healing only adds missing tables/columns.
        // Rolling back must never drop data that existed before Phase 4/5.
    }

    /** @return array<string, array{create: callable, columns: array<string, callable>, indexes?: array<int, callable>}> */
    private function definitions(): array
    {
        $timestamps = [
            'created_at' => fn (Blueprint $t) => $t->timestamp('created_at')->nullable(),
            'updated_at' => fn (Blueprint $t) => $t->timestamp('updated_at')->nullable(),
        ];

        $partyColumns = [
            'name' => fn (Blueprint $t) => $t->string('name')->nullable(),
            'phone' => fn (Blueprint $t) => $t->string('phone')->nullable(),
            'whatsapp' => fn (Blueprint $t) => $t->string('whatsapp')->nullable(),
            'address' => fn (Blueprint $t) => $t->string('address')->nullable(),
            'image' => fn (Blueprint $t) => $t->string('image')->nullable(),
            'opening_balance' => fn (Blueprint $t) => $t->decimal('opening_balance', 14, 2)->default(0),
            'is_active' => fn (Blueprint $t) => $t->boolean('is_active')->default(true),
        ] + $timestamps;

        $partyCreate = function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('phone')->nullable();
            $t->string('whatsapp')->nullable();
            $t->string('address')->nullable();
            $t->string('image')->nullable();
            $t->decimal('opening_balance', 14, 2)->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        };

        return [
            'suppliers' => [
                'create' => $partyCreate,
                'columns' => $partyColumns,
            ],
            'purchases' => [
                'create' => function (Blueprint $t) {
                    $t->id();
                    $t->foreignId('supplier_id')->constrained()->restrictOnDelete();
                    $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                    $t->string('invoice_no')->nullable();
                    $t->date('purchase_date');
                    $t->decimal('subtotal', 14, 2)->default(0);
                    $t->decimal('discount', 14, 2)->default(0);
                    $t->decimal('other_charges', 14, 2)->default(0);
                    $t->decimal('total', 14, 2)->default(0);
                    $t->decimal('paid_amount', 14, 2)->default(0);
                    $t->string('payment_method')->default('Cash');
                    $t->string('note')->nullable();
                    $t->timestamps();
                },
                'columns' => [
                    'supplier_id' => fn (Blueprint $t) => $t->unsignedBigInteger('supplier_id')->nullable(),
                    'user_id' => fn (Blueprint $t) => $t->unsignedBigInteger('user_id')->nullable(),
                    'invoice_no' => fn (Blueprint $t) => $t->string('invoice_no')->nullable(),
                    'purchase_date' => fn (Blueprint $t) => $t->date('purchase_date')->nullable(),
                    'subtotal' => fn (Blueprint $t) => $t->decimal('subtotal', 14, 2)->default(0),
                    'discount' => fn (Blueprint $t) => $t->decimal('discount', 14, 2)->default(0),
                    'other_charges' => fn (Blueprint $t) => $t->decimal('other_charges', 14, 2)->default(0),
                    'total' => fn (Blueprint $t) => $t->decimal('total', 14, 2)->default(0),
                    'paid_amount' => fn (Blueprint $t) => $t->decimal('paid_amount', 14, 2)->default(0),
                    'payment_method' => fn (Blueprint $t) => $t->string('payment_method')->default('Cash'),
                    'note' => fn (Blueprint $t) => $t->string('note')->nullable(),
                ] + $timestamps,
            ],
            'purchase_items' => [
                'create' => function (Blueprint $t) {
                    $t->id();
                    $t->foreignId('purchase_id')->constrained()->cascadeOnDelete();
                    $t->foreignId('product_id')->constrained()->restrictOnDelete();
                    $t->unsignedInteger('quantity');
                    $t->decimal('unit_price', 14, 2);
                    $t->decimal('total', 14, 2);
                    $t->timestamps();
                },
                'columns' => [
                    'purchase_id' => fn (Blueprint $t) => $t->unsignedBigInteger('purchase_id')->nullable(),
                    'product_id' => fn (Blueprint $t) => $t->unsignedBigInteger('product_id')->nullable(),
                    'quantity' => fn (Blueprint $t) => $t->unsignedInteger('quantity')->default(0),
                    'unit_price' => fn (Blueprint $t) => $t->decimal('unit_price', 14, 2)->default(0),
                    'total' => fn (Blueprint $t) => $t->decimal('total', 14, 2)->default(0),
                ] + $timestamps,
            ],
            'supplier_payments' => [
                'create' => function (Blueprint $t) {
                    $t->id();
                    $t->foreignId('supplier_id')->constrained()->restrictOnDelete();
                    $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                    $t->date('payment_date');
                    $t->decimal('amount', 14, 2);
                    $t->string('payment_method')->default('Cash');
                    $t->string('note')->nullable();
                    $t->timestamps();
                },
                'columns' => [
                    'supplier_id' => fn (Blueprint $t) => $t->unsignedBigInteger('supplier_id')->nullable(),
                    'user_id' => fn (Blueprint $t) => $t->unsignedBigInteger('user_id')->nullable(),
                    'payment_date' => fn (Blueprint $t) => $t->date('payment_date')->nullable(),
                    'amount' => fn (Blueprint $t) => $t->decimal('amount', 14, 2)->default(0),
                    'payment_method' => fn (Blueprint $t) => $t->string('payment_method')->default('Cash'),
                    'note' => fn (Blueprint $t) => $t->string('note')->nullable(),
                ] + $timestamps,
            ],
            'customers' => [
                'create' => $partyCreate,
                'columns' => $partyColumns,
            ],
            'sales' => [
                'create' => function (Blueprint $t) {
                    $t->id();
                    $t->foreignId('customer_id')->nullable()->constrained()->restrictOnDelete();
                    $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                    $t->string('invoice_no')->nullable()->unique();
                    $t->date('sale_date');
                    $t->string('price_type')->default('retail');
                    $t->decimal('subtotal', 14, 2)->default(0);
                    $t->decimal('discount', 14, 2)->default(0);
                    $t->decimal('total', 14, 2)->default(0);
                    $t->decimal('paid_amount', 14, 2)->default(0);
                    $t->string('payment_method')->default('Cash');
                    $t->string('note')->nullable();
                    $t->timestamps();
                },
                'columns' => [
                    'customer_id' => fn (Blueprint $t) => $t->unsignedBigInteger('customer_id')->nullable(),
                    'user_id' => fn (Blueprint $t) => $t->unsignedBigInteger('user_id')->nullable(),
                    'invoice_no' => fn (Blueprint $t) => $t->string('invoice_no')->nullable(),
                    'sale_date' => fn (Blueprint $t) => $t->date('sale_date')->nullable(),
                    'price_type' => fn (Blueprint $t) => $t->string('price_type')->default('retail'),
                    'subtotal' => fn (Blueprint $t) => $t->decimal('subtotal', 14, 2)->default(0),
                    'discount' => fn (Blueprint $t) => $t->decimal('discount', 14, 2)->default(0),
                    'total' => fn (Blueprint $t) => $t->decimal('total', 14, 2)->default(0),
                    'paid_amount' => fn (Blueprint $t) => $t->decimal('paid_amount', 14, 2)->default(0),
                    'payment_method' => fn (Blueprint $t) => $t->string('payment_method')->default('Cash'),
                    'note' => fn (Blueprint $t) => $t->string('note')->nullable(),
                ] + $timestamps,
                'indexes' => [fn (Blueprint $t) => $t->unique('invoice_no', 'sales_invoice_no_unique')],
            ],
            'sale_items' => [
                'create' => function (Blueprint $t) {
                    $t->id();
                    $t->foreignId('sale_id')->constrained()->cascadeOnDelete();
                    $t->foreignId('product_id')->constrained()->restrictOnDelete();
                    $t->unsignedInteger('quantity');
                    $t->decimal('unit_price', 14, 2);
                    $t->decimal('cost_price', 14, 2)->default(0);
                    $t->decimal('total', 14, 2);
                    $t->timestamps();
                },
                'columns' => [
                    'sale_id' => fn (Blueprint $t) => $t->unsignedBigInteger('sale_id')->nullable(),
                    'product_id' => fn (Blueprint $t) => $t->unsignedBigInteger('product_id')->nullable(),
                    'quantity' => fn (Blueprint $t) => $t->unsignedInteger('quantity')->default(0),
                    'unit_price' => fn (Blueprint $t) => $t->decimal('unit_price', 14, 2)->default(0),
                    'cost_price' => fn (Blueprint $t) => $t->decimal('cost_price', 14, 2)->default(0),
                    'total' => fn (Blueprint $t) => $t->decimal('total', 14, 2)->default(0),
                ] + $timestamps,
            ],
            'customer_payments' => [
                'create' => function (Blueprint $t) {
                    $t->id();
                    $t->foreignId('customer_id')->constrained()->restrictOnDelete();
                    $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                    $t->date('payment_date');
                    $t->decimal('amount', 14, 2);
                    $t->string('payment_method')->default('Cash');
                    $t->string('note')->nullable();
                    $t->timestamps();
                },
                'columns' => [
                    'customer_id' => fn (Blueprint $t) => $t->unsignedBigInteger('customer_id')->nullable(),
                    'user_id' => fn (Blueprint $t) => $t->unsignedBigInteger('user_id')->nullable(),
                    'payment_date' => fn (Blueprint $t) => $t->date('payment_date')->nullable(),
                    'amount' => fn (Blueprint $t) => $t->decimal('amount', 14, 2)->default(0),
                    'payment_method' => fn (Blueprint $t) => $t->string('payment_method')->default('Cash'),
                    'note' => fn (Blueprint $t) => $t->string('note')->nullable(),
                ] + $timestamps,
            ],
        ];
    }
};
