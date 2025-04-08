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

namespace App\Core\User\Database\Seeders;

use App\Core\User\Entities\User;
use Database\Seeders\PositionSeeder;
use Database\Seeders\UsersSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class SevenGuysSeeder extends Seeder
{
    public static Collection $users;

    public function run(): void
    {
        $this->call([
            PositionSeeder::class,
            UsersSeeder::class,
        ]);

        self::$users = User::query()->whereIn(
            'email',
            [
                'god@loghman.solutions',
                'isamirsalehi@gmail.com',
                'dadkhah.ir@gmail.com',
                'dadkhah.ir+planet@gmail.com',
                'mgazorii@gmail.com',
                'miladboshaghh@gmail.com',
                'rezaghasemzadeh1@gmail.com',
                'alikhosravi175@gmail.com',
            ]
        )->get();

        if (self::$users->isEmpty()) {
            self::$users = User::query()->limit(2)->orderBy('id', 'ASC')->get();
        }
    }

    public static function getAllUsers(): Collection
    {
        if (!isset(self::$users) || null === self::$users) {
            self::init();
        }

        return self::$users;
    }

    public static function getRandomUser($number = 1): Collection|User
    {
        if (!isset(self::$users) || null === self::$users) {
            self::init();
        }

        if (1 === $number) {
            return self::$users->random($number)->first();
        }

        if ($number > self::$users->count()) {
            return self::$users;
        }

        return self::$users->random($number);
    }

    public static function getRandomUserId($number = 1): Collection|int
    {
        if (!isset(self::$users) || null === self::$users) {
            self::init();
        }

        if (1 === $number) {
            return self::$users->random($number)->pluck('id')->first();
        }

        if ($number > self::$users->count() || -1 === $number) {
            return self::$users->pluck('id');
        }

        return self::$users->random($number)->pluck('id');
    }

    public static function getOwner(): User
    {
        if (!isset(self::$users) || null === self::$users) {
            self::init();
        }

        return self::$users->first();
    }

    private static function init(): void
    {
        (new self())->run();
    }
}
