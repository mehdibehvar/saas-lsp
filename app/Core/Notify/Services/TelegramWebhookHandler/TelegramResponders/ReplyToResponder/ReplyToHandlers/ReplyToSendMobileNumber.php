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

namespace App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\ReplyToResponder\ReplyToHandlers;

use App\Core\Notify\Exceptions\TelegramSenderException;
use App\Core\Notify\Repositories\UserTelegramRepository;
use App\Core\Notify\Services\TelegramService\Telegram;
use App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\Contracts\TelegramResponderAbstract;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;
use Illuminate\Http\Request;
use Prettus\Validator\Exceptions\ValidatorException;

class ReplyToSendMobileNumber extends TelegramResponderAbstract
{
    public function __construct(
        protected Request $webhookRequest,
        protected Telegram $telegramResponder,
        private readonly UserRepository $repository,
        private readonly UserTelegramRepository $userTelegram
    ) {
        parent::__construct($this->webhookRequest, $this->telegramResponder);
    }

    /**
     * @throws TelegramSenderException
     * @throws ValidatorException
     */
    public function handle()
    {
        $chatId = $this->getChatId();
        $mobile = $this->getStandardPhoneNumber();

        if (null !== $mobile) {
            /** @var User $user */
            $user = $this->repository->findByMobile($mobile);

            if (null === $user) {
                $this->createAnonymousUserTelegram();

                return $this->telegramResponder->sendRemoveKeyBoardMessage(
                    $chatId,
                    __('Notification::telegram-webhook-handler.connect_telegram_failed_to_user', [
                        'firstName' => $this->getUserFirstName() ?? '',
                        'lastName'  => $this->getUserLastName()  ?? '',
                    ]),
                );
            }

            return $this->assignAccountToUser($user);
        }

        return $this->telegramResponder->sendRemoveKeyBoardMessage($chatId, __('Notification::telegram-webhook-handler.mobile_is_incorrect'));
    }

    /**
     * @throws ValidatorException
     * @throws TelegramSenderException
     */
    private function assignAccountToUser(User $user)
    {
        if (null === $user->telegram) {
            $this->userTelegram->create([
                'user_id'    => $user->id,
                'mobile'     => $this->getStandardPhoneNumber(),
                'chat_id'    => $this->getChatId(),
                'first_name' => $this->getUserFirstName(),
                'last_name'  => $this->getUserLastName(),
                'username'   => $this->getUsername(),
            ]);

            return $this->sendSuccessMessage();
        }

        $this->userTelegram->update([
            'chat_id'    => $this->getChatId(),
            'mobile'     => $this->getStandardPhoneNumber(),
            'first_name' => $this->getUserFirstName(),
            'last_name'  => $this->getUserLastName(),
            'username'   => $this->getUsername(),
        ], $user->telegram->id);

        return $this->sendSuccessMessage();
    }

    private function createAnonymousUserTelegram(): void
    {
        $this->userTelegram->createIfNotExist([
            'user_id' => null,
            'mobile'  => $this->getStandardPhoneNumber(),
        ], [
            'user_id'    => null,
            'chat_id'    => $this->getChatId(),
            'mobile'     => $this->getStandardPhoneNumber(),
            'first_name' => $this->getUserFirstName(),
            'last_name'  => $this->getUserLastName(),
            'username'   => $this->getUsername(),
        ]);
    }

    /**
     * @throws TelegramSenderException
     */
    private function sendSuccessMessage()
    {
        return $this->telegramResponder->sendRemoveKeyBoardMessage(
            $this->getChatId(),
            __('Notification::telegram-webhook-handler.connect_telegram_successfully_to_user'),
        );
    }
}
