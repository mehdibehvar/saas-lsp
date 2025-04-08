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

use App\Core\Media\Enums\MediaDefaultsEnum;
use App\Core\Media\Utilities\MediaDefaultReplacement;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use App\Modules\HR\Shared\Services\EmployeeService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class UsersSeeder extends Seeder
{
    private array $usersData = [
        [
            'real_name' => 'خدای پلتفرم',
            'display_name' => 'خدای پلتفرم',
            'email'        => 'god@loghman.solutions',
            'mobile'       => '09129619077',
            'national_code'=> '5847076045',
            'gender'       => 'm',
            'birth_date'   => '1985-07-12',
            'city'         => '87',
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
            'national_code'=> '7414140210',
            'gender'       => 'm',
            'birth_date'   => '1992-03-28',
            'city'         => '87',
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
            'national_code'=> '9301110016',
            'gender'       => 'm',
            'birth_date'   => '1978-11-05',
            'city'         => '45',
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
            'national_code'=> '4306691454',
            'gender'       => 'm',
            'birth_date'   => '1989-04-17',
            'city'         => '87',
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
            ->first()
        ;
        foreach ($this->usersData as $userInfo) {
            /** @var User $user */
            $user = User::query()
                ->where(function ($q) use ($userInfo) {
                    return $q->orWhere('email', $userInfo['email'])
                        ->orWhere('mobile', $userInfo['mobile']);
                })
                ->first();

            $userInfo['avatar_url'] = MediaDefaultReplacement::handleDefaultMedia(
                defaultFilePath: MediaDefaultsEnum::USER->value
            )->getUrl();

            if (null === $user) {
                $user = User::query()
                    ->create($userInfo)
                ;
            }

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
}
