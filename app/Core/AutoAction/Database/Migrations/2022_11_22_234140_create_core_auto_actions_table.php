<?php

use App\Core\AutoAction\Enums\AutoActionType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('core_auto_actions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('event_id');
            $table->foreign('event_id')
                ->on('core_events')
                ->references('id')
                ->noActionOnDelete();

            $table->enum('type', array_column(AutoActionType::cases(), 'value'));
            $table->string('target_action', 512)->nullable();
            $table->json('conditions')->nullable();
            $table->json('payload')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('core_auto_actions');
    }
};
