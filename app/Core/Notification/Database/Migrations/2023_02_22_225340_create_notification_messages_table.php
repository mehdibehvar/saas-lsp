<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{

    public function up()
    {
        Schema::create('notification_messages', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('event_id');
            $table->foreign('event_id')
                ->on('core_events')
                ->references('id')
                ->cascadeOnDelete();

            $table->string('title', 2048);
            $table->string('user_id_column', 128);

            $table->string('content_sms', 2048)->nullable();
            $table->text('content_mail')->nullable();
            $table->text('content_app')->nullable();
            $table->text('content_telegram')->nullable();

            $table->json('condition')->nullable();
            $table->json('payload')->nullable();
            $table->json('channels')->nullable()
                ->comment('[sms,email,app,telegram]');

            $table->boolean('is_active')->default(0);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notification_messages');
    }
};
