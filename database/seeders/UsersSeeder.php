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
        $usersInfo = config('default_users');

        foreach ($usersInfo as $userInfo) {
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
        $usersData = collect(config('default_users'));
        $user = $usersData->first(function ($user) use ($email, $mobile) {
            return $user['email'] === $email || $user['mobile'] === $mobile;
        });

        return $user[$field] ?? null;
    }
}
