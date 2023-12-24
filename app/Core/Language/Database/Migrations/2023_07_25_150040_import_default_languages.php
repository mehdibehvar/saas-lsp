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
        $languages = [
            [
                'key'        => 'fa',
                'name'       => 'فارسی',
                'icon'       => 'fa',
                'status'     => 1,
                'created_at' => Carbon\Carbon::now(),
            ],
        ];

        foreach ($languages as $language) {
            DB::table('languages')->insert([
                'key'        => $language['key'],
                'name'       => $language['name'],
                'icon'       => $language['icon'],
                'status'     => $language['status'],
                'created_at' => $language['created_at'],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('languages')->truncate();
    }
};
