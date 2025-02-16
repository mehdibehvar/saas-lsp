<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    private const POSITION_SLUG = 'post-sidebar';

    public function up(): void
    {
        if (!$this->doesPositionRecordExist()) {
            DB::table('marketing_promotion_positions')->insert([
                'id' => 4,
                'slug' => self::POSITION_SLUG,
                'container' => 'website',
                'banner_type' => 'image',
                'name_fa' => 'سایدبار مقالات',
                'name_en' => 'Post Sidebar',
                'width' => '400',
                'height' => '400',
                'payload' => null,
                'created_at' => '2024-06-22 13:15:34',
                'updated_at' => '2024-06-22 13:16:03'
            ]);
        }
    }

    public function down(): void
    {
        DB::table('marketing_promotion_positions')
            ->where('slug', self::POSITION_SLUG)
            ->delete();
    }

    private function doesPositionRecordExist(): bool
    {
        return DB::table('marketing_promotion_positions')
            ->where('slug', self::POSITION_SLUG)
            ->exists();
    }
};
