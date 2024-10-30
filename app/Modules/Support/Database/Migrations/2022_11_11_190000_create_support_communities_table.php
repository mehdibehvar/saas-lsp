<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('support_communities', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('parent_id')->index()->nullable();
            $table->foreign('parent_id')
                ->on('support_communities')
                ->references('id')
                ->nullOnDelete();

            $table->string('slug', 256)->index();
            $table->string('name_en', 256);
            $table->string('name_fa', 512);
            $table->string('icon_image', 512)->nullable()->comment('256x256');
            $table->string('icon_code', 4096)->nullable();
            $table->text('description')->nullable();
            $table->tinyInteger('is_active')->default(0)->index();

            $table->json('related_entities')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::table('support_topics', function (Blueprint $table) {
            $table->dropForeign(['community_id']);
        });
        Schema::table('support_communities', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
        });
        Schema::dropIfExists('support_communities');
    }
};
