<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up(): void
    {
        $exists = DB::table('core_settings')
            ->where('key', '_env_sentry_laravel_dsn')
            ->exists();

        if (!$exists) {
            DB::table('core_settings')->insert([
                'key' => '_env_sentry_laravel_dsn',
                'module' => 'platform.services',
                'hidden' => 1,
                'type' => 'text',
                'title' => 'کلید sentry',
                'value' => config('sentry.dsn'),
                'payload' => json_encode(['is_ltr' => 1]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('core_settings')
            ->where('key', '_env_sentry_laravel_dsn')
            ->delete();
    }
};
