<?php

use App\Core\Persona\Enums\UserQuestionCategory;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_questions', function (Blueprint $table) {
            $table->id();

            $table->enum('category', array_column(UserQuestionCategory::cases(), 'value'));
            $table->unsignedTinyInteger('is_descriptive');
            $table->string('question', 4096)->nullable();
            $table->json('options');
            $table->unsignedTinyInteger('point')->default(1)
                ->comment('Form 0 to 10');
            $table->unsignedTinyInteger('is_active')->default(1);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_questions');
    }
};
