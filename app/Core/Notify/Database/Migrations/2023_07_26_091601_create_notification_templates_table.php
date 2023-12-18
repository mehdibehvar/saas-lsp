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
        Schema::create('notify_notification_templates', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('identifier')->nullable();
            $table->unsignedTinyInteger('type')->comment('0:local, 1:online');
            $table->json('vars');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['name', 'identifier', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notify_notification_templates');
    }
};
