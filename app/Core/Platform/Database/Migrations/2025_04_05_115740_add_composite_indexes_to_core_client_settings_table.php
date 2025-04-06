<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('core_client_settings', function (Blueprint $table) {
            $table->index(['key', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::table('core_client_settings', function (Blueprint $table) {
            $table->dropIndex(['key', 'deleted_at']);
        });
    }
};
