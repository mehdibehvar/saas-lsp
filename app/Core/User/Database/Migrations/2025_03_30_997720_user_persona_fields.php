<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('persona_match');

            $table->unsignedBigInteger('persona_id')->nullable();
            $table->foreign('persona_id')
                ->on('core_personas')
                ->references('id')
                ->cascadeOnDelete();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('persona_id');

            $table->json('persona_match')->nullable();
        });
    }
};
