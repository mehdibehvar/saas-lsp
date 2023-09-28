<?php

use App\Core\Quiz\Enums\AnswerStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        // add SemiCorrect to enum status
        $enumValues = implode("', '", array_column(AnswerStatus::cases(), 'value'));
        $default = AnswerStatus::Pending->value;
        DB::statement("ALTER TABLE quiz_answers CHANGE COLUMN status status ENUM('$enumValues') NOT NULL DEFAULT '$default' COMMENT 'if(point>=80){correct}elseif(point<80 && point>=40){semi-correct}else{incorrect}'");

        Schema::table('quiz_answers', function (Blueprint $table) {
            $table->text('corrected_answer')->nullable()->after('answer');
        });
    }

    public function down()
    {
        // remove SemiCorrect to enum status
        $enumValues = array_column(AnswerStatus::cases(), 'value');
        $enumValues = array_filter($enumValues, function ($elm) {
            return $elm != AnswerStatus::SemiCorrect->value;
        });
        $enumValues = implode("', '", $enumValues);
        $default = AnswerStatus::Pending->value;
        DB::statement("ALTER TABLE quiz_answers CHANGE COLUMN status status ENUM('$enumValues') NOT NULL DEFAULT '$default'");

        Schema::table('quiz_answers', function (Blueprint $table) {
            $table->dropColumn('corrected_answer');
        });
    }
};
