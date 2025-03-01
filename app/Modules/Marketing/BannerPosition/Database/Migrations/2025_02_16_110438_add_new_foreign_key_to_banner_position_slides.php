<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('marketing_banner_contents', function (Blueprint $table) {
            $table->foreign('banner_position_id')
                ->references('id')
                ->on('marketing_banner_positions')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('marketing_banner_contents', function (Blueprint $table) {
            $table->dropForeign(['banner_position_id']);
        });
    }
};
