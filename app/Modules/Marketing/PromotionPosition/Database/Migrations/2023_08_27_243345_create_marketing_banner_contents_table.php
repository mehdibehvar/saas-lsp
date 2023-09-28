<?php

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
        Schema::create('marketing_banner_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promotion_position_id');
            $table->string('desktop_image_url', 1024)->nullable();
            $table->string('mobile_image_url', 1024)->nullable();
            $table->string('link', 1024)->nullable();
            $table->text('title')->nullable();
            $table->text('subtitle')->nullable();
            $table->string('color')->nullable();
            $table->unsignedTinyInteger('bg_pattern')->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->tinyInteger('display_time_counter_hours')->nullable();
            $table->unsignedInteger('sort_order')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreign('promotion_position_id')
                ->on('marketing_promotion_positions')
                ->references('id')
                ->cascadeOnDelete();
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
        Schema::dropIfExists('marketing_banner_contents');
    }
};
