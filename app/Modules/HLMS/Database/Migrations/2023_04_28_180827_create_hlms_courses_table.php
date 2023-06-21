<?php

use App\Modules\HLMS\Enums\CourseStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hlms_courses', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete();

            $table->string('slug', 256)->unique();
            $table->string('name_en', 256);
            $table->string('name_fa', 512);
            $table->text('description')->nullable();
            $table->json('teachers')->nullable();
            $table->unsignedBigInteger('price');
            $table->enum('status', array_column(CourseStatus::cases(), 'value'))
                ->default(CourseStatus::Draft->value);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hlms_courses');
    }
};
