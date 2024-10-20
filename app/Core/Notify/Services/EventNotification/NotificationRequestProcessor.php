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

namespace App\Core\Notify\Services\EventNotification;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Validators\NotificationMessageValidator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;

class NotificationRequestProcessor
{
    private array $data;

    private array $existingData;

    private NotificationMessageValidator $validator;

    private MessageBag $errors;

    public function __construct(array $data, array $existingData = [])
    {
        $this->data         = $data;
        $this->existingData = $existingData;
        $this->validator    = resolve(NotificationMessageValidator::class);
        $this->errors       = new MessageBag();
        $this->configureNotificationChannels();
    }

    public function validate()
    {
        collect($this->validator->rules())->each(function ($rule, $field): void {
            $value = data_get($this->data, $field, null);

            $validation = Validator::make([
                $field => $value,
            ], [
                $field => $rule,
            ]);

            if ($validation->fails()) {
                $this->handleValidationError($field, $value);
            }
        });

        if ($this->errors->isNotEmpty()) {
            $firstErrorMessage = $this->errors->first();

            return JsonResponse::error($firstErrorMessage);
        }
    }

    public function getValidatedData(): Collection
    {
        return collect($this->data);
    }

    private function handleValidationError(string $field, $value): void
    {
        $existingValue = data_get($this->existingData, $field, null);

        if (null === $existingValue) {
            $this->errors->add($field, "The field {$field} is required and no default value is available.");

            return;
        }

        $this->data[$field] = $existingValue;
    }

    private function configureNotificationChannels(): void
    {
        $channels = [];

        foreach (NotificationChannel::cases() as $channel) {
            $fieldKey = 'is_send_' . $channel->value;
            $this->data[$fieldKey] ??= 0;

            if (!empty($this->data[$fieldKey]) && 1 === $this->data[$fieldKey]) {
                $channels[] = $channel->value;
            }
        }

        $this->data['channels'] = $channels;
    }
}
