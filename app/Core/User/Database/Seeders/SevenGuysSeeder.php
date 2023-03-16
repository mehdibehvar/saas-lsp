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
            'mobile' => '09171490166',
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
    }
}
