<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('owner_id');
            $table->foreign('owner_id')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id')
                ->on('organizations')
                ->references('id')
                ->onDelete('set null');


            $table->string('slug', 64);
            $table->enum('size', ['personal','small','medium','large','enterprise']);
            $table->string('name_fa', 256);
            $table->string('name_en', 128);
            $table->string('logo_url', 256)->nullable();
            $table->text('description');

            $table->json('supervisors_id')->nullable();
            $table->json('payload')->nullable();

            $table->integer('max_discount_percent')->default(20);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('organizations');
    }
};
