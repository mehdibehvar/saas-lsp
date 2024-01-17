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
        Schema::table('cms_hook_usages', function (Blueprint $table) {
            $table->foreign('hook_id')->references('id')->on('cms_hooks')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cms_hook_usages', function (Blueprint $table) {
            $table->dropForeign(['hook_id']);
        });
    }
};
