<?php

namespace App\Core\Notify\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Notify\Enums\Channel;
use App\Core\Notify\Enums\NotificationChannel;
use Illuminate\Validation\Rule;

class NotificationContentValidator extends EntityValidator
{
    public function rules(): array
    {
        $channels = $this->get('channels', []);

        return [
            'title' => 'required|string|max:255',
            'channels' => 'required|array',
            'channels.*' => [
                'string',
                'in:' . implode(',', array_column(Channel::cases(), 'value')),
            ],
            'content_sms' => [
                Rule::requiredIf(fn () => in_array(NotificationChannel::SMS->value, $channels)),
                'nullable',
                'string'
            ],
            'payload.mail_title' => [
                Rule::requiredIf(fn () => in_array(NotificationChannel::MAIL->value, $channels)),
                'nullable',
                'string'
            ],
            'payload.mail_theme' => [
                Rule::requiredIf(fn () => in_array(NotificationChannel::MAIL->value, $channels)),
                'nullable',
                'string'
            ],
            'content_mail' => [
                Rule::requiredIf(fn () => in_array(NotificationChannel::MAIL->value, $channels)),
                'nullable',
                'string'
            ],
            'content_app' => [
                Rule::requiredIf(fn () => in_array(NotificationChannel::APP->value, $channels)),
                'nullable',
                'string'
            ],
            'content_telegram' => [
                Rule::requiredIf(fn () => in_array(NotificationChannel::TELEGRAM->value, $channels)),
                'nullable',
                'string'
            ],
        ];
    }
}
