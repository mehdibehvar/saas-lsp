<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('core_entities_map', function (Blueprint $table) {
            $table->id();

            $table->string('table_name', 256);
            $table->string('namespace', 512);
            $table->json('payload')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('core_entities_map');
    }
};
