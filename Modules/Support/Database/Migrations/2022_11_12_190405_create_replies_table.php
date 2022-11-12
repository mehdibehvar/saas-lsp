<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('replies', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('replier_id');
            $table->foreign('replier_id')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->unsignedBigInteger('topic_id');
            $table->foreign('topic_id')
                ->on('topics')
                ->references('id')
                ->onDelete('cascade');

            $table->text('content');
            $table->unsignedTinyInteger('is_verified')->default(0);
            $table->unsignedTinyInteger('rate')->nullable();
            $table->integer('votes_sum')->default(0);

            $table->timestamp('replied_at')->nullable();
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
        Schema::dropIfExists('replies');
    }
};
