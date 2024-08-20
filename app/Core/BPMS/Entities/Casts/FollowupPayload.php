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

namespace App\Core\BPMS\Entities\Casts;

use App\Core\BPMS\Entities\ValueObjects\FollowupPayloadObject;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class FollowupPayload implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes): FollowupPayloadObject
    {
        return $this->deserializePayload($value);
    }

    public function set($model, string $key, $value, array $attributes): ?string
    {
        if (!$value instanceof FollowupPayloadObject) {
            throw new \InvalidArgumentException('The value passed is invalid');
        }

        return $this->serializePayload($value);
    }

    private function deserializePayload(?string $value): FollowupPayloadObject
    {
        $payloadObject = new FollowupPayloadObject();
        if (empty($value)) {
            return $payloadObject;
        }

        $payload = json_decode($value, true);
        if (JSON_ERROR_NONE !== json_last_error()) {
            throw new \InvalidArgumentException('Invalid JSON data provided');
        }

        $payloadObject->duplicatedRequestData = $payload['duplicatedRequestData']
                                                          ?? ($payload['duplicated_request_data'] ?? []);
        unset($payloadObject->duplicatedRequestData['payload']);
        $payloadObject->changes   = $payload['changes']   ?? [];
        $payloadObject->variables = $payload['variables'] ?? [];

        return $payloadObject->setOtherData($payload);
    }

    private function serializePayload(FollowupPayloadObject $value): ?string
    {
        $arrayVal = array_filter($value->toArray());

        if (empty($arrayVal)) {
            return null;
        }

        return json_encode($arrayVal, JSON_UNESCAPED_UNICODE);
    }
}
