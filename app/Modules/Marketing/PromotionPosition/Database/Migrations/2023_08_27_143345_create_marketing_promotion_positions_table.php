<?php

use App\Modules\Marketing\PromotionPosition\Enums\BannerPositionSlidesType;
use App\Modules\Marketing\PromotionPosition\Enums\BannerPositionContainer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('marketing_promotion_positions', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 256)->unique()->index();
            $table->enum('container', array_column(BannerPositionContainer::cases(), 'value'))
                ->default(BannerPositionContainer::Website->value);
            $table->enum('banner_type', array_column(BannerPositionSlidesType::cases(), 'value'))
                ->default(BannerPositionSlidesType::Image->value);
            $table->string('name_fa');
            $table->string('name_en');
            $table->integer('width')->nullable();
            $table->integer('height')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('marketing_promotion_positions');
    }
};
