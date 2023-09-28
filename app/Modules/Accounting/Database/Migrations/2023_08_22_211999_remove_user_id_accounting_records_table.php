<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('accounting_records', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }

    public function down()
    {
        Schema::table('accounting_records', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('entity_id')
                ->comment('اگر مربوط به کاربری بود مثلا مدرس کاربر');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();
        });
    }
};
