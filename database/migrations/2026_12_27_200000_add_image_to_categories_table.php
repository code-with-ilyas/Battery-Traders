<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Category image: user khud image upload karega.
        if (Schema::hasTable('categories') && ! Schema::hasColumn('categories', 'image')) {
            Schema::table('categories', function (Blueprint $t) {
                $t->string('image')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('categories') && Schema::hasColumn('categories', 'image')) {
            Schema::table('categories', function (Blueprint $t) {
                $t->dropColumn('image');
            });
        }
    }
};
