<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{

    public function up()
    {
        Schema::create('okb_topics', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('creator_id');
            $table->foreign('creator_id')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->unsignedBigInteger('custom_type_id');
            $table->foreign('custom_type_id')
                ->on('entity_custom_types')
                ->references('id')
                ->onDelete('cascade');

            $table->string('title', 2048);
            $table->text('content');

            $table->string('entity_type', 191)->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->index([
                              'entity_type',
                              'entity_id',
                          ], 'topic_entity_type_entity_id_index');

            $table->unsignedTinyInteger('is_public')->index();
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('likes')->default(0);
            $table->json('likes_log')->nullable();
            $table->json('meta')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('okb_topics');
    }
};
