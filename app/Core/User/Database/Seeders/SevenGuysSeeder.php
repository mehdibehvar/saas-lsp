<?php

namespace App\Core\User\Database\Seeders;

use App\Core\User\Entities\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

class SevenGuysSeeder extends Seeder
{
    public static Collection $users;

    public function run()
    {
        self::$users = collect();
        $user = User::query()
            ->firstOrCreate(['mobile' => '09129619077'], [
                'real_name' => 'خدای پلتفرم',
                'display_name' => 'خدای پلتفرم',
                'email' => 'god@loghman.solutions',
                'mobile' => '09129619077',
                'password' => Hash::make('password'),
                'meta' => ['mobile_verified' => true, 'email_verified' => true]
            ]);
        self::$users->push($user);

        $user = User::query()
            ->firstOrCreate(['mobile' => '09392126508', 'email' => 'isamirsalehi@gmail.com'], [
                'real_name' => 'امیر صالحی',
                'display_name' => 'امیر صالحی',
                'password' => Hash::make('password'),
                'meta' => ['mobile_verified' => true, 'email_verified' => true],
            ]);
        self::$users->push($user);

        $user = User::query()->firstOrCreate(['mobile' => '09125029564', 'email' => 'mgazorii@gmail.com'], [
            'real_name' => 'محمد گازری',
            'display_name' => 'محمد گازری',
            'password' => Hash::make('password'),
            'meta' => ['mobile_verified' => true, 'email_verified' => true],
        ]);
        self::$users->push($user);

        $user = User::query()
            ->firstOrCreate(['mobile' => '09168167426', 'email' => 'miladboshaghh@gmail.com'], [
                'real_name' => 'میلاد بسحاق',
                'display_name' => 'میلاد مسحاق',
                'password' => Hash::make('password'),
                'meta' => ['mobile_verified' => true, 'email_verified' => true],
            ]);
        self::$users->push($user);

        $user = User::query()
            ->firstOrCreate(['mobile' => '09391216509', 'email' => 'rezaghasemzadeh1@gmail.com'], [
                'real_name' => 'رضا',
                'display_name' => 'رضا',
                'password' => Hash::make('password'),
                'meta' => ['mobile_verified' => true, 'email_verified' => true],
            ]);
        self::$users->push($user);

        $user = User::query()
            ->firstOrCreate(['mobile' => '09398561672', 'email' => 'alikhosravi175@gmail.com'], [
                'real_name' => 'علی خسروی',
                'display_name' => 'علی خسروی',
                'password' => Hash::make('password'),
                'meta' => ['mobile_verified' => true, 'email_verified' => true],
            ]);
        self::$users->push($user);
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

    public static function getRandomUser($number = 1): Collection|User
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

    public static function getRandomUserId($number = 1): Collection|int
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

        return self::$users[0];
    }
}
