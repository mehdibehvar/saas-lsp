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

use App\Core\General\Contracts\EntityValidator;
use App\Core\General\Utilities\StringUtility;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\DTOs\NotifyContent;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Services\Notification\NotificationCreator;
use App\Core\Notify\Utilities\Recipient;
use App\Core\User\Entities\User;
use App\Core\User\Events\UserRegistered;
use App\Core\User\Validators\CreateUserValidator;

class UserService
{
    private const NOTIFY_TITLE_FOR_MANUAL_REGISTERATION = 'اطلاعیه ارسال نام کاربری و رمز عبور بعد از ثبت نام دستی';

    public function __construct(
        private readonly MediaService $mediaService,
        private readonly NotificationCreator $notificationCreator,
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

    public function createUser(array $data, EntityValidator $validator): User
    {
        $user = User::new($data);
        if ($validator->get('mobile_verified')) {
            $user->verifyMobile();
        }
        if ($validator->get('email_verified')) {
            $user->verifyEmail();
        }
        if ($validator->get('password')) {
            $user->password = $validator->get('password');
        }
        $user->save();
        event(new UserRegistered($user));

        return $user;
    }

    public function assignMediaToUser(EntityValidator $validator, User $user): void
    {
        if ($validator->get('unique_id')) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $validator->get('unique_id'),
                entityId: $user->id,
                entityType: 'users'
            ));
        }
    }

    public function notifyUser(
        EntityValidator $validator,
        User            $user,
        string          $password
    ): ?Notification {
        if (! $validator->get('send_login_info')) {
            return null;
        }

        $content = $this->getNotifyContent($user, $password);
        $recipient = new NotificationRecipientDto(
            $content,
            Recipient::getRecipientDataFromUser($user),
        );

        return $this->notificationCreator
            ->handle(
                new NotificationData(
                    $content,
                    [$recipient],
                    NotificationType::Followup
                )
            );
    }

    private function getNotifyContent(User $user, string $password): NotifyContent
    {
        $notifyContent = new NotifyContent(
            [NotificationChannel::SMS->value],
            self::NOTIFY_TITLE_FOR_MANUAL_REGISTERATION,
        );
        $notifyContent->setSmsContent(
            $this->getContent($user, $password)
        );

        return $notifyContent;
    }

    private function getContent(User $user, string $password): string
    {
        $field = match(true) {
            null !== $user->mobile => 'mobile',
            null !== $user->email => 'email',
            null !== $user->national_code => 'national_code',
            default => 'username',
        };

        return trans('user::success-messages.notify_message_manual_register', [
            'name' => $user->full_name,
            'brand_name' => setting('brand_name_fa'),
            'field' => $field,
            'mobile' => $user->mobile,
            'password' => $password,
        ]);
    }
}
