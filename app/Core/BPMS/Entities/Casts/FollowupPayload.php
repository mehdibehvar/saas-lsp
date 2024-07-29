<?php

namespace App\Core\BPMS\Entities\Casts;

use App\Core\BPMS\Entities\ValueObjects\FollowupPayloadObject;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use InvalidArgumentException;

class FollowupPayload implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes): FollowupPayloadObject
    {
        return $this->deserializePayload($value);
    }

    public function set($model, string $key, $value, array $attributes): ?string
    {
        if (! $value instanceof FollowupPayloadObject) {
            throw new InvalidArgumentException('The value passed is invalid');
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
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new InvalidArgumentException('Invalid JSON data provided');
        }

        $payloadObject->duplicatedRequestData = $payload['duplicatedRequestData']
            ?? ($payload['duplicated_request_data'] ?? []);
        $payloadObject->changes = $payload['changes'] ?? [];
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
