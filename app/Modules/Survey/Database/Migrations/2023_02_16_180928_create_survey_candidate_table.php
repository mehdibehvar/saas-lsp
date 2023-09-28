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
        Schema::create('survey_candidate', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_id');
            $table->foreignId('candidate_id');
            $table->unique(['survey_id', 'candidate_id']);
            $table->foreign('survey_id')
                ->on('surveys')
                ->references('id')
                ->cascadeOnDelete();
            $table->foreign('candidate_id')
                ->on('survey_candidates')
                ->references('id')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('survey_candidate');
    }
};
