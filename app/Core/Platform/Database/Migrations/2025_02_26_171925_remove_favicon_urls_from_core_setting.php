<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::table('core_settings')
            ->where('key', 'favicon_urls')
            ->delete();
    }

    public function down(): void
    {
        DB::table('core_settings')
            ->insert([
                'module' => 'platform',
                'key' => 'favicon_urls',
                'type' => 'json',
                'title' => 'آدرس favicon های وبسایت',
                'payload' => json_encode([
                    'is_ltr' => 1,
                ]),
                'description' => 'Sample: [{"rel": "icon", "href":"https://site.com/icon-60*60.png", "sizes": "60*60"},{"rel": "icon", "href":"https://site.com/icon-72*72.png", "sizes": "72*72"}]',
                'value' => json_encode(
                    [
                        'rel' => 'icon',
                        'sizes' => '60*60',
                        'href' => Vite::asset('resources/assets/img/logo-icon.svg'),
                    ],
                ),
                'tab' => json_encode(
                    [
                        'title' => 'تنظیمات سایت',
                        'slug' => 'settings',
                    ]
                )
            ]);
    }
};
