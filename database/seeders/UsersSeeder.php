<?php

declare(strict_types=1);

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

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\DTOs\EmployeeDTO;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use App\Modules\HR\Shared\Services\EmployeeService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    private array $usersData = [
        [
            'real_name' => 'خدای پلتفرم',
            'display_name' => 'خدای پلتفرم',
            'email'        => 'god@loghman.solutions',
            'mobile'       => '09129619077',
            'password'     => 'U7qkmbDKKD6jFIRTrymzh6XduebqKjuB',
            'meta'         => [
                'mobile_verified' => true,
                'email_verified'  => true,
            ],
        ],
        [
            'real_name' => 'محمد گازری',
            'display_name' => 'محمد گازری',
            'email'        => 'mgazorii@gmail.com',
            'mobile'       => '09125029564',
            'password'     => '11mgCX3ihhVV4flxVvRVhyeakq6TNItn',
            'meta'         => [
                'mobile_verified' => true,
                'email_verified'  => true,
            ],
        ],
        [
            'real_name' => 'حسین دادخواه',
            'display_name' => 'حسین دادخواه',
            'email'        => 'dadkhah.ir+planet@gmail.com',
            'mobile'       => '09338505002',
            'password'     => '11mgCcsa3ihhVV4flxVvRVhyeakq6TNItn',
            'meta'         => [
                'mobile_verified' => true,
                'email_verified'  => true,
            ],
        ],
        [
            'real_name' => 'tester',
            'display_name' => 'tester',
            'email'        => 'planettesterr@gmail.com',
            'mobile'       => '09005029564',
            'password'     => 'planet66967524',
            'meta'         => [
                'mobile_verified' => true,
                'email_verified'  => true,
            ],
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cache::clear();

        $platformOwner = Position::query()
            ->where('name_en', 'platform_owner')
            ->first();
        foreach ($this->usersData as $userInfo) {
            /** @var User $user */
            $user = User::query()
                ->where(function ($q) use ($userInfo) {
                    return $q->orWhere('email', $userInfo['email'])
                        ->orWhere('mobile', $userInfo['mobile']);
                })
                ->first();

            $user = $this->updatePasswordOrCreate($userInfo, $user);

            Employee::query()
                ->firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'full_name' => $user->real_name ?? $this->getUserInfoDefaultValue('real_name', $user->email, $user->mobile),
                        'user_id' => $user->id,
                        'salary' => 1000000,
                        'contract_type' => EmployeeContractType::FullTime->value,
                        'status' => EmployeeStatus::Hired->value,
                        'position_id' => $platformOwner->id,
                    ]
                );

            (new EmployeeService($user))->assignPermissions($platformOwner->id);
        }
    }

    private function getUserInfoDefaultValue(string $field, ?string $email = null, ?string $mobile = null)
    {
        $usersData = collect($this->usersData);
        $user = $usersData->first(function ($user) use ($email, $mobile) {
            return $user['email'] === $email || $user['mobile'] === $mobile;
        });

        return $user[$field] ?? null;
    }

    private function updatePasswordOrCreate(array $userInfo, ?User $user = null): User
    {
        if (null === $user) {
            return User::query()
                ->create($userInfo);
        }

        $user->password = $userInfo['password'];
        $user->save();

        return $user;
    }
}
