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

return new class() extends Migration {
    public function up(): void
    {
        Schema::table('notify_sms_code_configs', static function (Blueprint $table): void {
            $table->boolean('user_registration')
                ->default(false)
                ->after('reply_text')
            ;
        });
    }

    public function down(): void
    {
        Schema::table('notify_sms_code_configs', static function (Blueprint $table): void {
            $table->dropColumn('user_registration');
        });
    }
};
