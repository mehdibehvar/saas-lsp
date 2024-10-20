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

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_metas', static function (Blueprint $table): void {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->noActionOnDelete()
            ;

            $table->string('meta_key', 256)->index();
            $table->text('meta_value');
            $table->unsignedSmallInteger('type')->index()
                ->comment('value 1 is user settings.')
            ;

            $table->timestamps();

            $table->unique(['user_id', 'meta_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_metas');
    }
};
