<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use \App\Modules\Survey\Enums\SurveyShowType;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('surveys', function (Blueprint $table) {
            $table->tinyInteger('show_type')->default(SurveyShowType::MassShow->value)->after('status');
            // only for quiz
            $table->unsignedInteger('max_answer_time')->after('quiz_success_percent')->nullable('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('surveys', function (Blueprint $table) {
            $table->dropColumn([
                'show_type',
                'max_answer_time'
            ]);
        });
    }
};
