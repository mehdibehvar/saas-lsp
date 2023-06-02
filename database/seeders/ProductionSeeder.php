<?php

namespace Database\Seeders;

use App\Core\Access\Enums\RoleLevel;
use App\Core\Access\Events\UserPositionUpdated;
use App\Core\Platform\Database\Seeders\PlatformDatabaseSeeder;
use App\Core\Platform\Database\Seeders\ProjectSettingsSeeder;
use App\Core\Platform\Database\Seeders\SettingsTableSeeder;
use App\Core\Platform\Event\Database\Seeders\EventsTableSeeder;
use App\Core\User\Entities\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Core\Access\Entities\Role;
use App\Modules\HR\Shared\DTOs\EmployeeContractType;
use App\Modules\HR\Shared\DTOs\EmployeeStatus;

class ProductionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // *****
        // EVERYTHING SHOULD BE firstOrCreate
        // *****
        Artisan::call('module:persist-to-table');
        Artisan::call('module:persist-to-table');
        Artisan::call('module:init-roles');

        $this->call([
            PositionSeeder::class,
        ]);

        $god = User::firstOrCreate(['mobile' => '09129619077', 'email' => 'god@loghman.solutions',], [
            'real_name' => 'خدای پلتفرم',
            'display_name' => 'خدای پلتفرم',
            'code' => User::generateCode(),
            'email' => 'god@loghman.solutions',
            'mobile' => '09129619077',
            'password' => Hash::make('password'),
            'meta' => '{"otp": 168295,"otp_expires_at": "2023-03-16 10:41:17","mobile_verified": true}'
        ]);

        $position = Position::firstOrCreate(['name_en' => 'platform_owner'], [
            'name_fa' => 'مالک پلتفرم',
            'name_en' => 'platform_owner',
            'is_hiring' => 0,
            'hidden' => true,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Employee::firstOrCreate(['user_id' => $god->id], [
            'full_name' => $god->real_name,
            'user_id' => $god->id,
            'salary' => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status' => EmployeeStatus::Hired->value,
            'position_id' => $position->id,
        ]);

        UserPositionUpdated::dispatch($god->id, Position::find($position->id)->roles);

        $this->call([
            SettingSeeder::class,
            SettingsTableSeeder::class,
            ProjectSettingsSeeder::class,
            EventsTableSeeder::class,
        ]);

        $this->checkIfGodOfPlatformHasPermissions($god, Position::find($position->id)->roles);
    }

    private function checkIfGodOfPlatformHasPermissions($god, $roles): void
    {
        if (is_null($god->permissions) or empty($god->permissions)) {
            UserPositionUpdated::dispatch($god->id, $roles);
        }
    }
}
