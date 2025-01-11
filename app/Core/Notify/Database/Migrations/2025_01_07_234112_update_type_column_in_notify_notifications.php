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
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    public function up(): void
    {
        DB::statement("
                ALTER TABLE `notify_notifications` CHANGE `type` `type` ENUM('custom','mass','event_base','support','followup')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }

    public function down(): void
    {
        DB::table('notify_notifications')
            ->where('type', '=', 'followup')
            ->update(['type' => 'custom']);
        DB::statement("
                ALTER TABLE `notify_notifications` CHANGE `type` `type` ENUM('custom','mass','event_base','support')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }
};
