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
        Schema::table('messenger_messages', function (Blueprint $table) {
            $table->unsignedBigInteger('question_id')->nullable()->after('parent_id');
            $table->dropColumn('has_comment');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('messenger_messages', function (Blueprint $table) {
            $table->dropColumn('question_id');
            $table->boolean('has_comment')->default(false)->after('content');
        });
    }
};
