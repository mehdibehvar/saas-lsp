<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lms_form_field_values', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('form_filed_id');
            $table->foreign('form_filed_id')->on('lms_form_fields')->references('id')->onDelete('cascade');

            $table->text('value');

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
        Schema::dropIfExists('lms_form_field_values');
    }
};
