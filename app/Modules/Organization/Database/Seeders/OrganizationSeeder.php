<?php

namespace App\Modules\Organization\Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\Organization\Entities\Organization;

class OrganizationSeeder extends Seeder
{
    public function run()
    {
        Organization::factory()->create([
                                            'parent_id' => null,
                                            'slug' => '7learn',
                                            'size' => 'medium',
                                            'name_en' => '7lean',
                                            'name_fa' => 'سون لرن',
                                            'logo_url' => '',
                                            'description' => 'آموزش برنامه نویسی و طراحی وب سایت',
                                            'supervisors_id' => null,
                                        ]);
    }
}
