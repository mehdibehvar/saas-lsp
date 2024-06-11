<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('core_entity_has_attachment', function (Blueprint $table) {
            $table->enum('transfer_status', ['transferred', 'failed', 'none'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('core_entity_has_attachment', function (Blueprint $table) {
            $table->dropColumn('transfer_status');
        });
    }
};
