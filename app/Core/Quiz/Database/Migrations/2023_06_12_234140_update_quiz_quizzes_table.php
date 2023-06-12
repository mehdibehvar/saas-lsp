<?php

use App\Core\Quiz\Enums\DifficultyLevel;
use App\Core\Quiz\Enums\QuizType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('quiz_quizzes', function (Blueprint $table) {
            $table->unsignedSmallInteger('passing_percent')
                ->default(70)->after('max_point');
        });
    }

    public function down()
    {
        Schema::table('quiz_quizzes', function (Blueprint $table) {
            $table->dropColumn('passing_percent');
        });
    }
};
