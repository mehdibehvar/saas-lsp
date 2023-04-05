<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('support_topics', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('creator_id')->comment('ایجاد کننده تاپیک');
            $table->foreign('creator_id')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->unsignedBigInteger('community_id')->nullable();
            $table->foreign('community_id')
                ->on('support_communities')
                ->references('id')
                ->onDelete('cascade');

            $table->unsignedTinyInteger('section');
            $table->boolean('hide_in_community')->default(false);
            $table->string('title', 255);
            $table->text('content');

            $table->string('entity_type', 191)->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->index([
                               'entity_type',
                               'entity_id',
                           ], 'topic_entity_type_entity_id_index');

            $table->unsignedTinyInteger('status')->index();
            $table->unsignedInteger('second')->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('likes')->default(0);
            $table->json('likes_log')->nullable();
            $table->unsignedInteger('reply_count')->default(0);
            $table->tinyInteger('is_anonymous');

            $table->timestamp('closed_at')->nullable();
            $table->unsignedBigInteger('closed_by')->nullable()->comment('کاربری که تاپیک را بسته');
            $table->foreign('closed_by')
                ->on('users')
                ->references('id')
                ->onDelete('set null');

            $table->timestamp('resolved_at')->nullable();
            $table->unsignedBigInteger('resolved_by')->nullable()->comment('کاربری که تاپیک را حل کرده');
            $table->foreign('resolved_by')
                ->on('users')
                ->references('id')
                ->onDelete('set null');

            $table->timestamp('first_replied_at')->nullable();
            $table->unsignedBigInteger('first_replied_by')->nullable()->comment('کاربری که اولین پاسخ را داده');
            $table->foreign('first_replied_by')
                ->on('users')
                ->references('id')
                ->onDelete('set null');

            $table->timestamp('last_replied_at')->nullable();
            $table->unsignedBigInteger('last_replied_by')->nullable()->comment('کاربری که آخرین پاسخ را داده');
            $table->foreign('last_replied_by')
                ->on('users')
                ->references('id')
                ->onDelete('set null');

            $table->timestamp('creator_last_seen_at')->nullable();

            $table->unsignedBigInteger('deleted_by')->nullable()->comment('کاربری که تیکت را حذف کرده');
            $table->foreign('deleted_by')
                ->on('users')
                ->references('id')
                ->onDelete('set null');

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
        Schema::dropIfExists('topics');
    }
};
