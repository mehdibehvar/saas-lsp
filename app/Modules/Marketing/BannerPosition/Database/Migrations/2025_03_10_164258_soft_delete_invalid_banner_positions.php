<?php

use Carbon\Carbon;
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
            $now = Carbon::now()->toDateTimeString();
            $invalidPositionIds = $this->getInvalidPositionIds();

            if (!empty($invalidPositionIds)) {
                DB::table('marketing_banner_position_slides')
                    ->whereIn('banner_position_id', $invalidPositionIds)
                    ->whereNull('deleted_at')
                    ->update(['deleted_at' => $now]);

                DB::table('marketing_banner_positions')
                    ->whereIn('id', $invalidPositionIds)
                    ->whereNull('deleted_at')
                    ->update(['deleted_at' => $now]);
            }
        });
    }

    private function getInvalidPositionIds(): array
    {
        return DB::table('marketing_banner_positions')
            ->whereNotIn('slug', $this->validSlugs)
            ->whereNull('deleted_at')
            ->pluck('id')
            ->toArray();
    }
    public function down(): void
    {

    }
};
