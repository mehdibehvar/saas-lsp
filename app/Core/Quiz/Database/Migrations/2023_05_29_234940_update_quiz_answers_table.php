<?php

use App\Core\Quiz\Enums\AnswerStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('quiz_answers', function (Blueprint $table) {
            $table->dropColumn('is_correct');
            $table->enum('status', array_column(AnswerStatus::cases(), 'value'))
                ->default(AnswerStatus::Pending->value)->index()
                ->after('answer');
        });
    }

    public function down()
    {
        Schema::table('quiz_answers', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->boolean('is_correct')->nullable()->after('answer');
        });
    }
};
