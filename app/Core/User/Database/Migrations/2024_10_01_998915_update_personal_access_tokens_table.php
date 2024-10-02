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
        Schema::table('personal_access_tokens', static function (Blueprint $table): void {
            $table->string('ip', 16)
                ->after('abilities')
                ->nullable()
            ;
            $table->string('fingerprint', 40)
                ->after('abilities')
                ->nullable()
            ;
            $table->string('user_agent', 1024)
                ->after('abilities')
                ->nullable()
            ;
            $table->timestamp('logout_at')
                ->after('expires_at')
                ->nullable()
            ;
        });
    }

    public function down(): void
    {
        Schema::table('personal_access_tokens', static function (Blueprint $table): void {
            $table->dropColumn(['ip', 'fingerprint', 'user_agent', 'logout_at']);
        });
    }
};
