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

use App\Core\User\Services\UserSlugService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '0');

        $userSlugService = new UserSlugService();

        DB::table('users')->whereNull('slug')->orderBy('id')->chunkById(100, static function ($users): void {
            // simple progress :)
            echo '-';
            foreach ($users as $user) {
                $user->update([
                    'slug' => $userSlugService->make($user),
                ]);
            }
        });

        if (DB::table('users')
            ->whereNull('slug')
            ->exists()) {
            return $this->up();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', static function (Blueprint $table): void {
        });
    }
};
