<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('core_settings', function (Blueprint $table) {
            DB::table('core_settings')
                ->where('key', 'client_url')
                ->update(['key' => '_env_client_url']);
        });
    }

    public function down(): void
    {
        Schema::table('core_settings', function (Blueprint $table) {
            DB::table('core_settings')
                ->where('key', '_env_client_url')
                ->update(['key' => 'client_url']);
        });
    }
};
