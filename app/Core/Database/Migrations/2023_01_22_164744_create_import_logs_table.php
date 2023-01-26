<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Schema::create('import_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('site_id');
            $table->foreign('site_id')
                ->on('import_sites')
                ->references('id')
                ->onDelete('cascade');

            $table->unsignedBigInteger('in_site_id');
            $table->string('in_site_type', 64);
            $table->string('entity_type');
            $table->unsignedBigInteger('entity_id');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('import_logs');
    }
};
