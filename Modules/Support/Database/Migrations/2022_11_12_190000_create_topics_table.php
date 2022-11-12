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
        Schema::create('topics_table', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('creator_id');
            $table->foreign('creator_id')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->unsignedBigInteger('category_id');

            $table->unsignedTinyInteger('subject');
            $table->string('title', 255);
            $table->text('content');
            $table->unsignedInteger('product_id');

            $table->string('model_type', 191);
            $table->unsignedBigInteger('model_id');
            $table->index([
                               'model_type',
                               'model_id',
                           ], 'topic_model_type_model_id_index');

            $table->unsignedTinyInteger('status');
            $table->unsignedInteger('second')->nullable();

            $table->unsignedInteger('views')->default(0);
            $table->integer('votes_sum')->default(0);
            $table->unsignedInteger('reply_count')->default(0);
            $table->tinyInteger('is_anonymous');

            $table->timestamp('closed_at')->nullable();
            $table->unsignedBigInteger('closed_by');
            $table->foreign('closed_by')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->timestamp('resolved_at')->nullable();
            $table->unsignedBigInteger('resolved_by');
            $table->foreign('resolved_by')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->timestamp('first_replied_at')->nullable();
            $table->unsignedBigInteger('first_replied_by');
            $table->foreign('first_replied_by')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->timestamp('last_replied_at')->nullable();
            $table->unsignedBigInteger('last_replied_by');
            $table->foreign('last_replied_by')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->timestamp('creator_last_seen_at')->nullable();

            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by');
            $table->foreign('deleted_by')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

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
        Schema::dropIfExists('topics_table');
    }
};
