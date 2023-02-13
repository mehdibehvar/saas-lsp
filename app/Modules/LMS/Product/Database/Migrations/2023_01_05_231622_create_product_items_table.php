<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lms_product_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('root_item')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('teacher_id')->default(0);
            $table->unsignedTinyInteger('type');
            $table->string('title', 200);
            $table->mediumText('description')->nullable();
            $table->boolean('is_demo')->default(0);
            $table->unsignedTinyInteger('is_wrapper')->default(0);
            $table->json('payload')->nullable();
            $table->unsignedBigInteger('order')->default(0);
            $table->unsignedBigInteger('creator_id');
            $table->dateTime('published_at')->nullable();
            $table->dateTime('scheduled_for')->nullable();
            $table->softDeletes();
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
        Schema::dropIfExists('product_items');
    }
};
