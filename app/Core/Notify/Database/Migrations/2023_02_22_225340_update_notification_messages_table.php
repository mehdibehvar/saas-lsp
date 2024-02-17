<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Schema::table('notification_messages', function (Blueprint $table) {
            $table->string('entity_type', 256)->nullable()->after('event_id');
            $table->unsignedBigInteger('entity_id')->nullable()->after('entity_type');
            $table->index(['entity_type', 'entity_id'], 'notification_messages_entity_type_entity_id_index');
        });
    }

    public function down()
    {
        Schema::table('notification_messages', function (Blueprint $table) {
            $table->dropIndex('notification_messages_entity_type_entity_id_index');
            $table->dropColumn('entity_type');
            $table->dropColumn('entity_id');
        });
    }
};
