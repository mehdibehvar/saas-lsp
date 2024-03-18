<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class() extends Migration {
    public function up(): void
    {
        Schema::table('notify_notifications_users', static function (Blueprint $table): void {
            $table->unsignedBigInteger('user_id')->nullable(true)->change();
            $table->string('email',255)
                ->nullable()
                ->after('user_id');
            $table->char('mobile',13)
                ->nullable()
                ->after('email');
            $table->string('telegram_chat_id',255)
                ->nullable()
                ->after('mobile');

        });
    }

    public function down(): void
    {
        Schema::table('notify_notifications_users', static function (Blueprint $table): void {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            $table->dropColumn('email');
            $table->dropColumn('telegram_chat_id');
        });
    }
};
