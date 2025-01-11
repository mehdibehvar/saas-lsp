<?php

declare(strict_types=1);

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

return new class() extends Migration{
    public function up(): void
    {
        Schema::create('event_notify_config_channels', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_notify_config_id');
            $table->foreign('event_notify_config_id')
                ->references('id')
                ->on('event_notify_configs')
                ->cascadeOnDelete()
            ;

            $table->unsignedBigInteger('notification_template_id')->nullable();
            $table->foreign('notification_template_id')
                ->references('id')
                ->on('notify_notification_templates')
            ;

            $table->enum('channel', ['inapp', 'telegram', 'sms', 'email'])->index();
            $table->string('email_subject', 255)->nullable();
            $table->enum('email_theme', ['default', 'simple', 'common', 'advanced'])
                ->nullable();
            $table->text('message');

            $table->timestamps();

            $table->unique(
                ['event_notify_config_id', 'channel'],
                'event_notify_config_channel_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_notify_config_channels');
    }
};
