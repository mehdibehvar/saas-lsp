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
        Schema::table('event_notification_configs', function (Blueprint $table) {
            $table->dropForeign('event_notification_configs_notification_id');
            $table->dropColumn(['notification_id']);
        });
    }

    public function down(): void
    {
        Schema::table('event_notification_configs', function (Blueprint $table) {
            $table->unsignedBigInteger('notification_id')
                ->after('id')
                ->nullable()
            ;

            $table->foreign('notification_id', 'event_notification_configs_notification_id')
                ->on('notify_notifications')
                ->references('id')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
            ;
        });
    }
};
