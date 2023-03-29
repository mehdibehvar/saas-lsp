<?php

namespace App\Core\User\Database\Seeders;

use App\Core\User\Entities\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SevenGuysSeeder extends Seeder
{
    public function run()
    {
        User::firstOrCreate(['mobile' => '09171490166', 'email' => 'avand.loghman@gmail.com',], [
            'real_name' => 'لقمان آوند',
            'display_name' => 'لقمان آوند',
            'code' => User::generateCode(),
            'email' => 'avand.loghman@gmail.com',
            'mobile' => '09129619077',
            'password' => Hash::make('password'),
            'meta' => '{"otp": 168295,"otp_expires_at": "2023-03-16 10:41:17","mobile_verified": true}'
        ]);

        User::firstOrCreate(['mobile' => '09392126508', 'email' => 'isamirsalehi@gmai.com',], [
            'real_name' => 'امیر صالحی',
            'display_name' => 'امیر صالحی',
            'code' => User::generateCode(),
            'email' => 'isamirsalehi@gmail.com',
            'mobile' => '09392126508',
            'password' => Hash::make('password'),
            'meta' => '{"otp": 168295,"otp_expires_at": "2023-03-16 10:41:17","mobile_verified": true}'
        ]);

        User::firstOrCreate(['mobile' => '09125029564', 'email' => 'mgazori@gmai.com',], [
            'real_name' => 'محمد گازری',
            'display_name' => 'محمد گازری',
            'code' => User::generateCode(),
            'email' => 'mgazori@gmai.com',
            'mobile' => '09125029564',
            'password' => Hash::make('password'),
            'meta' => '{"otp": 168295,"otp_expires_at": "2023-03-16 10:41:17","mobile_verified": true}'
        ]);

        User::firstOrCreate(['mobile' => '09168167426', 'email' => 'milad.boshagh@gmai.com',], [
            'real_name' => 'میلاد بسحاق',
            'display_name' => 'میلاد مسحاق',
            'code' => User::generateCode(),
            'email' => 'milad.boshagh@gmai.com',
            'mobile' => '09168167426',
            'password' => Hash::make('password'),
            'meta' => '{"otp": 168295,"otp_expires_at": "2023-03-16 10:41:17","mobile_verified": true}'
        ]);

        User::firstOrCreate(['mobile' => '09391216509', 'email' => 'reza.ghz@gmai.com',], [
            'real_name' => 'رضا',
            'display_name' => 'رضا',
            'code' => User::generateCode(),
            'email' => 'reza.ghz@gmail.com',
            'mobile' => '09391216509',
            'password' => Hash::make('password'),
            'meta' => '{"otp": 168295,"otp_expires_at": "2023-03-16 10:41:17","mobile_verified": true}'
        ]);

        User::firstOrCreate(['mobile' => '09398561672', 'email' => 'ali.khosravi@gmai.com',], [
            'real_name' => 'علی خصروی',
            'display_name' => 'علی خصروی',
            'code' => User::generateCode(),
            'email' => 'ali.khosravi@gmail.com',
            'mobile' => '09398561672',
            'password' => Hash::make('password'),
            'meta' => '{"otp": 168295,"otp_expires_at": "2023-03-16 10:41:17","mobile_verified": true}'
        ]);
    }
}
