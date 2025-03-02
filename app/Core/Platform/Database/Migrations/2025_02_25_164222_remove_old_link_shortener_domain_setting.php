<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::table('core_settings')
            ->where('key', '_env_link_shortener_default_short_domain')
            ->delete();
    }

    public function down(): void
    {
        $exists = DB::table('core_settings')
            ->where('key', '_env_link_shortener_default_short_domain')
            ->exists();

        if (!$exists) {
            DB::table('core_settings')->insert([
                'key' => '_env_link_shortener_default_short_domain',
                'module' => 'platform.services',
                'hidden' => 1,
                'type' => 'select',
                'title' => 'دامنه کوتاه پیش‌فرض',
                'options' => json_encode([]),
                'value' => null,
                'payload' => json_encode(['is_ltr' => 1]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
};
