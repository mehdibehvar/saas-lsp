<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up()
    {
        Schema::table('event_notification_configs', static function (Blueprint $table): void {
            $table->dropColumn('title');
            $table->dropColumn('content_sms');
            $table->dropColumn('content_mail');
            $table->dropColumn('content_app');
            $table->dropColumn('content_telegram');
            $table->dropColumn('channels');

            $table->unsignedBigInteger('notification_id')
                ->after('id');
            $table->unsignedBigInteger('creator_id')
                ->after('id');

            $table->foreign('notification_id', 'event_notification_configs_notification_id')
                ->on('notify_notifications')
                ->references('id')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
            ;
            $table->foreign('creator_id', 'event_notification_configs_creator_id')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
            ;
        });
    }

    public function down()
    {
        Schema::table('event_notification_configs', static function (Blueprint $table): void {
            $table->dropForeign('event_notification_configs_notification_id');
            $table->dropColumn('notification_id');
            $table->dropForeign('event_notification_configs_creator_id');
            $table->dropColumn('creator_id');

            $table->string('title', 256)->after('event_id');
            $table->string('content_sms', 2048)->nullable()->after('title');
            $table->text('content_mail')->nullable()->after('content_sms');
            $table->text('content_app')->nullable()->after('content_mail');
            $table->text('content_telegram')->nullable()->after('content_app');
            $table->json('channels')->nullable()
                ->after('content_telegram')
                ->comment('[sms,email,app,telegram]');
        });
    }
};
