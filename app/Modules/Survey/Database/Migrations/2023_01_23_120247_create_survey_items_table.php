<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Modules\Survey\Enums\SurveyItemType;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('survey_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_id');
            $table->tinyInteger('type')->default(SurveyItemType::Content->value);
            $table->json('validation_rules')->nullable();
            $table->string('video')->nullable();
            $table->text('description')->nullable();
            $table->tinyInteger('ord')->default(0);
            // Score just for quiz type
            $table->integer('score')->nullable();
            $table->json('payload')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->foreign('survey_id')
                ->on('surveys')
                ->references('id')
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('survey_items');
    }
};
