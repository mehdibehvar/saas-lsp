<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Modules\Survey\Enums\SurveyType;
use App\Modules\Survey\Enums\SurveyStatus;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('surveys', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('type')->default(SurveyType::SmartForm->value)->index();
            $table->tinyInteger('quiz_success_percent')->nullable();
            $table->tinyInteger('max_recommendations')->nullable();
            $table->string('slug')->unique()->index();
            $table->string('title');
            $table->text('content');
            $table->string("banner")->nullable();
            $table->json('allowed_roles')->nullable();
            $table->tinyInteger("status")->default(SurveyStatus::Draft->value)->index();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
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
        Schema::dropIfExists('surveys');
    }
};
