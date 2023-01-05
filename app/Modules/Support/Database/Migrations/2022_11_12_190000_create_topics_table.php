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
        Schema::create('topics', function (Blueprint $table) {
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
            $table->string('attachment', 255)->nullable();

            $table->string('entity_type', 191);
            $table->unsignedBigInteger('entity_id');
            $table->index([
                               'entity_type',
                               'entity_id',
                           ], 'topic_entity_type_entity_id_index');

            $table->unsignedTinyInteger('status');
            $table->unsignedInteger('second')->nullable();

            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('likes')->default(0);
            $table->json('likes_log')->nullable();
            $table->unsignedInteger('reply_count')->default(0);
            $table->tinyInteger('is_anonymous');

            $table->timestamp('closed_at')->nullable();
            $table->unsignedBigInteger('closed_by')->nullable();
            $table->foreign('closed_by')
                ->on('users')
                ->references('id')
                ->onDelete('set null');

            $table->timestamp('resolved_at')->nullable();
            $table->unsignedBigInteger('resolved_by')->nullable();
            $table->foreign('resolved_by')
                ->on('users')
                ->references('id')
                ->onDelete('set null');

            $table->timestamp('first_replied_at')->nullable();
            $table->unsignedBigInteger('first_replied_by')->nullable();
            $table->foreign('first_replied_by')
                ->on('users')
                ->references('id')
                ->onDelete('set null');

            $table->timestamp('last_replied_at')->nullable();
            $table->unsignedBigInteger('last_replied_by')->nullable();
            $table->foreign('last_replied_by')
                ->on('users')
                ->references('id')
                ->onDelete('set null');

            $table->timestamp('creator_last_seen_at')->nullable();

            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->foreign('deleted_by')
                ->on('users')
                ->references('id')
                ->onDelete('set null');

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
        Schema::dropIfExists('topics');
    }
};
