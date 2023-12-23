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
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notify_notifications', static function (Blueprint $table): void {
            $table->id();
            $table->bigInteger('notification_template_id')->unsigned();
            $table->string('title');
            $table->string('subject')->nullable();
            $table->tinyInteger('type')
                ->unsigned()
                ->comment('0:inapp, 1:telegram, 2:sms, 3:email')
            ;

            $table->text('message');
            $table->tinyInteger('status')
                ->unsigned()
                ->comment('0:init, 1:queued, 2:sent, 3:read, 4:failed, 5:trying_to_send')
            ;

            $table->tinyInteger('visibility')
                ->unsigned()
                ->comment('0:public, 1:private')
            ;

            $table->integer('success_count')->unsigned()->default(0);
            $table->integer('failed_count')->unsigned()->default(0);
            $table->dateTime('last_try_time');
            $table->tinyInteger('max_try_count');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('notification_template_id')
                ->on('notify_notification_templates')
                ->references('id')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
            ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notify_notifications');
    }
};
