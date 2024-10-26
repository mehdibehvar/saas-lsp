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
        Schema::create('bpms_state_ordinations', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('state_id');
            $table->foreign('state_id')
                ->on('bpms_workflow_states')
                ->references('id')
                ->onDelete('cascade')
            ;

            $table->unsignedBigInteger('user_id')
                ->nullable()
            ;
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete()
            ;

            $table->unsignedBigInteger('position_id')
                ->nullable()
            ;
            $table->foreign('position_id')
                ->on('hr_positions')
                ->references('id')
                ->cascadeOnDelete()
            ;

            $table->tinyInteger('ordination_type');

            $table->timestamps();

            $table->unique(
                [
                    'state_id',
                    'user_id',
                    'ordination_type',
                ],
                'user_state_ordination_unique'
            );

            $table->unique(
                [
                    'state_id',
                    'position_id',
                    'ordination_type',
                ],
                'position_state_ordination_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bpms_state_ordinations');
    }
};
