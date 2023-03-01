<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{
    public function up()
    {
        Schema::create('organization_resources', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('organization_id');
            $table->foreign('organization_id')
                ->on('organizations')
                ->references('id')
                ->onDelete('cascade');

            $table->string('entity_type', 191);
            $table->unsignedBigInteger('entity_id');
            $table->index([
                              'entity_type',
                              'entity_id',
                          ], 'organization_resources_entity_type_entity_id_index');

            $table->json('payload')->nullable();

            $table->timestamp('expired_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('organization_resources');
    }
};
