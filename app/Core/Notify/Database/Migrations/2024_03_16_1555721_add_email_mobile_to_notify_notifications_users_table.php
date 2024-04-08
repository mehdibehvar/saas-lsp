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

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('notify_notifications_users', static function (Blueprint $table): void {
            $table->unsignedBigInteger('user_id')->nullable(true)->change();
            $table->string('email', 255)
                ->nullable()
                ->after('user_id');
            $table->char('mobile', 13)
                ->nullable()
                ->after('email');
            $table->string('telegram_chat_id', 255)
                ->nullable()
                ->after('mobile');
        });
    }

    public function down(): void
    {
        Schema::table('notify_notifications_users', static function (Blueprint $table): void {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            $table->dropColumn('email');
            $table->dropColumn('telegram_chat_id');
        });
    }
};
