<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('core_themes', function (Blueprint $table) {
            if (Schema::hasColumn('core_themes', 'is_current')) {
                $table->renameColumn('is_current', 'is_active');
            } elseif (!Schema::hasColumn('core_themes', 'is_active')) {
                // If neither column exists, create is_active
                $table->boolean('is_active')->default(0)->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('core_themes', function (Blueprint $table) {
            $table->renameColumn('is_active', 'is_current');
        });
    }
};
