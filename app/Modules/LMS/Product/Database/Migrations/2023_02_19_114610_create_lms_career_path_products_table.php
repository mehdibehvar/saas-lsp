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
        Schema::create('lms_career_path_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('career_path_id');
            $table->foreign('career_path_id')->on('lms_career_paths')->references('id')->onDelete('cascade');

            $table->string('item_type');
            $table->unsignedBigInteger('item_id');

            $table->unsignedBigInteger('ord');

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
        Schema::dropIfExists('lms_career_path_products');
    }
};
