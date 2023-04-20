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
        Schema::create('hr_positions', function (Blueprint $table) {
            $table->id();

            $table->string('name_fa');
            $table->string('name_en');
            $table->json('team_ids')->nullable();
            $table->json('competency_model')->nullable();
            $table->json('duties')->nullable();
            $table->unsignedBigInteger('parent')->nullable();
            $table->boolean('is_hiring');
            $table->boolean('hidden')->default(false);
            $table->json('meta');
            $table->json('roles')->nullable();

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
        Schema::dropIfExists('hr_positions');
    }
};
