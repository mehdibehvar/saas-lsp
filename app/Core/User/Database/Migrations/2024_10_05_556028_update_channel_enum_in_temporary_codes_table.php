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

return new class extends Migration {
    public function up(): void
    {
        DB::statement("
            ALTER TABLE temporary_codes CHANGE COLUMN channel
                channel ENUM('sms', 'email', 'telegram', 'inapp') NOT NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE temporary_codes CHANGE COLUMN channel
                channel ENUM('mobile', 'email') NOT NULL
        ");
    }
};
