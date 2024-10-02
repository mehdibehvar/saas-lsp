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

namespace App\Core\User\Services;

use App\Core\General\Utilities\StringUtility;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\User\Entities\User;
use App\Core\User\Events\UserRegistered;
use App\Core\User\Notifications\UserRegistrationSMSNotification;
use App\Core\User\Validators\CreateUserValidator;

class UserService
{
    public function __construct(
        private MediaService $mediaService
    ) {
    }

    public function validateCreateRequest(array $requestData): array
    {
        if (isset($requestData['mobile'])) {
            $requestData['mobile'] = StringUtility::transformMobile($requestData['mobile']);
        }

        $validator = CreateUserValidator::validateOrFail($requestData);

        return [
            'data' => $validator->only([
                'real_name', 'mobile', 'email',
                'position_id', 'other_positions',
            ]),
            'password'  => $validator->get('password', User::generateRandomPassword()),
            'validator' => $validator,
        ];
    }

    public function createUser(array $data, $validator): User
    {
        $user = User::new($data);
        if ($validator->get('mobile_verified')) {
            $user->verifyMobile();
        }
        if ($validator->get('email_verified')) {
            $user->verifyEmail();
        }
        $user->save();
        event(new UserRegistered($user));

        return $user;
    }

    public function assignMediaToUser($validator, User $user): void
    {
        if ($validator->get('unique_id')) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $validator->get('unique_id'),
                entityId: $user->id,
                entityType: 'users'
            ));
        }
    }

    public function notifyUser($validator, User $user, $password): void
    {
        if ($validator->get('send_login_info')) {
            $user->notify(new UserRegistrationSMSNotification($validator->get('mobile'), $password));
        }
    }
}
