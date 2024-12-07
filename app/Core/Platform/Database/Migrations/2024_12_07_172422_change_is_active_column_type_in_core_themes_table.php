<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('core_themes', function (Blueprint $table) {
            $table->boolean('is_active')
                ->after('id')
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('core_themes', function (Blueprint $table) {
            $table->string('is_active')->change();
        });
    }
};
