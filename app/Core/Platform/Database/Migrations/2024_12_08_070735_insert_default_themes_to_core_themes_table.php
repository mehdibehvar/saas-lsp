<?php


use App\Core\Access\Entities\Role;
use App\Core\Access\Enums\RoleLevel;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use App\Modules\HR\Shared\Services\EmployeeService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('core_themes', function (Blueprint $table) {
            $themes = $this->getThemes();
            foreach ($themes as $theme) {
                $exists = DB::table('core_themes')->where('name_en', $theme['name_en'])->exists();

                if (!$exists) {
                    DB::table('core_themes')->insert($theme);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('core_themes', function (Blueprint $table) {
            $themes = $this->getThemes();

            foreach ($themes as $theme) {
                DB::table('core_themes')->where('name_en', $theme['name_en'])->delete();
            }
        });
    }

    private function getThemes(): array
    {
        $user_id = DB::table("users")->where("email", "god@loghman.solutions")->first()->id ?? $this->createOwnerUser();
        return [
            [
                'name_en' => 'It\'s your red',
                'created_by' => $user_id,
                'name_fa' => 'تمپلیت قرمز',
                'is_active' => false,
                'variables' => json_encode([
                    'danger' => '#bc7979',
                    'auth_bg' => '--secondary',
                    'base_bg' => '--primary-7',
                    'primary' => '#2978a0',
                    'success' => '#315659',
                    'warning' => '#bcab79',
                    'danger_1' => '#fefdfd',
                    'danger_2' => '#fdfcfc',
                    'danger_3' => '#fcfafa',
                    'danger_5' => '#fbf8f8',
                    'danger_7' => '#faf5f5',
                    'danger_10' => '#f8f1f1',
                    'danger_13' => '#f6eeee',
                    'danger_15' => '#f4eaea',
                    'danger_20' => '#f1e4e4',
                    'danger_30' => '#ead6d6',
                    'danger_40' => '#e4c9c9',
                    'danger_50' => '#ddbcbc',
                    'danger_60' => '#d6aeae',
                    'danger_70' => '#d0a1a1',
                    'danger_85' => '#c68d8d',
                    'danger_90' => '#c38686',
                    'primary_1' => '#fcfdfe',
                    'primary_2' => '#fafcfd',
                    'primary_3' => '#f8fafc',
                    'primary_5' => '#f4f8fa',
                    'primary_7' => '#f0f5f8',
                    'secondary' => '#253031',
                    'success_1' => '#fcfdfd',
                    'success_2' => '#fafbfb',
                    'success_3' => '#f8f9fa',
                    'success_5' => '#f4f6f6',
                    'success_7' => '#f0f3f3',
                    'warning_1' => '#fefefd',
                    'warning_2' => '#fdfdfc',
                    'warning_3' => '#fcfcfa',
                    'warning_5' => '#fbfaf8',
                    'warning_7' => '#faf9f5',
                    'base_color' => '--secondary',
                    'btn_radius' => '4px',
                    'primary_10' => '#e9f1f5',
                    'primary_13' => '#e3eef3',
                    'primary_15' => '#deeaf0',
                    'primary_20' => '#d4e4ec',
                    'primary_30' => '#bed6e2',
                    'primary_40' => '#a9c9d9',
                    'primary_50' => '#94bbcf',
                    'primary_60' => '#7eaec6',
                    'primary_70' => '#69a0bc',
                    'primary_85' => '#498cae',
                    'primary_90' => '#3e85a9',
                    'section_bg' => 'white',
                    'sidebar_bg' => '--primary-7',
                    'success_10' => '#eaeeee',
                    'success_13' => '#e4e9ea',
                    'success_15' => '#e0e5e6',
                    'success_20' => '#d5dddd',
                    'success_30' => '#c1cccd',
                    'success_40' => '#acbbbc',
                    'success_50' => '#98aaac',
                    'success_60' => '#83999b',
                    'success_70' => '#6e888a',
                    'success_85' => '#4f6f71',
                    'success_90' => '#456769',
                    'warning_10' => '#f8f6f1',
                    'warning_13' => '#f6f4ee',
                    'warning_15' => '#f4f2ea',
                    'warning_20' => '#f1eee4',
                    'warning_30' => '#eae5d6',
                    'warning_40' => '#e4ddc9',
                    'warning_50' => '#ddd5bc',
                    'warning_60' => '#d6ccae',
                    'warning_70' => '#d0c4a1',
                    'warning_85' => '#c6b78d',
                    'warning_90' => '#c3b386',
                    'base_gutter' => '1rem',
                    'secondary_1' => '#fcfcfc',
                    'secondary_2' => '#fafafa',
                    'secondary_3' => '#f8f8f8',
                    'secondary_5' => '#f4f4f4',
                    'secondary_7' => '#eff0f0',
                    'auth_bg_over' => '--primary',
                    'input_radius' => '4px',
                    'secondary_10' => '#e9eaea',
                    'secondary_13' => '#e3e4e4',
                    'secondary_15' => '#dedfe0',
                    'secondary_20' => '#d3d5d5',
                    'secondary_30' => '#bdc0c1',
                    'secondary_40' => '#a7acac',
                    'secondary_50' => '#929798',
                    'secondary_60' => '#7c8283',
                    'secondary_70' => '#666e6e',
                    'secondary_85' => '#454f4f',
                    'secondary_90' => '#3a4445',
                    'stickybar_bg' => '--primary-15',
                    'stickybar_item_color' => '--secondary',
                    'stickybar_item_bg_hover' => '--primary-30',
                    'stickybar_item_color_hover' => '--secondary',
                    'sidebar_accordion_label_color' => '--secondary-50',
                    'sidebar_accordion_links_radius' => '20px',
                    'sidebar_accordion_links_bg_hover' => 'white',
                    'sidebar_accordion_label_color_hover' => '--secondary',
                ]),
                'rendered_css' => '<style>:root {--primary:#2978a0;--primary-85:#498cae;--primary-70:#69a0bc;--primary-60:#7eaec6;--primary-50:#94bbcf;--primary-40:#a9c9d9;--primary-30:#bed6e2;--primary-20:#d4e4ec;--primary-15:#deeaf0;--primary-10:#e9f1f5;--primary-7:#f0f5f8;--primary-5:#f4f8fa;--primary-3:#f8fafc;--primary-2:#fafcfd;--primary-1:#fcfdfe;--secondary:#253031;--secondary-85:#454f4f;--secondary-70:#666e6e;--secondary-60:#7c8283;--secondary-50:#929798;--secondary-40:#a7acac;--secondary-30:#bdc0c1;--secondary-20:#d3d5d5;--secondary-15:#dedfe0;--secondary-10:#e9eaea;--secondary-7:#eff0f0;--secondary-5:#f4f4f4;--secondary-3:#f8f8f8;--secondary-2:#fafafa;--secondary-1:#fcfcfc;--success:#315659;--success-85:#4f6f71;--success-70:#6e888a;--success-60:#83999b;--success-50:#98aaac;--success-40:#acbbbc;--success-30:#c1cccd;--success-20:#d5dddd;--success-15:#e0e5e6;--success-10:#eaeeee;--success-7:#f0f3f3;--success-5:#f4f6f6;--success-3:#f8f9fa;--success-2:#fafbfb;--success-1:#fcfdfd;--warning:#bcab79;--warning-85:#c6b78d;--warning-70:#d0c4a1;--warning-60:#d6ccae;--warning-50:#ddd5bc;--warning-40:#e4ddc9;--warning-30:#eae5d6;--warning-20:#f1eee4;--warning-15:#f4f2ea;--warning-10:#f8f6f1;--warning-7:#faf9f5;--warning-5:#fbfaf8;--warning-3:#fcfcfa;--warning-2:#fdfdfc;--warning-1:#fefefd;--danger:#bc7979;--danger-85:#c68d8d;--danger-70:#d0a1a1;--danger-60:#d6aeae;--danger-50:#ddbcbc;--danger-40:#e4c9c9;--danger-30:#ead6d6;--danger-20:#f1e4e4;--danger-15:#f4eaea;--danger-10:#f8f1f1;--danger-7:#faf5f5;--danger-5:#fbf8f8;--danger-3:#fcfafa;--danger-2:#fdfcfc;--danger-1:#fefdfd;--base-bg:var(--primary-7);--base-color:var(--secondary);--stickybar-bg:var(--primary-15);--stickybar-item-color:var(--secondary);--stickybar-item-color-hover:var(--secondary);--stickybar-item-bg-hover:var(--primary-30);--sidebar-accordion-label-color:var(--secondary-50);--sidebar-accordion-label-color-hover:var(--secondary);--sidebar-accordion-links-bg-hover:white;--section-bg:white;--auth-bg:var(--secondary);--auth-bg-over:var(--primary);--base-gutter:1rem;--btn-radius:4px;--input-radius:4px;--sidebar-accordion-links-radius:20px;}</style>',
            ],
            [
                'name_en' => 'It\'s your Dark red',
                'created_by' => $user_id,
                'name_fa' => 'قرمز دارک',
                'is_active' => false,
                'variables' => json_encode([
                    'danger' => '#bc7979',
                    'auth_bg' => '--secondary',
                    'base_bg' => '--primary-20',
                    'primary' => '#3e0101',
                    'success' => '#315659',
                    'warning' => '#bcab79',
                    'danger_1' => '#fefdfd',
                    'danger_2' => '#fdfcfc',
                    'danger_3' => '#fcfafa',
                    'danger_5' => '#fbf8f8',
                    'danger_7' => '#faf5f5',
                    'danger_10' => '#f8f1f1',
                    'danger_13' => '#f6eeee',
                    'danger_15' => '#f4eaea',
                    'danger_20' => '#f1e4e4',
                    'danger_30' => '#ead6d6',
                    'danger_40' => '#e4c9c9',
                    'danger_50' => '#ddbcbc',
                    'danger_60' => '#d6aeae',
                    'danger_70' => '#d0a1a1',
                    'danger_85' => '#c68d8d',
                    'danger_90' => '#c38686',
                    'primary_1' => '#fdfcfc',
                    'primary_2' => '#fbf9f9',
                    'primary_3' => '#f9f7f7',
                    'primary_5' => '#f5f2f2',
                    'primary_7' => '#f1eded',
                    'secondary' => '#253032',
                    'success_1' => '#fcfdfd',
                    'success_2' => '#fafbfb',
                    'success_3' => '#f8f9fa',
                    'success_5' => '#f4f6f6',
                    'success_7' => '#f0f3f3',
                    'warning_1' => '#fefefd',
                    'warning_2' => '#fdfdfc',
                    'warning_3' => '#fcfcfa',
                    'warning_5' => '#fbfaf8',
                    'warning_7' => '#faf9f5',
                    'base_color' => '--secondary',
                    'btn_radius' => '4px',
                    'primary_10' => '#ebe5e5',
                    'primary_13' => '#e6dede',
                    'primary_15' => '#e2d8d8',
                    'primary_20' => '#d8cccc',
                    'primary_30' => '#c5b2b2',
                    'primary_40' => '#b19999',
                    'primary_50' => '#9e8080',
                    'primary_60' => '#8b6666',
                    'primary_70' => '#774d4d',
                    'primary_85' => '#5a2727',
                    'primary_90' => '#511a1a',
                    'section_bg' => 'white',
                    'sidebar_bg' => '--primary-7',
                    'success_10' => '#eaeeee',
                    'success_13' => '#e4e9ea',
                    'success_15' => '#e0e5e6',
                    'success_20' => '#d5dddd',
                    'success_30' => '#c1cccd',
                    'success_40' => '#acbbbc',
                    'success_50' => '#98aaac',
                    'success_60' => '#83999b',
                    'success_70' => '#6e888a',
                    'success_85' => '#4f6f71',
                    'success_90' => '#456769',
                    'warning_10' => '#f8f6f1',
                    'warning_13' => '#f6f4ee',
                    'warning_15' => '#f4f2ea',
                    'warning_20' => '#f1eee4',
                    'warning_30' => '#eae5d6',
                    'warning_40' => '#e4ddc9',
                    'warning_50' => '#ddd5bc',
                    'warning_60' => '#d6ccae',
                    'warning_70' => '#d0c4a1',
                    'warning_85' => '#c6b78d',
                    'warning_90' => '#c3b386',
                    'base_gutter' => '1rem',
                    'secondary_1' => '#fcfcfc',
                    'secondary_2' => '#fafafa',
                    'secondary_3' => '#f8f8f8',
                    'secondary_5' => '#f4f4f4',
                    'secondary_7' => '#eff0f0',
                    'auth_bg_over' => '--primary',
                    'input_radius' => '4px',
                    'secondary_10' => '#e9eaea',
                    'secondary_13' => '#e3e4e4',
                    'secondary_15' => '#dedfe0',
                    'secondary_20' => '#d3d5d6',
                    'secondary_30' => '#bdc0c1',
                    'secondary_40' => '#a7acad',
                    'secondary_50' => '#929798',
                    'secondary_60' => '#7c8284',
                    'secondary_70' => '#666e6f',
                    'secondary_85' => '#454f50',
                    'secondary_90' => '#3a4446',
                    'stickybar_bg' => '--primary-15',
                    'stickybar_item_color' => '--secondary',
                    'stickybar_item_bg_hover' => '--primary-30',
                    'stickybar_item_color_hover' => '--secondary',
                    'sidebar_accordion_label_color' => '--secondary-50',
                    'sidebar_accordion_links_radius' => '20px',
                    'sidebar_accordion_links_bg_hover' => 'white',
                    'sidebar_accordion_label_color_hover' => '--secondary',
                ]),
                'rendered_css' => '<style>:root {--primary:#3e0101;--primary-85:#5a2727;--primary-70:#774d4d;--primary-60:#8b6666;--primary-50:#9e8080;--primary-40:#b19999;--primary-30:#c5b2b2;--primary-20:#d8cccc;--primary-15:#e2d8d8;--primary-10:#ebe5e5;--primary-7:#f1eded;--primary-5:#f5f2f2;--primary-3:#f9f7f7;--primary-2:#fbf9f9;--primary-1:#fdfcfc;--secondary:#253032;--secondary-85:#454f50;--secondary-70:#666e6f;--secondary-60:#7c8284;--secondary-50:#929798;--secondary-40:#a7acad;--secondary-30:#bdc0c1;--secondary-20:#d3d5d6;--secondary-15:#dedfe0;--secondary-10:#e9eaea;--secondary-7:#eff0f0;--secondary-5:#f4f4f4;--secondary-3:#f8f8f8;--secondary-2:#fafafa;--secondary-1:#fcfcfc;--success:#315659;--success-85:#4f6f71;--success-70:#6e888a;--success-60:#83999b;--success-50:#98aaac;--success-40:#acbbbc;--success-30:#c1cccd;--success-20:#d5dddd;--success-15:#e0e5e6;--success-10:#eaeeee;--success-7:#f0f3f3;--success-5:#f4f6f6;--success-3:#f8f9fa;--success-2:#fafbfb;--success-1:#fcfdfd;--warning:#bcab79;--warning-85:#c6b78d;--warning-70:#d0c4a1;--warning-60:#d6ccae;--warning-50:#ddd5bc;--warning-40:#e4ddc9;--warning-30:#eae5d6;--warning-20:#f1eee4;--warning-15:#f4f2ea;--warning-10:#f8f6f1;--warning-7:#faf9f5;--warning-5:#fbfaf8;--warning-3:#fcfcfa;--warning-2:#fdfdfc;--warning-1:#fefefd;--danger:#bc7979;--danger-85:#c68d8d;--danger-70:#d0a1a1;--danger-60:#d6aeae;--danger-50:#ddbcbc;--danger-40:#e4c9c9;--danger-30:#ead6d6;--danger-20:#f1e4e4;--danger-15:#f4eaea;--danger-10:#f8f1f1;--danger-7:#faf5f5;--danger-5:#fbf8f8;--danger-3:#fcfafa;--danger-2:#fdfcfc;--danger-1:#fefdfd;--base-bg:var(--primary-20);--base-color:var(--secondary);--stickybar-bg:var(--primary-15);--stickybar-item-color:var(--secondary);--stickybar-item-color-hover:var(--secondary);--stickybar-item-bg-hover:var(--primary-30);--sidebar-accordion-label-color:var(--secondary-50);--sidebar-accordion-label-color-hover:var(--secondary);--sidebar-accordion-links-bg-hover:white;--section-bg:white;--auth-bg:var(--secondary);--auth-bg-over:var(--primary);--base-gutter:1rem;--btn-radius:4px;--input-radius:4px;--sidebar-accordion-links-radius:20px;}</style>',
            ]
        ];
    }

    private function createOwnerUser(): int
    {
        $userInfo = $this->getOwnerUserInfo();
        $platformOwner = $this->ensurePlatformOwnerPosition();

        $user = $this->findExistingUser($userInfo);

        if ($user === null) {
            $user = $this->createNewUser($userInfo);
            $this->createEmployeeRecord($user, $platformOwner->id);
            $this->assignEmployeePermissions($user, $platformOwner->id);
        }

        return $user->id;
    }

    private function getOwnerUserInfo(): array
    {
        return [
            'real_name' => 'خدای پلتفرم',
            'display_name' => 'خدای پلتفرم',
            'email' => 'god@loghman.solutions',
            'mobile' => '09129619077',
            'password' => 'U7qkmbDKKD6jFIRTrymzh6XduebqKjuB',
            'meta' => [
                'mobile_verified' => true,
                'email_verified' => true,
            ],
        ];
    }

    private function ensurePlatformOwnerPosition(): Position
    {
        return Position::query()->firstOrCreate(
            ['id' => 42],
            [
                'name_fa' => 'مالک پلتفرم',
                'name_en' => 'platform_owner',
                'is_hiring' => 0,
                'hidden' => true,
                'meta' => '{"min_salary": 10000, "max_salary": 10000}',
                'roles' => Role::query()
                    ->where('level', RoleLevel::Manager)
                    ->get()
                    ->pluck('id')
                    ->toArray(),
            ]
        );
    }

    private function findExistingUser(array $userInfo): ?User
    {
        return User::query()
            ->where(function ($q) use ($userInfo) {
                return $q->orWhere('email', $userInfo['email'])
                    ->orWhere('mobile', $userInfo['mobile']);
            })
            ->first();
    }

    private function createNewUser(array $userInfo): User
    {
        return User::query()->create($userInfo);
    }

    private function createEmployeeRecord(User $user, int $positionId): void
    {
        Employee::query()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'full_name' => $user->real_name,
                'user_id' => $user->id,
                'salary' => 1000000,
                'contract_type' => EmployeeContractType::FullTime->value,
                'status' => EmployeeStatus::Hired->value,
                'position_id' => $positionId,
            ]
        );
    }

    private function assignEmployeePermissions(User $user, int $positionId): void
    {
        (new EmployeeService($user))->assignPermissions($positionId);
    }
};
