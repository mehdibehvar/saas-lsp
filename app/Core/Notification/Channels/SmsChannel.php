<?php

namespace App\Core\Notification\Channels;

use App\Core\Notification\Exceptions\SmsChannelExceptions;
use Exception;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;

/* TODO: Implement sms service to be able to use different providers
 * Use strategy design pattern
 * And choice provider from configs.
 */

class SmsChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        $url = config('notification.sms.url');
        $username = config('notification.sms.username');
        $password = urlencode(config('notification.sms.password'));
        $from = config('notification.sms.from');

        $data = $notification->toSms($notifiable);
        $to = json_encode($data['to']);
        $inputData = urlencode(json_encode($data['input_data'] ?? []));
        $pattern = $data['pattern'];

//        try {
//            $service = $url."?username=$username&password=$password&from=$from&to=$to&input_data=$inputData&pattern_code=$pattern";
//            $response = Http::post($service)->json();
//
//            if (is_array($response)) {
//                SmsChannelExceptions::serviceNotWork();
//            }
//        } catch (Exception $e) {
//            SmsChannelExceptions::serviceNotWork();
//        }
    }
}
