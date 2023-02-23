<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{

    public function up()
    {
        Schema::create('notification_templates', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('event_id');
            $table->foreign('event_id')
                ->on('events')
                ->references('id')
                ->onDelete('cascade');

            $table->string('title', 2048);
            $table->string('content_sms', 2048);

            $table->text('content_email');
            $table->text('content_app');

            $table->json('payload')->nullable();
            $table->json('channels')->nullable()
                ->comment('[sms,email,app,telegram]');

            $table->boolean('is_active')->default(0);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notification_templates');
    }
};
