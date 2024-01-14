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
            $table->unsignedBigInteger('persona_id')->nullable()->after('banner');
            $table->dropColumn(['persona_ids']);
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
            $table->json('persona_ids')->after('banner')->nullable();
            $table->dropColumn(['persona_id']);
        });
    }
};
