<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('core_comments', function (Blueprint $table) {
            $table->bigInteger('author_id')->comment('نویسنده کامنت')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('core_comments', function (Blueprint $table) {
            $table->bigInteger('author_id')->nullable()->change();
        });
    }
};
