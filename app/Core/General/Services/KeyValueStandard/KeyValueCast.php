<?php

namespace App\Core\General\Services\KeyValueStandard;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class KeyValueCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes): KeyValueObject
    {
        $value = json_decode($value, true);

        return new KeyValueObject($value ?? []);
    }

    public function set($model, string $key, $value, array $attributes)
    {
        if (! $value instanceof KeyValueObject) {
            $value = new KeyValueObject($value ?? []);
        }

        return json_encode($value->data, JSON_UNESCAPED_UNICODE);
    }
}
