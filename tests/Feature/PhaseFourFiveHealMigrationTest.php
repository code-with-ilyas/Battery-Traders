<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PhaseFourFiveHealMigrationTest extends TestCase
{
    use RefreshDatabase;

    private function runHealMigration(): void
    {
        $migration = require database_path('migrations/2026_12_28_000000_heal_phase4_phase5_suppliers_purchases_customers_sales_tables.php');
        $migration->up();
    }

    public function test_old_sales_and_purchases_tables_without_total_are_healed(): void
    {
        // Reproduce the Laragon machine: old `sales` (and `purchases`)
        // tables with only id + timestamps already existed in the shared
        // `laravel` database, so Phase 4/5 skipped creating them and the
        // dashboard failed with "Unknown column 'total'" on sum(total).
        Schema::disableForeignKeyConstraints();
        foreach (['sales', 'purchases', 'customers', 'suppliers'] as $table) {
            Schema::dropIfExists($table);
            Schema::create($table, function (Blueprint $t) {
                $t->id();
                $t->timestamps();
            });
            DB::table($table)->insert(['created_at' => now(), 'updated_at' => now()]);
        }
        Schema::enableForeignKeyConstraints();

        $this->assertFalse(Schema::hasColumn('sales', 'total'));
        $this->assertFalse(Schema::hasColumn('purchases', 'total'));

        $this->runHealMigration();

        foreach (['customer_id', 'user_id', 'invoice_no', 'sale_date', 'price_type', 'subtotal', 'discount', 'total', 'paid_amount', 'payment_method', 'note'] as $column) {
            $this->assertTrue(Schema::hasColumn('sales', $column), "sales.{$column} missing");
        }
        foreach (['supplier_id', 'user_id', 'invoice_no', 'purchase_date', 'subtotal', 'discount', 'other_charges', 'total', 'paid_amount', 'payment_method', 'note'] as $column) {
            $this->assertTrue(Schema::hasColumn('purchases', $column), "purchases.{$column} missing");
        }
        foreach (['name', 'phone', 'whatsapp', 'address', 'image', 'opening_balance', 'is_active'] as $column) {
            $this->assertTrue(Schema::hasColumn('customers', $column), "customers.{$column} missing");
            $this->assertTrue(Schema::hasColumn('suppliers', $column), "suppliers.{$column} missing");
        }

        // The exact dashboard query that failed now works.
        $todaySale = DB::table('sales')->whereDate('sale_date', today())->sum('total');
        $this->assertEquals(0, $todaySale);

        // Pre-existing rows are preserved, never deleted, and old
        // customer/supplier rows get a readable placeholder name.
        $this->assertSame(1, DB::table('sales')->count());
        $this->assertSame(1, DB::table('purchases')->count());
        $this->assertNotEmpty(DB::table('customers')->value('name'));
        $this->assertNotEmpty(DB::table('suppliers')->value('name'));

        // Healing is idempotent: a second run changes nothing.
        $this->runHealMigration();
        $this->assertSame(1, DB::table('sales')->count());
        $this->assertEquals(0, DB::table('sales')->whereDate('sale_date', today())->sum('total'));
    }

    public function test_missing_phase4_phase5_tables_are_recreated_by_heal_migration(): void
    {
        Schema::disableForeignKeyConstraints();
        foreach (['customer_payments', 'sale_items', 'sales', 'customers', 'supplier_payments', 'purchase_items', 'purchases', 'suppliers'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::enableForeignKeyConstraints();

        $this->runHealMigration();

        foreach (['suppliers', 'purchases', 'purchase_items', 'supplier_payments', 'customers', 'sales', 'sale_items', 'customer_payments'] as $table) {
            $this->assertTrue(Schema::hasTable($table), "{$table} missing");
        }
        $this->assertTrue(Schema::hasColumn('sales', 'total'));
        $this->assertTrue(Schema::hasColumn('sales', 'sale_date'));
        $this->assertTrue(Schema::hasColumn('purchases', 'total'));
        $this->assertTrue(Schema::hasColumn('sale_items', 'cost_price'));
    }
}
