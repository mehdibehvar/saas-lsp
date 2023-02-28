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
        Schema::create('core_comments', function (Blueprint $table) {
            $table->id();
            $table->integer('entity_id');
            $table->string('entity_type', 64);
            $table->bigInteger('author_id')->nullable();
            $table->string('author_email', 256);
            $table->string('author_name', 256);
            $table->text('content');
            $table->json('meta')->nullable();
            $table->enum('status', ['pending', 'approved', 'spam', 'trash'])->default('pending');
            $table->integer('parent_id')->nullable();
            $table->string('ip', 32)->nullable();
            $table->dateTime('created_at')->useCurrent();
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
        Schema::dropIfExists('core_comments');
    }
};
