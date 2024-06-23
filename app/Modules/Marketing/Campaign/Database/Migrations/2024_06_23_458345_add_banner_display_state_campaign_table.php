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
        Schema::table('marketing_campaigns', static function (Blueprint $table): void {
            $table->boolean('banner_display_state')
                ->index('campaigns_banner_display_state')
                ->default(true)
                ->after('is_active')
            ;
        });
    }

    public function down(): void
    {
        Schema::table('marketing_campaigns', static function (Blueprint $table): void {
            $table->dropIndex('campaigns_banner_display_state');
            $table->dropColumn('banner_display_state');
        });
    }
};
