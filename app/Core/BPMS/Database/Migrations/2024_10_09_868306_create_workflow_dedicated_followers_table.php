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
        Schema::create('bpms_workflow_dedicated_followers', static function (Blueprint $table): void {
            $table->unsignedBigInteger('workflow_ordination_id');
            $table->foreign('workflow_ordination_id')
                ->on('bpms_workflow_ordinations')
                ->references('id')
                ->onDelete('cascade')
            ;

            $table->string('entity_type', 64);
            $table->unsignedBigInteger('entity_id');
            $table->primary(
                [
                    'workflow_ordination_id',
                    'entity_type',
                    'entity_id',
                ],
                'bpms_workflow_dedicated_followers_primary_key'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bpms_workflow_dedicated_followers');
    }
};
