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
        $user = User::query()->firstOrCreate(['mobile' => '09129619077', 'email' => 'avand.loghman+7@gmail.com'], [
            'real_name' => 'لقمان آوند',
            'display_name' => 'لقمان آوند',
            'code' => User::generateCode(),
            'password' => Hash::make('password'),
            'meta' => '{"otp": 168295,"otp_expires_at": "2023-03-16 10:41:17","mobile_verified": true,"email_verified": true}'
        ]);
        self::$users->push($user);

        $user = User::query()->firstOrCreate(['mobile' => '09392126508', 'email' => 'isamirsalehi@gmail.com'], [
            'real_name' => 'امیر صالحی',
            'display_name' => 'امیر صالحی',
            'code' => User::generateCode(),
            'password' => Hash::make('password'),
            'meta' => '{"otp": 168295,"otp_expires_at": "2023-03-16 10:41:17","mobile_verified": true,"email_verified": true}'
        ]);
        self::$users->push($user);

        $user = User::query()->firstOrCreate(['mobile' => '09125029564', 'email' => 'mgazorii@gmail.com'], [
            'real_name' => 'محمد گازری',
            'display_name' => 'محمد گازری',
            'code' => User::generateCode(),
            'password' => Hash::make('password'),
            'meta' => '{"otp": 168295,"otp_expires_at": "2023-03-16 10:41:17","mobile_verified": true,"email_verified": true}'
        ]);
        self::$users->push($user);

        $user = User::query()->firstOrCreate(['mobile' => '09168167426', 'email' => 'miladboshaghh@gmail.com'], [
            'real_name' => 'میلاد بسحاق',
            'display_name' => 'میلاد مسحاق',
            'code' => User::generateCode(),
            'password' => Hash::make('password'),
            'meta' => '{"otp": 168295,"otp_expires_at": "2023-03-16 10:41:17","mobile_verified": true,"email_verified": true}'
        ]);
        self::$users->push($user);

        $user = User::query()->firstOrCreate(['mobile' => '09391216509', 'email' => 'rezaghasemzadeh1@gmail.com'], [
            'real_name' => 'رضا',
            'display_name' => 'رضا',
            'code' => User::generateCode(),
            'password' => Hash::make('password'),
            'meta' => '{"otp": 168295,"otp_expires_at": "2023-03-16 10:41:17","mobile_verified": true,"email_verified": true}'
        ]);
        self::$users->push($user);

        $user = User::query()->firstOrCreate(['mobile' => '09398561672', 'email' => 'ali.khosravi15@yahoo.com'], [
            'real_name' => 'علی خسروی',
            'display_name' => 'علی خسروی',
            'code' => User::generateCode(),
            'password' => Hash::make('password'),
            'meta' => '{"otp": 168295,"otp_expires_at": "2023-03-16 10:41:17","mobile_verified": true,"email_verified": true}'
        ]);
        self::$users->push($user);
    }

    public static function getAllUsers(): Collection
    {
        return self::$users;
    }

    public static function getRandomUser($number = 1): Collection|User
    {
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
        if ($number == 1) {
            return self::$users->random($number)->pluck('id')->first();
        }

        if ($number > self::$users->count() || $number == -1) {
            return self::$users->pluck('id');
        }

        return self::$users->random($number)->pluck('id');
    }
}
