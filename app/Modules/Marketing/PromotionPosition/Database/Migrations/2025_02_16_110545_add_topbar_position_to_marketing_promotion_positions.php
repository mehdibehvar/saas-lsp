<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    private const POSITION_SLUG = 'tobbar-position';
    public function up(): void
    {
        if (!$this->doesPositionRecordExist()) {
            DB::table('marketing_promotion_positions')->insert([
                'id' => 1,
                'slug' => 'tobbar-position',
                'container' => 'website',
                'banner_type' => 'html',
                'name_fa' => 'نوار بالای سایت',
                'name_en' => 'Tobbar Position',
                'width' => '100',
                'height' => '1000',
                'payload' => null,
                'created_at' => '2023-09-26 11:03:35',
                'updated_at' => '2023-09-26 11:03:35'
            ]);
        }
    }

    public function down(): void
    {
        if ($this->doesPositionRecordExist()) {
            DB::table('marketing_promotion_positions')
                ->where('slug', 'tobbar-position')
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
