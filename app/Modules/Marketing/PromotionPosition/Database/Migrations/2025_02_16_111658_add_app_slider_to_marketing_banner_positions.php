<?php

use App\Modules\Marketing\PromotionPosition\Enums\BannerPositionType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    private const POSITION_SLUG = 'app-slider';
    public function up(): void
    {
        if (!$this->doesPositionRecordExist()) {
            DB::table('marketing_banner_positions')->insert([
                'id' => 2,
                'slug' => 'app-slider',
                'banner_type' => BannerPositionType::Image->value,
                'name_fa' => 'اسلایدر اپلیکیشن',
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
            DB::table('marketing_banner_positions')
                ->where('slug', 'app-slider')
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
