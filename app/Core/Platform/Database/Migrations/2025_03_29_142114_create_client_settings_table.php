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
        Schema::create('core_client_settings', static function (Blueprint $table): void {
            $table->id();
            $table->char('key', 250)
                ->collation('utf8mb4_general_ci')
                ->unique()
            ;
            $table->longText('value');

            $table->foreignId('creator_id')
                ->constrained('users')
                ->cascadeOnDelete()
            ;
            $table->foreignId('last_updater_id')
                ->constrained('users')
                ->cascadeOnDelete()
            ;

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('core_client_settings');
    }
};
