<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('core_attachments', function (Blueprint $table) {
            $table->id();
            $table->string('title', 250)->nullable();
            $table->string('stream_service', 64)->nullable();
            $table->string('stream_id', 100)->nullable();
            $table->string('url', 100)->nullable();
            $table->unsignedBigInteger('size');
            $table->unsignedInteger('duration')->nullable();
            $table->unsignedTinyInteger('type');

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::table('core_gallery_images', function (Blueprint $table) {
            $table->dropForeign(['attachment_id']);
        });
        Schema::dropIfExists('core_attachments');
    }
};
