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
        Schema::create('core_platform', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['module', 'sub_module', 'entity']);
            $table->string('slug', 256);
            $table->string('name_en', 512);
            $table->string('name_fa', 1024);
            $table->json('alternative_names')->nullable();
            $table->string('namespace', 512);
            $table->string('icon_class', 256)->nullable();
            $table->string('route_name')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active');
            $table->integer('parent_id')->nullable();
            $table->integer('order')->nullable();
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
        Schema::dropIfExists('core_platform');
    }
};
