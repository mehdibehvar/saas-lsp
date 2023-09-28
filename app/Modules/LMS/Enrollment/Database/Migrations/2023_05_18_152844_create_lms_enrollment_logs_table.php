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
        Schema::create('lms_enrollment_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_item_id'); //->unique()
            $table->unsignedBigInteger('enrollment_id')->nullable(); //->unique()
            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('visit_count')->default(0);
            $table->dateTime('first_visited_at')->nullable();
            $table->dateTime('first_played_at')->nullable();
            $table->dateTime('last_visited_at')->nullable();
            $table->dateTime('last_played_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->string('ip')->nullable();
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
        Schema::dropIfExists('lms_enrollment_logs');
    }
};
