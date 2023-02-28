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
        Schema::create('cms_posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 512)->unique();
            $table->enum('type', ['post', 'page', 'video', 'podcast', 'qa']);
            $table->bigInteger('author_id');
            $table->string('title', 2048);
            $table->longText('content')->nullable();
            $table->string('thumbnail', 512)->nullable();
            $table->json('seo')->nullable();
            $table->json('media')->nullable();
            $table->json('meta')->nullable();
            $table->json('properties')->nullable();
            $table->enum('status', ['draft', 'pending', 'verified', 'published', 'archived', 'trash'])->default('draft');
            $table->text('note');
            $table->dateTime('deadline')->nullable();
            $table->json('persona_ids')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('published_at')->nullable();
            $table->dateTime('updated_at')->useCurrent();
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
        Schema::dropIfExists('cms_posts');
    }
};
