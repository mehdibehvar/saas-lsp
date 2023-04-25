<?php

namespace App\Core\Notification\Channels;

use App\Core\Notification\Exceptions\SmsChannelExceptions;
use Exception;
use Illuminate\Notifications\Notification;
use Kavenegar\KavenegarApi;

class KavenegarChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        $data = $notification->toSms($notifiable);
        $to = $data['to'];
        $message = $data['message'];
        $token = $data['data']['%token'] ?? '';
        $token2 = $data['data']['%token2'] ?? '';
        $token3 = $data['data']['%token3'] ?? '';
        $templateSlug = $data['template-slug'] ?? '';

        try {
            $kavenegar = new KavenegarApi(env('KAVENEGAR_API_KEY'));
//            $kavenegar->Send(env('KAVENEGAR_SENDER'), $to, $message);
            $kavenegar->VerifyLookup($to[0], $token, $token2, $token3, $templateSlug);

        } catch (Exception $e) {
            SmsChannelExceptions::serviceNotWork();
        }
    }
}
