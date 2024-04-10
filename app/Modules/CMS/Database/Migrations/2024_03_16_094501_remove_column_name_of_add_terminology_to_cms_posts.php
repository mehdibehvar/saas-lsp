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
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $query = DB::table('migrations')
            ->where('migration', 'like', '%2024_06_16_093501_add_terminology_type_to_cms_posts%')
        ;
        $row = $query->first();

        if (null !== $row) {
            $query->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $query = DB::table('migrations')
            ->where('migration', 'like', '%2024_03_16_093501_add_terminology_type_to_cms_posts%')
        ;
        $row = $query->first();

        if (null !== $row) {
            $query->update([
                'migration' => '2024_06_16_093501_add_terminology_type_to_cms_posts ',
            ]);
        }
    }
};
