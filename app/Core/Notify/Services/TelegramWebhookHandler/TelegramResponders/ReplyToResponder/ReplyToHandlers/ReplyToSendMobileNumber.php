<?php

namespace App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\ReplyToResponder\ReplyToHandlers;

use Illuminate\Http\Request;
use App\Core\Notify\Exceptions\TelegramSenderException;
use App\Core\Notify\Repositories\UserTelegramRepository;
use App\Core\Notify\Services\TelegramService\Telegram;
use App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\Contracts\TelegramResponderAbstract;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;
use Prettus\Validator\Exceptions\ValidatorException;

class ReplyToSendMobileNumber extends TelegramResponderAbstract
{

    public function __construct(
        protected Request $webhookRequest,
        protected Telegram $telegramResponder,
        private readonly UserRepository $repository,
        private readonly UserTelegramRepository $userTelegram
    )
    {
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

        if ($mobile !== null) {
            /** @var User $user */
            $user = $this->repository->findByMobile($mobile);

            if ($user === null) {
                $this->createAnonymousUserTelegram();
                return $this->telegramResponder->sendRemoveKeyBoardMessage(
                    $chatId,
                    __('Notification::telegram-webhook-handler.connect_telegram_failed_to_user', [
                        'firstName' => $this->getUserFirstName() ?? '',
                        'lastName'  => $this->getUserLastName() ?? ''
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
        if ($user->telegram === null) {
            $this->userTelegram->create([
                'user_id'    => $user->id,
                'mobile'     => $this->getStandardPhoneNumber(),
                'chat_id'    => $this->getChatId(),
                'first_name' => $this->getUserFirstName(),
                'last_name'  => $this->getUserLastName(),
                'username'   => $this->getUsername()
            ]);

            return $this->sendSuccessMessage();
        }

        $this->userTelegram->update([
            'chat_id'    => $this->getChatId(),
            'mobile'     => $this->getStandardPhoneNumber(),
            'first_name' => $this->getUserFirstName(),
            'last_name'  => $this->getUserLastName(),
            'username'   => $this->getUsername()
        ], $user->telegram->id);

        return $this->sendSuccessMessage();
    }

    private function createAnonymousUserTelegram(): void
    {
        $this->userTelegram->createIfNotExist([
            'user_id' => null,
            'mobile'  => $this->getStandardPhoneNumber()
        ], [
            'user_id'    => null,
            'chat_id'    => $this->getChatId(),
            'mobile'     => $this->getStandardPhoneNumber(),
            'first_name' => $this->getUserFirstName(),
            'last_name'  => $this->getUserLastName(),
            'username'   => $this->getUsername()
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
