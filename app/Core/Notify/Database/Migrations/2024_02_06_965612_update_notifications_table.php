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
        Schema::table('notify_notifications', static function (Blueprint $table): void {
            $table->dropColumn('notification_template_id');
            $table->dropColumn('old_type');
            $table->dropColumn('old_status');
            $table->dropColumn('message');
            $table->dropColumn('success_count');
            $table->dropColumn('failed_count');
        });
    }

    public function down(): void
    {
        Schema::table('notify_notifications', static function (Blueprint $table): void {
            $table->unsignedBigInteger('notification_template_id')
                ->after('id')
            ;
            $table->tinyInteger('old_type')
                ->after('notification_template_id')
                ->unsigned()
                ->comment('0:inapp, 1:telegram, 2:sms, 3:email')
            ;
            $table->text('message')
                ->after('type')
            ;
            $table->tinyInteger('old_status')
                ->after('message')
                ->unsigned()
                ->comment('0:init, 1:queued, 2:sent, 3:read, 4:failed, 5:trying_to_send')
            ;
            $table->integer('success_count')
                ->unsigned()
                ->default(0)
                ->after('status')
            ;
            $table->integer('failed_count')
                ->unsigned()
                ->default(0)
                ->after('success_count')
            ;
        });
    }
};
