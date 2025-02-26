<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('core_settings', function (Blueprint $table) {
              DB::table('core_settings')
                  ->insert([
                      'module' => 'platform',
                      'key' => 'favicon',
                      'type' => 'file',
                      'title' => 'لوگوی favicon (فاو آیکون)',
                      'payload' => json_encode([
                          'is_ltr' => 1,
                      ]),
                      'tab' => json_encode(
                          [
                              'title' => 'تنظیمات سایت',
                              'slug' => 'settings',
                          ]
                      )
                  ]);
        });
    }

    public function down(): void
    {
        DB::table('core_settings')
            ->where('key', 'favicon')
            ->delete();
    }
};
