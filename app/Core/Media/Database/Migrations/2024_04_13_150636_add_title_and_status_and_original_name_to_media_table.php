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
        Schema::table('media', static function (Blueprint $table): void {
            $table->string('title')->nullable()->after('name');
            $table->string('original_name')->nullable()->after('name');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('size');
        });
    }

    public function down(): void
    {
        Schema::table('media', static function (Blueprint $table): void {
            $table->dropColumn('title');
            $table->dropColumn('original_name');
            $table->dropColumn('status');
        });
    }
};
