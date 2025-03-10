<?php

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
        DB::transaction(function () {
            $invalidPositionIds = DB::table('marketing_banner_positions')
                ->whereNotIn('slug', $this->validSlugs)
                ->pluck('id')
                ->toArray();

            if (!empty($invalidPositionIds)) {
                DB::table('marketing_banner_position_slides')
                    ->whereIn('banner_position_id', $invalidPositionIds)
                    ->delete();

                DB::table('marketing_banner_positions')
                    ->whereIn('id', $invalidPositionIds)
                    ->delete();
            }
        });
    }

    public function down(): void
    {

    }
};
