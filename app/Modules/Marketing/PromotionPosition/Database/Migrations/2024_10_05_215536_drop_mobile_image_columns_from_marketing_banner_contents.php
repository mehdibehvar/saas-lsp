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
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('marketing_banner_contents', static function (Blueprint $table): void {
            $table->dropColumn(['mobile_image_id', 'mobile_image_url']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('marketing_banner_contents', static function (Blueprint $table): void {
            $table->unsignedBigInteger('mobile_image_id')->nullable()->after('promotion_position_id');
            $table->string('mobile_image_url')->nullable()->after('mobile_image_id');
        });
    }
};
