<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class() extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('marketing_banner_contents')) {
            Schema::rename('marketing_banner_contents', 'marketing_banner_position_slides');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('marketing_banner_position_slides')) {
            Schema::rename('marketing_banner_position_slides', 'marketing_banner_contents');
        }
    }
};
