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

return new class() extends Migration {
    public function up(): void
    {
        Schema::create('notify_mass_notifications', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('creator_id');
            $table->unsignedBigInteger('notification_id');

            $table->json('send_to');
            $table->json('reject_for')->nullable();

            $table->enum('type', ['now', 'special_date'])->default('now');
            $table->integer('send_group_count')->default(100);
            $table->integer('send_group_delay')->default(0);

            $table->timestamp('start_at');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('notification_id')
                ->on('notify_notifications')
                ->references('id')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
            ;
            $table->foreign('creator_id')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
            ;
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notify_mass_notifications');
    }
};
