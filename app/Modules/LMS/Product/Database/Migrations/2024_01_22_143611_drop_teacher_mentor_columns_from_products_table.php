<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lms_products', function (Blueprint $table) {
            if (Schema::hasColumns('lms_products', ['teachers', 'mentors', 'faculty'])) {
                $table->dropColumn(['teachers', 'mentors', 'faculty']);
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
