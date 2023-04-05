<?php

namespace App\Modules\Support\Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Seeder;
use App\Modules\Support\Entities\Community;

class CommunityTableSeeder extends Seeder
{
    public function run()
    {
        $fakerFa = Factory::create('fa_IR');

        $php = Community::query()->firstOrCreate(['slug' => 'PHP'], [
            'name_en' => 'php',
            'name_fa' => 'پی اچ پی',
            'description' => $fakerFa->realText,
            'is_active' => 1,
        ]);
        Community::query()->firstOrCreate(['slug' => 'Laravel'], [
            'name_en' => 'Laravel',
            'name_fa' => 'لاراول',
            'description' => $fakerFa->realText,
            'is_active' => 1,
            'parent_id' => $php->id,
        ]);
        Community::query()->firstOrCreate(['slug' => 'Python'], [
            'name_en' => 'Python',
            'name_fa' => 'پایتون',
            'description' => $fakerFa->realText,
            'is_active' => 1,
        ]);
        Community::query()->firstOrCreate(['slug' => 'Java'], [
            'name_en' => 'Java',
            'name_fa' => 'جاوا',
            'description' => $fakerFa->realText,
            'is_active' => 1,
        ]);
    }
}
