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
        Schema::create('notify_notification_items', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('notification_id');
            $table->unsignedBigInteger('notification_template_id');
            $table->enum('channel', ['sms', 'email', 'telegram', 'inapp'])
                ->default(config('notification.default_channel'))
            ;
            $table->text('message');
            $table->enum('status', ['init', 'sending', 'sent', 'failed'])
                ->default('init')
            ;
            $table->integer('success_count')->unsigned()->default(0);
            $table->integer('failed_count')->unsigned()->default(0);
            $table->json('payload')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('notification_id', 'channel_notification_id')
                ->on('notify_notifications')
                ->references('id')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
            ;
            $table->foreign('notification_template_id')
                ->on('notify_notification_templates')
                ->references('id')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
            ;
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notify_notification_items');
    }
};
