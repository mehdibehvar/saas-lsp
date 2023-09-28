<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Schema::table('super_types', function (Blueprint $table) {
            $table->renameColumn('entity', 'entity_type');
        });
    }

    public function down()
    {
        Schema::table('super_types', function (Blueprint $table) {
            $table->renameColumn('entity_type', 'entity');
        });
    }
};
