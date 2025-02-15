<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::create('core_personables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('persona_id')->constrained('core_personas')->onDelete('cascade');
            $table->string('entity_type');
            $table->unsignedBigInteger('entity_id');

            // Add unique constraint to prevent duplicate relationships
            $table->unique(['persona_id', 'entity_id', 'entity_type'], 'personable_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('core_personables');
    }
};
