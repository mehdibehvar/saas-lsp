<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cms_posts', static function (Blueprint $table): void {
            DB::statement("ALTER TABLE `cms_posts` MODIFY `type` ENUM('post', 'page', 'video', 'podcast', 'gallery','terminology','encyclopedia') NOT NULL");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cms_posts', static function (Blueprint $table): void {
            DB::statement("ALTER TABLE `cms_posts` MODIFY `type` ENUM('post', 'page', 'video', 'podcast', 'gallery','terminology') NOT NULL");
        });
    }
};
