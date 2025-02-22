<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('core_personables', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('persona_id')->constrained('core_personas')->onDelete('cascade');
            $table->string('entity_type');
            $table->unsignedBigInteger('entity_id');
            $table->timestamps();

            // Add unique constraint to prevent duplicate relationships
            $table->unique(['persona_id', 'entity_id', 'entity_type'], 'personable_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('core_personables');
    }
};
