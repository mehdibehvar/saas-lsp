<?php

namespace App\Core\Notification\Channels;

use App\Core\Notification\Exceptions\SmsChannelExceptions;
use Exception;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Kavenegar\KavenegarApi;

class KavenegarChannel
{
    /**
     * @throws SmsChannelExceptions
     */
    public function send(object $notifiable, Notification $notification): void
    {
        $data = $notification->toSms($notifiable);

        try {
            $kavenegar = new KavenegarApi(config('services.sms.api_key'));

            foreach ($data['to'] as $to) {
                if ('pattern' === $data['type']) {
                    $token = $data['data']['token'] ?? '';
                    $token2 = $data['data']['token2'] ?? '';
                    $token3 = $data['data']['token3'] ?? '';
                    $templateSlug = $data['template-slug'];
                    $kavenegar->VerifyLookup($to, $token, $token2, $token3, $templateSlug);
                    continue;
                }

                if ('message' === $data['type']) {
                    $kavenegar->Send(config('services.sms.sender'), $to, $data['message']);
                    continue;
                }
            }
        } catch (Exception $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 15));

            SmsChannelExceptions::serviceNotWork();
        }
    }
}
