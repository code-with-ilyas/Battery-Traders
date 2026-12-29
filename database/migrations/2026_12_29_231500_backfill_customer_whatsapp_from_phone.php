<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sirf ek WhatsApp field: purana Phone number WhatsApp mein carry karo
        // jahan WhatsApp khaali hai. Koi record/number delete nahi hota.
        if (Schema::hasTable('customers') && Schema::hasColumn('customers', 'phone') && Schema::hasColumn('customers', 'whatsapp')) {
            DB::table('customers')
                ->where(fn ($q) => $q->whereNull('whatsapp')->orWhere('whatsapp', ''))
                ->whereNotNull('phone')->where('phone', '!=', '')
                ->update(['whatsapp' => DB::raw('phone')]);
        }
    }

    public function down(): void
    {
        // Data preserve: wapas kuch delete nahi karna.
    }
};
