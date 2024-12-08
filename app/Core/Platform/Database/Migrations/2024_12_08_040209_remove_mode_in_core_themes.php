<?php

use App\Core\Platform\Enums\ThemeMode;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('core_themes', function (Blueprint $table) {
           $table->removeColumn('mode');
        });
    }

    public function down(): void
    {
        Schema::table('core_themes', function (Blueprint $table) {
            $table->enum('mode', array_column(ThemeMode::cases(), 'value'))->index();
        });
    }
};
