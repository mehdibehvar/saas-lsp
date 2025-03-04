<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class() extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('marketing_promotion_positions')) {
            Schema::rename('marketing_promotion_positions', 'marketing_banner_positions');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('marketing_banner_positions')) {
            Schema::rename('marketing_banner_positions', 'marketing_promotion_positions');
        }
    }
};
