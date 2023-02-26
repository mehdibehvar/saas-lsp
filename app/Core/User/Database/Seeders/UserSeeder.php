<?php

namespace App\Core\User\Database\Seeders;

use App\Core\User\Entities\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       User::factory()->count(3)->create();
    }
}
