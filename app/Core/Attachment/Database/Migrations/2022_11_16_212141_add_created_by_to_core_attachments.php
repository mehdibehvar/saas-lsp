<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('core_attachments', 'created_by')) {
            Schema::table('core_attachments', function (Blueprint $table) {
                $table->unsignedBigInteger('created_by')->after('type');
                $table->foreign('created_by')
                    ->on('users')
                    ->references('id')
                    ->noActionOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::table('core_attachments', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropColumn('created_by');
        });
    }
};
