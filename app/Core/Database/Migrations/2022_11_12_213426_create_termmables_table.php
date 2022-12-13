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
        Schema::create('termmables', function (Blueprint $table) {
            $table->id();
            $table->integer('entity_id');
            $table->string('entity_type', 64);
            $table->integer('term_id');
            $table->enum('term_type', ['category', 'tag'])->nullable();
            $table->boolean('is_main')->default(false);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('termmables');
    }
};
