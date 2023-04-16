<?php

use App\Modules\Messenger\Conversation\Enums\ConversationUserStatus;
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
        Schema::create('messenger_conversations_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->foreignId('conversation_id')->nullable();
            $table->boolean('is_admin')->nullable()->default(false);
            $table->json('permissions')->nullable();
            $table->tinyInteger('status')->default(ConversationUserStatus::Active->value);
            $table->timestamp('latest_delivery_at')->nullable();
            $table->timestamp('latest_seen_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('conversation_id')->references('id')->on('messenger_conversations')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('messenger_conversations_users');
    }
};
