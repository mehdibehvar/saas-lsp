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

namespace App\Core\User\Services\Onboarding;

use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\User;
use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;
use App\Core\User\Services\Auth\AuthSetting;
use App\Core\User\Services\Auth\Types\AuthSettingDTO;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use App\Modules\HR\Shared\Services\EmployeeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class OnboardingService
{
    public function __construct()
    {
    }

    public function handleOnboarding(Request $request, User $user): OnboardingServiceResponse
    {
        $this->updateUser($request, $user);

        if ($user->employee()->exists()) {
            return $this->successfulResponse($request, $user);
        }

        $defaultPosition = $this->findDefaultPosition();
        if (!$defaultPosition) {
            return OnboardingServiceResponse::failure(
                'پوزیشن پیش فرض وجود ندارد',
                Response::HTTP_NOT_FOUND
            );
        }
        $this->setUserEmployee($user, $defaultPosition);

        return $this->successfulResponse($request, $user);
    }

    private function getSettings(): AuthSettingDTO
    {
        return AuthSetting::getInstance()->settings;
    }

    private function updateUser(
        Request $request,
        User $user,
    ): void {
        $authSetting = $this->getSettings();

        foreach ($authSetting->registrationFields as $field) {
            $fieldName = $field->name;
            $data      = $request->get($fieldName) ?? $user->{$fieldName};

            if ($this->userFieldIsPassword($fieldName, $data)) {
                $user->password = Hash::make($data);

                continue;
            }

            if ($this->userFieldIsMobile($fieldName, $data)) {
                $user->mobile = StringUtility::transformMobile($data);

                continue;
            }

            $this->updateUserField($user, $fieldName, $data);
        }

        $user->save();
    }

    private function userFieldIsPassword(string $fieldName, mixed $data): bool
    {
        return 'password' === $fieldName && null !== $data;
    }

    private function userFieldIsMobile(string $fieldName, mixed $data): bool
    {
        return 'mobile' === $fieldName && null !== $data;
    }

    private function updateUserField(
        User $user,
        string $fieldName,
        mixed $data,
    ): void {
        $needEnConversion   = ['national_code', 'birth_date'];
        $user->{$fieldName} = \in_array($fieldName, $needEnConversion, true) && null !== $data
            ? number_to_en($data)
            : $data;
    }

    private function findDefaultPosition(): ?Position
    {
        return Position::query()
            ->where('name_en', 'user')
            ->first()
        ;
    }

    private function setUserEmployee(User $user, Position $defaultPosition): void
    {
        Employee::query()
            ->firstOrCreate(
                [
                    'user_id' => $user->id,
                ],
                [
                    'full_name'     => ($user->real_name ?? $user->display_name) ?? 'نامشخص',
                    'user_id'       => $user->id,
                    'salary'        => 0,
                    'contract_type' => EmployeeContractType::FullTime->value,
                    'status'        => EmployeeStatus::Hired->value,
                    'position_id'   => $defaultPosition->id,
                ]
            )
        ;

        (new EmployeeService($user))->assignPermissions($defaultPosition->id);
    }

    private function successfulResponse(Request $request, User $user): OnboardingServiceResponse
    {
        return OnboardingServiceResponse::success(
            (new UserTransformer($request))->transformOne($user)->toArray(),
            'اطلاعات شما با موفقیت ثبت شد.'
        );
    }
}
