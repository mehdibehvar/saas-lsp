<?php

namespace App\Core\Access\Database\Seeders;

use App\Core\Access\Entities\Role;
use Illuminate\Database\Seeder;

class RoleTableSeeder extends Seeder
{
    public function run()
    {
        Role::factory()
            ->create([
                         'name_en' => 'student',
                         'name_fa' => 'دانشجو',
                     ]);

        Role::factory()
            ->create([
                         'name_en' => 'teacher',
                         'name_fa' => 'مدرس',
                     ]);

        Role::factory()
            ->create([
                         'name_en' => 'consult',
                         'name_fa' => 'مشاور',
                     ]);
    }
}
