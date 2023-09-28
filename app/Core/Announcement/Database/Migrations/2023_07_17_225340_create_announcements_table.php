<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Schema::create('core_announcements', function (Blueprint $table) {
            $table->id();

            $table->string('entity_type', 191)->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();

            $table->json('just_for_positions')->nullable();
            $table->json('just_for_users')->nullable();
            $table->json('payload')->nullable();

            $table->string('title', 256);
            $table->text('content');

            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('core_announcements');
    }
};
