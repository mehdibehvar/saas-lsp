<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('core_client_settings', function (Blueprint $table) {
            $table->uniqueSoftDeleteBy(['key']);
        });
    }

    public function down(): void
    {
        Schema::table('core_client_settings', function (Blueprint $table) {
            $table->dropUniqueSoftDeleteBy(['key']);
        });
    }
};
