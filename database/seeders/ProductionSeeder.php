<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace Database\Seeders;

use App\Core\Access\Entities\Role;
use App\Core\Access\Enums\RoleLevel;
use App\Core\BI\Database\Seeders\BiDatabaseSeeder;
use App\Core\BPMS\Database\Seeders\BPMSSettingsSeeder;
use App\Core\CustomStatus\Database\Seeders\CustomStatusTableSeeder;
use App\Core\Platform\Database\Seeders\MonitoringSettingsSeeder;
use App\Core\Platform\Database\Seeders\ProjectSettingsSeeder;
use App\Core\Platform\Database\Seeders\ServicesSettingsSeeder;
use App\Core\Platform\Database\Seeders\SettingsTableSeeder;
use App\Core\Platform\Database\Seeders\ThemesTableSeeder;
use App\Core\Platform\EntitiesMap\Database\Seeders\EntitiesMapTableSeeder;
use App\Core\Platform\Event\Database\Seeders\EventsTableSeeder;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\DTOs\EmployeeDTO;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use App\Modules\HR\Shared\Services\EmployeeService;
use App\Modules\Marketing\Seo\Database\Seeders\SeoSettingsSeeder;
use App\Modules\SalesFlow\Payment\Database\Seeders\GatewaySeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request;

class ProductionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cache::clear();
        // *****
        // EVERYTHING SHOULD BE firstOrCreate
        // *****
        Artisan::call('module:persist-to-table');
        Artisan::call('module:persist-to-table');
        Artisan::call('module:init-roles');

        $this->call([
            PositionSeeder::class,
        ]);

        $god = User::firstOrCreate([
            'mobile' => '09129619077',
        ], [
            'real_name'    => 'خدای پلتفرم',
            'display_name' => 'خدای پلتفرم',
            'email'        => 'god@loghman.solutions',
            'mobile'       => '09129619077',
            'password'     => Hash::make('U7qkmbDKKD6jFIRTrymzh6XduebqKjuB'),
            'meta'         => [
                'mobile_verified' => true,
                'email_verified'  => true,
            ],
        ]);

        $position = Position::query()->updateOrCreate([
            'id' => 42,
        ], [
            'name_fa'   => 'مالک پلتفرم',
            'name_en'   => 'platform_owner',
            'is_hiring' => 0,
            'hidden'    => true,
            'meta'      => '{"min_salary": 10000, "max_salary": 10000}',
            'roles'     => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Employee::firstOrCreate([
            'user_id' => $god->id,
        ], [
            'full_name'     => $god->real_name,
            'user_id'       => $god->id,
            'salary'        => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status'        => EmployeeStatus::Hired->value,
            'position_id'   => $position->id,
        ]);

        $employeeService = new EmployeeService($god, EmployeeDTO::fromRequest(Request::capture()));
        $employeeService->assignPermissions(Position::find($position->id)->roles);

        $mgazori = User::firstOrCreate([
            'mobile' => '09125029564',
        ], [
            'real_name'    => 'محمد گازری',
            'display_name' => 'محمد گازری',
            'email'        => 'mgazorii@gmail.com',
            'mobile'       => '09125029564',
            'password'     => Hash::make('11mgCX3ihhVV4flxVvRVhyeakq6TNItn'),
            'meta'         => [
                'mobile_verified' => true,
                'email_verified'  => true,
            ],
        ]);

        Employee::firstOrCreate([
            'user_id' => $mgazori->id,
        ], [
            'full_name'     => $mgazori->real_name,
            'user_id'       => $mgazori->id,
            'salary'        => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status'        => EmployeeStatus::Hired->value,
            'position_id'   => $position->id,
        ]);

        $employeeService = new EmployeeService($mgazori, EmployeeDTO::fromRequest(Request::capture()));
        $employeeService->assignPermissions(Position::find($position->id)->roles);

        $this->call([
            SettingSeeder::class,
            SettingsTableSeeder::class,
            ProjectSettingsSeeder::class,
            EventsTableSeeder::class,
            EntitiesMapTableSeeder::class,
            BiDatabaseSeeder::class,
            ServicesSettingsSeeder::class,
            GatewaySeeder::class,
            SeoSettingsSeeder::class,
            MonitoringSettingsSeeder::class,
            BPMSSettingsSeeder::class,
            CustomStatusTableSeeder::class,
            ThemesTableSeeder::class,
        ]);
    }
}
