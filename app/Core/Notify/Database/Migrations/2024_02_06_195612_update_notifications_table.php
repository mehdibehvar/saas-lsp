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
            $table->renameColumn('status', 'old_status');
            $table->renameColumn('type', 'old_type');
            $table->dropForeign('notify_notifications_notification_template_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::table('notify_notifications', static function (Blueprint $table): void {
            $table->foreign('notification_template_id')
                ->on('notify_notification_templates')
                ->references('id')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
            ;
            $table->renameColumn('old_status', 'status');
            $table->renameColumn('old_type', 'type');
        });
    }
};
