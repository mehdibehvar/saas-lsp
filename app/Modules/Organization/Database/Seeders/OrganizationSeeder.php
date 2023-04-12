<?php

namespace App\Modules\Organization\Database\Seeders;

use App\Modules\Organization\Enums\OrganizationType;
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
            'logo_url' => '2023/04/logo-icon-AIuo.svg',
            'description' => 'آموزش برنامه نویسی و طراحی وب سایت',
            'supervisors_id' => null,
        ]);

        Organization::query()->firstOrCreate(['slug' => '7learn_developers'], [
            'parent_id' => 1,
            'owner_id' => $owner_id,
            'type' => OrganizationType::Department,
            'size' => OrganizationSize::SMALL,
            'name_en' => '7learn_developers',
            'name_fa' => 'تیم توسعه',
            'logo_url' => '2023/04/images-R1qj.png',
            'description' => 'توسعه بزرگترین پلتفرم مدیریت تجارت',
            'supervisors_id' => null,
        ]);

        Organization::query()->firstOrCreate(['slug' => '7learn_mentors'], [
            'parent_id' => 1,
            'owner_id' => $owner_id,
            'type' => OrganizationType::Department,
            'size' => OrganizationSize::SMALL,
            'name_en' => '7learn_mentors',
            'name_fa' => 'تیم پشتیبانی',
            'logo_url' => '2023/04/asdasd-AXGo.png',
            'description' => 'مشاوره با بیش از یک قرن تجربه',
            'supervisors_id' => null,
        ]);

        Organization::query()->firstOrCreate(['slug' => '7learn_sales_team'], [
            'parent_id' => 1,
            'owner_id' => $owner_id,
            'type' => OrganizationType::Department,
            'size' => OrganizationSize::SMALL,
            'name_en' => '7learn_sales_team',
            'name_fa' => 'تیم فروش',
            'logo_url' => '2023/04/asdasdasd-kAnp.png',
            'description' => 'توانایی فروش هرچیزی که فکرش رو بکنی با ما ۱۰۰ صد در صد فروش خود را افزایش دهید.',
            'supervisors_id' => null,
        ]);
    }
}
