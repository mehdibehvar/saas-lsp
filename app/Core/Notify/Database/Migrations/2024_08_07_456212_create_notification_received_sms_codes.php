<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::create('notify_received_sms', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('code_id')
                ->nullable()
            ;
            $table->foreign('code_id')
                ->on('notify_sms_code_configs')
                ->references('id')
                ->cascadeOnDelete()
            ;

            $table->string('message', 256);
            $table->char('provider', 64);
            $table->char('sender', 16);
            $table->char('receptor', 16);
            $table->timestamp('received_at');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notify_received_sms');
    }
};
