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

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $publicSettings = [
            'business_type',
            'panel_url',
            'client_url',
            'logo_icon_url',
            'favicon_urls',
            '_env_locale',
            'default_position',
            'password_difficulty',
            '_env_video_streaming_provider',
            'seo_title_postfix',
            'hook_url_variabled',
            'png_logo_url',
            'default_image_url',
        ];
        DB::table('core_settings')->whereIn('key', $publicSettings)->update([
            'is_private' => 0,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $publicSettings = [
            'business_type',
            'panel_url',
            'client_url',
            'logo_icon_url',
            'favicon_urls',
            '_env_locale',
            'default_position',
            'password_difficulty',
            '_env_video_streaming_provider',
            'seo_title_postfix',
            'hook_url_variabled',
            'png_logo_url',
            'default_image_url',
        ];
        DB::table('core_settings')->whereIn('key', $publicSettings)->update([
            'is_private' => 1,
        ]);
    }
};
