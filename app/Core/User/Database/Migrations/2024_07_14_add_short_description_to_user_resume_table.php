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
        Schema::table('user_resumes', static function (Blueprint $table): void {
            $table->text('short_description')
                ->after('description')
                ->nullable()
            ;
        });
    }

    public function down(): void
    {
        Schema::table('user_resumes', static function (Blueprint $table): void {
            $table->dropColumn(['short_description']);
        });
    }
};
