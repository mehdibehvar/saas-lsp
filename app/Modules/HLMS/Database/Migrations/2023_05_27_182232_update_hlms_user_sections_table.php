<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hlms_user_sections', function (Blueprint $table) {
            $table->unsignedBigInteger('module_id')->after('subscription_id');
            $table->foreign('module_id')
                ->on('hlms_modules')
                ->references('id')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('section_id');
            $table->foreign('section_id')
                ->on('hlms_sections')
                ->references('id')
                ->cascadeOnDelete();
        });
    }

    public function down()
    {
        Schema::create('hlms_user_sections', function (Blueprint $table) {

        });
    }
};
