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
        Schema::table('lms_reviews', function (Blueprint $table) {
            $table->dropColumn('teachers_comment');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lms_reviews', function (Blueprint $table) {
            $table->json('teachers_comment')->nullable()->after('comment');
        });
    }
};
