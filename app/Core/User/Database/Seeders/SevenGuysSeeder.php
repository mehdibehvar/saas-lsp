<?php

namespace App\Core\User\Database\Seeders;

use App\Core\User\Entities\User;
use Database\Seeders\PositionSeeder;
use Database\Seeders\UsersSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class SevenGuysSeeder extends Seeder
{
    public static Collection $users;

    public function run()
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

        if(self::$users->isEmpty()) {
            self::$users = User::query()->limit(2)->orderBy('id', 'ASC')->get();
        }
    }

    private static function init()
    {
        (new self)->run();
    }

    public static function getAllUsers(): Collection
    {
        if (!isset(self::$users) || self::$users == null) {
            self::init();
        }
        return self::$users;
    }

    public static function getRandomUser($number = 1): Collection | User
    {
        if (!isset(self::$users) || self::$users == null) {
            self::init();
        }

        if ($number == 1) {
            return self::$users->random($number)->first();
        }

        if ($number > self::$users->count()) {
            return self::$users;
        }

        return self::$users->random($number);
    }

    public static function getRandomUserId($number = 1): Collection | int
    {
        if (!isset(self::$users) || self::$users == null) {
            self::init();
        }

        if ($number == 1) {
            return self::$users->random($number)->pluck('id')->first();
        }

        if ($number > self::$users->count() || $number == -1) {
            return self::$users->pluck('id');
        }

        return self::$users->random($number)->pluck('id');
    }

    public static function getOwner(): User
    {
        if (!isset(self::$users) || self::$users == null) {
            self::init();
        }

        return self::$users->first();
    }
}
