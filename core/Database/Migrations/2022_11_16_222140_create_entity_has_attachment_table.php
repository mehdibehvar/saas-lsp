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
        Schema::create('entity_has_attachment', function (Blueprint $table) {
            $table->unsignedBigInteger('attachment_id');
            $table->unsignedBigInteger('entity_id');
            $table->string('entity_type', 191);

            $table->primary(['attachment_id', 'entity_id', 'entity_type'], 'attachment_entity');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('entity_has_attachment');
    }
};
