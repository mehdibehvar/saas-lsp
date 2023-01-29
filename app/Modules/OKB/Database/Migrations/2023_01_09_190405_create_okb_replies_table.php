<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('okb_replies', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('replier_id');
            $table->foreign('replier_id')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->unsignedBigInteger('okb_topic_id');
            $table->foreign('okb_topic_id')
                ->on('okb_topics')
                ->references('id')
                ->onDelete('cascade');

            $table->text('content');
            $table->unsignedInteger('likes')->default(0);
            $table->json('likes_log')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('okb_replies');
    }
};
