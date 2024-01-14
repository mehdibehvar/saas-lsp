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
        Schema::table('cms_hooks', function (Blueprint $table) {
            $table->foreign('persona_id')->references('id')->on('core_personas')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cms_hooks', function (Blueprint $table) {
            $table->dropForeign('cms_hooks_persona_id_foreign');
        });
    }
};
