<?php

use App\Modules\Marketing\PromotionPosition\Enums\BannerPositionType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    private const POSITION_SLUG = 'tobbar-position';
    public function up(): void
    {
        if (!$this->doesPositionRecordExist()) {
            DB::table('marketing_banner_positions')->insert([
                'id' => 1,
                'slug' => 'tobbar-position',
                'banner_type' => BannerPositionType::Html->value,
                'name_fa' => 'نوار بالای سایت',
                'width' => '100',
                'height' => '1000',
            ]);
        }
    }

    public function down(): void
    {
        if ($this->doesPositionRecordExist()) {
            DB::table('marketing_banner_positions')
                ->where('slug', 'tobbar-position')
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
