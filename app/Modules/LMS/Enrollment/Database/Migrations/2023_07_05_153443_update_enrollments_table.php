<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Schema::table('lms_enrollments', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')
                ->nullable()->after('user_id');

            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('lms_enrollments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('created_by');
        });
    }
};
