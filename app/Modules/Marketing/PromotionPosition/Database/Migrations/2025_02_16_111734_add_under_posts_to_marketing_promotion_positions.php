<?php

use App\Modules\Marketing\PromotionPosition\Enums\BannerPositionType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    private const POSITION_SLUG = 'under-posts';

    public function up(): void
    {
        if (!$this->doesPositionRecordExist()) {
            DB::table('marketing_banner_positions')->insert([
                'id' => 3,
                'slug' => self::POSITION_SLUG,
                'banner_type' => BannerPositionType::Image->value,
                'name_fa' => 'بنر زیر مقاله',
                'width' => '200',
                'height' => '800',
            ]);
        }
    }

    public function down(): void
    {
        if ($this->doesPositionRecordExist()) {
            DB::table('marketing_banner_positions')
                ->where('slug', self::POSITION_SLUG)
                ->delete();
        }
    }

    private function doesPositionRecordExist(): bool
    {
        return DB::table('marketing_banner_positions')
            ->where('slug', self::POSITION_SLUG)
            ->exists();
    }
};
