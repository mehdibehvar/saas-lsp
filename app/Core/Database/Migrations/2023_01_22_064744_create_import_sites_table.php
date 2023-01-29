<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Schema::create('import_sites', function (Blueprint $table) {
            $table->id();
            $table->string('site_url', 191);
            $table->string('api_key', 255)->index();
            $table->json('payload')->nullable();
            $table->string('in_process', 127)->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('import_sites');
    }
};
