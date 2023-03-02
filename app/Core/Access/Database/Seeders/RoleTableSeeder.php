<?php

namespace App\Core\Access\Database\Seeders;

use App\Core\Access\Entities\Role;
use Illuminate\Database\Seeder;

class RoleTableSeeder extends Seeder
{
    public function run()
    {
        Role::query()->firstOrCreate([
            'name_en' => 'student',
            'name_fa' => 'دانشجو',
        ]);

        Role::query()->firstOrCreate([
            'name_en' => 'teacher',
            'name_fa' => 'مدرس',
        ]);

        Role::query()->firstOrCreate([
            'name_en' => 'consult',
            'name_fa' => 'مشاور',
        ]);
    }
}
