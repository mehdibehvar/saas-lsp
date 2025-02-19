<?php

use App\Modules\Marketing\PromotionPosition\Enums\BannerPositionType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    private const POSITION_SLUG = 'post-sidebar';

    public function up(): void
    {
        if (!$this->doesPositionRecordExist()) {
            DB::table('marketing_banner_positions')->insert([
                'id' => 4,
                'slug' => self::POSITION_SLUG,
                'banner_type' => BannerPositionType::Image->value,
                'name_fa' => 'سایدبار مقالات',
                'width' => '400',
                'height' => '400',
            ]);
        }
    }

    public function down(): void
    {
        DB::table('marketing_banner_positions')
            ->where('slug', self::POSITION_SLUG)
            ->delete();
    }

    private function doesPositionRecordExist(): bool
    {
        return DB::table('marketing_banner_positions')
            ->where('slug', self::POSITION_SLUG)
            ->exists();
    }
};
