<?php

namespace App\Modules\Organization\Database\Seeders;

use Illuminate\Database\Seeder;
use App\Core\User\Entities\User;
use App\Modules\Organization\Entities\Organization;
use App\Modules\Organization\Enums\OrganizationSize;

class OrganizationSeeder extends Seeder
{
    public function run()
    {
        $owner_id = User::findByMobile('09129619077')->id;
        Organization::query()->firstOrCreate(['slug' => '7learn'], [
            'parent_id' => null,
            'owner_id' => $owner_id,
            'size' => OrganizationSize::MEDIUM,
            'name_en' => '7lean',
            'name_fa' => 'سون لرن',
            'logo_url' => '',
            'description' => 'آموزش برنامه نویسی و طراحی وب سایت',
            'supervisors_id' => null,
        ]);

        Organization::query()->firstOrCreate(['slug' => '7learn_developers'], [
            'parent_id' => 1,
            'owner_id' => $owner_id,
            'size' => OrganizationSize::SMALL,
            'name_en' => '7learn_developers',
            'name_fa' => 'توسعه دهندگان سون لرن',
            'logo_url' => '',
            'description' => 'آموزش برنامه نویسی و طراحی وب سایت',
            'supervisors_id' => null,
        ]);

        Organization::query()->firstOrCreate(['slug' => '7learn_mentors'], [
            'parent_id' => 1,
            'owner_id' => $owner_id,
            'size' => OrganizationSize::SMALL,
            'name_en' => '7learn_mentors',
            'name_fa' => 'منتورهای سون لرن',
            'logo_url' => '',
            'description' => 'آموزش برنامه نویسی و طراحی وب سایت',
            'supervisors_id' => null,
        ]);
    }
}
