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
    private array $validSlugs = [
        'site-topbar',
        'app-slider-top',
        'blog-post-bottom',
        'sidebar-banners',
        'home-hero-slider',
    ];

    public function up(): void
    {
        DB::transaction(function (): void {
            $invalidPositionIds = DB::table('marketing_banner_positions')
                ->whereNotIn('slug', $this->validSlugs)
                ->pluck('id')
                ->toArray()
            ;

            if (!empty($invalidPositionIds)) {
                DB::table('marketing_banner_position_slides')
                    ->whereIn('banner_position_id', $invalidPositionIds)
                    ->delete()
                ;

                DB::table('marketing_banner_positions')
                    ->whereIn('id', $invalidPositionIds)
                    ->delete()
                ;
            }
        });
    }

    public function down(): void
    {
    }
};
