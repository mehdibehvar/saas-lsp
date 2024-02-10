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
        Schema::table('notify_notifications_users', static function (Blueprint $table): void {
            $table->foreign('notification_item_id', 'notifications_users_notification_item_id')
                ->on('notify_notification_items')
                ->references('id')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
            ;
        });
    }

    public function down(): void
    {
        Schema::table('notify_notifications_users', static function (Blueprint $table): void {
            $table->dropForeign('notifications_users_notification_item_id');
        });
    }
};
