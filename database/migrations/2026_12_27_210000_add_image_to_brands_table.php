<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Brand image: user khud image upload karega. Purana data safe rahega.
        if (Schema::hasTable('brands') && ! Schema::hasColumn('brands', 'image')) {
            Schema::table('brands', function (Blueprint $t) {
                $t->string('image')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('brands') && Schema::hasColumn('brands', 'image')) {
            Schema::table('brands', function (Blueprint $t) {
                $t->dropColumn('image');
            });
        }
    }
};
