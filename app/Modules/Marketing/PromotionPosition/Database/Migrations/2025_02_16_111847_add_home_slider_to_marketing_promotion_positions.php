<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    private const POSITION_SLUG = 'home-slider';

    public function up(): void
    {
        if (!$this->doesPositionRecordExist()) {
            DB::table('marketing_promotion_positions')->insert([
                'id' => 5,
                'slug' => self::POSITION_SLUG,
                'container' => 'website',
                'banner_type' => 'image',
                'name_fa' => 'اسلایدر صفحه اصلی',
                'name_en' => 'Home Slider',
                'width' => '400',
                'height' => '1000',
                'payload' => null,
                'created_at' => '2024-06-22 13:16:52',
                'updated_at' => '2024-06-22 13:16:52'
            ]);
        }
    }

    public function down(): void
    {
        if ($this->doesPositionRecordExist()) {
            DB::table('marketing_promotion_positions')
                ->where('slug', self::POSITION_SLUG)
                ->delete();
        }
    }

    private function doesPositionRecordExist(): bool
    {
        return DB::table('marketing_promotion_positions')
            ->where('slug', self::POSITION_SLUG)
            ->exists();
    }
};
