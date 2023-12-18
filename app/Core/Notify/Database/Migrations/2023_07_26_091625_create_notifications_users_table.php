<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notify_notifications_users', function (Blueprint $table): void {
            $table->id();
            $table->bigInteger('notification_id')->unsigned();
            $table->bigInteger('user_id')->unsigned();
            $table->tinyInteger('status')
                ->unsigned()
                ->index()
                ->comment('0:init, 1:queued, 2:sent, 3:read, 4:failed, 5:trying_to_send')
            ;

            $table->text('error')->nullable();
            $table->text('template')->nullable();
            $table->dateTime('send_at')->nullable();
            $table->dateTime('read_at')->index()->nullable();
            $table->tinyInteger('try_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('notification_id')
                ->on('notify_notifications')
                ->references('id')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
            ;

            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
            ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notify_notifications_users');
    }
};
