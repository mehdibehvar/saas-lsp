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
        Schema::table('survey_items', function (Blueprint $table) {
            $table->dropColumn('score');
        });
        Schema::table('survey_items', function (Blueprint $table) {
            $table->decimal('score')->default(0.00)->after('ord');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('survey_items', function (Blueprint $table) {
            $table->decimal('score')->nullable()->change();
        });
    }
};
