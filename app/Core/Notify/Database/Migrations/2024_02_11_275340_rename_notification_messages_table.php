<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up()
    {
        Schema::rename('notification_messages', 'event_notification_configs');
    }

    public function down()
    {
        Schema::rename('event_notification_configs', 'notification_messages');
    }
};
