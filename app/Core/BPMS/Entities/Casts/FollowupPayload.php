<?php

namespace App\Core\BPMS\Entities\Casts;

use App\Core\BPMS\Entities\ValueObjects\FollowupPayloadObject;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class FollowupPayload implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes): FollowupPayloadObject
    {
        $payloadObject = new FollowupPayloadObject();
        if (empty($value)) {
            return $payloadObject;
        }
        $payload = json_decode($value, true);
        $payloadObject->duplicatedRequestData = $payload['duplicatedRequestData']
            ?? ($payload['duplicated_request_data'] ?? []);
        $payloadObject->changes = $payload['changes'] ?? [];
        $payloadObject->variables = $payload['variables'] ?? [];

        return $payloadObject->setOtherData($payload);
    }

    public function set($model, string $key, $value, array $attributes)
    {
        if (! $value instanceof FollowupPayloadObject) {
            throw new \InvalidArgumentException('The value passed is invalid');
        }

        return json_encode($value->toArray(), JSON_UNESCAPED_UNICODE);
    }
}
