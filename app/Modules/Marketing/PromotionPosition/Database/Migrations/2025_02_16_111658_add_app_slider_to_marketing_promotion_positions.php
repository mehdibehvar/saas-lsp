<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    private const POSITION_SLUG = 'app-slider';
    public function up(): void
    {
        if (!$this->doesPositionRecordExist()) {
            DB::table('marketing_promotion_positions')->insert([
                'id' => 2,
                'slug' => 'app-slider',
                'container' => 'app',
                'banner_type' => 'image',
                'name_fa' => 'اسلایدر اپلیکیشن',
                'name_en' => 'App Slider',
                'width' => '280',
                'height' => '360',
                'payload' => null,
                'created_at' => '2023-09-26 11:14:12',
                'updated_at' => '2023-09-26 11:14:12'
            ]);
        }
    }

    public function down(): void
    {
        if ($this->doesPositionRecordExist()) {
            DB::table('marketing_promotion_positions')
                ->where('slug', 'app-slider')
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
