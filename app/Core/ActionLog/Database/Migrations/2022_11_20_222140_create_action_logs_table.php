<?php

use App\Core\ActionLog\Enums\ActionLogType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('core_action_logs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete();

            $table->string('entity_type', 191);
            $table->unsignedBigInteger('entity_id');
            $table->index([
                              'entity_type',
                              'entity_id',
                          ], 'mentor_entity_type_entity_id_index');

            $table->enum('action', array_column(ActionLogType::cases(), 'value'));
            $table->tinyInteger('value')->nullable();
            // ip, device, os, deviceType, screenSize, ...
            $table->json('info')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('core_action_logs');
    }
};
