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
        Schema::create('marketing_banners', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 256)->unique()->index();
            $table->string('title', 1024);
            $table->string('image', 1024);
            $table->string('url', 1024);
            $table->integer('width');
            $table->integer('height');
            $table->boolean('is_active')->default(true);
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('marketing_banners');
    }
};
