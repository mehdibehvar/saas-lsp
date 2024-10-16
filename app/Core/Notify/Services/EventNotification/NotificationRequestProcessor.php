<?php

namespace App\Core\Notify\Services\EventNotification;

use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Validators\NotificationMessageValidator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;
use App\Core\General\Services\ResponseFactory\JsonResponse;

class NotificationRequestProcessor
{
    private array $data;
    private array $existingData;
    private NotificationMessageValidator $validator;
    private MessageBag $errors;

    public function __construct(array $data, array $existingData = [])
    {
        $this->data = $data;
        $this->existingData = $existingData;
        $this->validator = resolve(NotificationMessageValidator::class);
        $this->errors = new MessageBag();
        $this->configureNotificationChannels();
    }

    public function validate()
    {
        collect($this->validator->rules())->each(function ($rule, $field) {
            $value = data_get($this->data, $field, null);

            $validation = Validator::make([$field => $value], [$field => $rule]);

            if ($validation->fails()) {
                $this->handleValidationError($field, $value);
            }
        });

        if ($this->errors->isNotEmpty()) {
            $firstErrorMessage = $this->errors->first();
            return JsonResponse::error($firstErrorMessage);
        }
    }

    private function handleValidationError(string $field, $value): void
    {
        $existingValue = data_get($this->existingData, $field, null);

        if (is_null($existingValue)) {
            $this->errors->add($field, "The field {$field} is required and no default value is available.");
        } else {
            $this->data[$field] = $existingValue;
        }
    }

    public function getValidatedData(): Collection
    {
        return collect($this->data);
    }
    private function configureNotificationChannels(): void
    {
        $channels = [];

        foreach (NotificationChannel::cases() as $channel) {
            $fieldKey = 'is_send_' . $channel->value;
            $this->data[$fieldKey] = $this->data[$fieldKey] ?? 0;

            if (!empty($this->data[$fieldKey]) && $this->data[$fieldKey] == 1) {
                $channels[] = $channel->value;
            }
        }

        $this->data['channels'] = $channels;
    }

}
