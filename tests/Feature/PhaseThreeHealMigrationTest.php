<?php

namespace Tests\Feature;

use Database\Seeders\CatalogSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PhaseThreeHealMigrationTest extends TestCase
{
    use RefreshDatabase;

    private function runHealMigration(): void
    {
        $migration = require database_path('migrations/2026_12_27_190000_heal_phase3_catalog_inventory_tables.php');
        $migration->up();
    }

    public function test_old_categories_table_without_name_column_is_healed_and_seeder_runs(): void
    {
        // Reproduce the Laragon machine: an old `categories` table (only
        // id + timestamps, no `name`) already existed in the shared
        // `laravel` database, so Phase 3 skipped creating it and
        // CatalogSeeder failed with "Unknown column 'name'".
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('categories');
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->timestamps();
        });
        Schema::enableForeignKeyConstraints();
        DB::table('categories')->insert(['created_at' => now(), 'updated_at' => now()]);

        $this->assertFalse(Schema::hasColumn('categories', 'name'));

        $this->runHealMigration();

        foreach (['name', 'description', 'is_active', 'created_at', 'updated_at'] as $column) {
            $this->assertTrue(Schema::hasColumn('categories', $column), "categories.{$column} missing");
        }

        // The pre-existing row is preserved, never deleted.
        $this->assertSame(1, DB::table('categories')->count());
        $this->assertNotEmpty(DB::table('categories')->value('name'));

        // The exact command that failed on the user's machine now works.
        $this->seed(CatalogSeeder::class);
        $this->assertDatabaseHas('categories', ['name' => 'Car Battery']);
        $this->assertDatabaseHas('brands', ['name' => 'Pronix']);
        $this->assertDatabaseHas('stock_locations', ['name' => 'Main Shop']);

        // Healing is idempotent: a second run changes nothing and
        // seeding again creates no duplicates.
        $this->runHealMigration();
        $this->seed(CatalogSeeder::class);
        $this->assertSame(1, DB::table('categories')->where('name', 'Car Battery')->count());
    }

    public function test_missing_phase3_tables_are_recreated_by_heal_migration(): void
    {
        Schema::disableForeignKeyConstraints();
        foreach (['stock_adjustments', 'inventory_transactions', 'product_serials', 'product_stock_locations', 'products', 'stock_locations', 'categories', 'brands'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::enableForeignKeyConstraints();

        $this->runHealMigration();

        foreach (['brands', 'categories', 'stock_locations', 'products', 'product_stock_locations', 'product_serials', 'inventory_transactions', 'stock_adjustments'] as $table) {
            $this->assertTrue(Schema::hasTable($table), "{$table} missing");
        }
        $this->assertTrue(Schema::hasColumn('products', 'sku'));
        $this->assertTrue(Schema::hasColumn('inventory_transactions', 'stock_after'));

        $this->seed(CatalogSeeder::class);
        $this->assertDatabaseHas('categories', ['name' => 'Car Battery']);
    }
}
