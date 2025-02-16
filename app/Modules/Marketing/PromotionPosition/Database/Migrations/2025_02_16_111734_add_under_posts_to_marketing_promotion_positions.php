<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    private const POSITION_SLUG = 'under-posts';

    public function up(): void
    {
        if (!$this->doesPositionRecordExist()) {
            DB::table('marketing_promotion_positions')->insert([
                'id' => 3,
                'slug' => self::POSITION_SLUG,
                'container' => 'website',
                'banner_type' => 'image',
                'name_fa' => 'بنر زیر مقاله',
                'name_en' => 'Under Posts',
                'width' => '200',
                'height' => '800',
                'payload' => null,
                'created_at' => '2024-06-22 13:13:41',
                'updated_at' => '2024-06-22 13:15:54'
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
