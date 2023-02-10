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
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 256);
            $table->string('name_en', 512);
            $table->string('name_fa', 1024);
            $table->string('icon_class', 256);
            $table->string('route_name');
            $table->text('description');
            $table->boolean('is_active');
            $table->integer('parent_id')->nullable();
            $table->integer('order');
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
        Schema::dropIfExists('modules');
    }
};
