<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('core_client_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 250)
                ->collation('utf8mb4_general_ci')
                ->unique();
            $table->longText('value');

            $table->foreignId('creator_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('last_updater_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_settings');
    }
};
