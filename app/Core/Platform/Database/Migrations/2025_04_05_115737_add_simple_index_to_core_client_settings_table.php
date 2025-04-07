<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table(table: 'core_client_settings', callback: function (Blueprint $table) {
            $table->index(columns: 'key');
        });
    }

    public function down(): void
    {
        Schema::table(table: 'core_client_settings', callback: function (Blueprint $table) {
            $table->dropIndex(index: ['key']);
        });
    }
};
