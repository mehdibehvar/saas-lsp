<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('survey_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_id');
            $table->foreignId('survey_item_id');
            $table->string('title');
            // Just for quiz type
            $table->boolean('is_correct')->nullable();
            // Just for survey type ([candidate_3:10,candidate_4:50...])
            $table->json('candidates_values')->nullable();
            $table->string('image')->nullable();
            $table->foreign('survey_id')
                ->on('surveys')
                ->references('id')
                ->cascadeOnDelete();
            $table->foreign('survey_item_id')
                ->on('survey_items')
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
        Schema::dropIfExists('survey_options');
    }
};
