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
        Schema::create('core_entity_has_attachment', function (Blueprint $table) {
            $table->unsignedBigInteger('attachment_id');
            $table->foreign('attachment_id')
                ->on('core_attachments')
                ->references('id')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('entity_id');
            $table->string('entity_type', 191);

            $table->primary(['attachment_id', 'entity_id', 'entity_type'], 'attachment_entity');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('core_entity_has_attachment');
    }
};
