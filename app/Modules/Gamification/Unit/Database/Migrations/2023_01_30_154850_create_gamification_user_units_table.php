<?php

use App\Modules\Gamification\Unit\Enums\UserUnitType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gamification_user_units', function (Blueprint $table) {
            $table->id();
            $table->enum('type', array_column(UserUnitType::cases(), 'value'));

            $table->unsignedBigInteger('from_id')->nullable()->comment('انتقال دهنده واحد');
            $table->foreign('from_id')
                ->on('users')
                ->references('id')
                ->onDelete('no action');

            $table->unsignedBigInteger('to_id')->nullable()->comment('کاربری که واحد را کسب کرده');
            $table->foreign('to_id')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')
                ->on('gamification_units')
                ->references('id')
                ->onDelete('cascade');

            $table->unsignedBigInteger('event_id');
            $table->foreign('event_id')
                ->on('events')
                ->references('id')
                ->onDelete('no action');

            $table->unsignedBigInteger('actor_id')->comment('کاربری که باعث اختصاص واحد شده');
            $table->foreign('actor_id')
                ->on('users')
                ->references('id')
                ->onDelete('no action');

            $table->integer('count');
            $table->string('entity_type', 256);
            $table->unsignedInteger('entity_id');
            $table->json('spent_details')->nullable()
                ->comment('{ type: "transfer|convert", convert_type: "coupon|course|cash|...", convert_result: "coupon_id|course_id|...", }');
            $table->json('payload')->nullable()
                ->comment('description & ...');

            $table->dateTime('expired_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gamification_user_units');
    }
};
