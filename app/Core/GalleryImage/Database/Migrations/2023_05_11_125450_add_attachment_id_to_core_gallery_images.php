<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('core_gallery_images', function (Blueprint $table) {
            $table->foreignId('attachment_id')->nullable();
            $table->foreign('attachment_id')
                ->references('id')
                ->on('core_attachments')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('core_gallery_images', function (Blueprint $table) {
            $table->dropForeign(['attachment_id']);
            $table->dropColumn('attachment_id');
        });
    }
};
