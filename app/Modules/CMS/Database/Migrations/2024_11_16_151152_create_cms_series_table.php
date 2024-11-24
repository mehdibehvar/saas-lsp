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
        Schema::create('cms_series', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 512)->unique();
            $table->string('title_fa', 2048)->nullable();
            $table->string('title_en', 2048)->nullable();
            $table->enum('type', ['general', 'podcast', 'book']);
            $table->longText('description')->nullable();
            $table->string('thumbnail', 512)->nullable();
            $table->enum('status', ['draft', 'in_progress', 'completed', 'archived'])->default('draft');
            $table->json('cache')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->index(['created_by', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cms_series');
    }
};
