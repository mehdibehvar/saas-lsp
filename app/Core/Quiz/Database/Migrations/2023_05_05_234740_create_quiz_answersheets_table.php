<?php

use App\Core\Quiz\Enums\AnswersheetStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('quiz_answersheets', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('quiz_id');
            $table->foreign('quiz_id')
                ->on('quiz_quizzes')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('corrected_by')->nullable();
            $table->foreign('corrected_by')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->enum('status', array_column(AnswersheetStatus::cases(), 'value'));
            $table->boolean('is_time_up')->default(0);

            $table->unsignedInteger('point')
                ->nullable()->comment('CounterCache: some of questions max_points');

            $table->text('note')->nullable();
            $table->timestamp('corrected_at')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('quiz_answersheets');
    }
};
