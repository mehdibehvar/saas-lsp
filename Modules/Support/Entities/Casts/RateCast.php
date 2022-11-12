<?php

namespace Modules\Support\Entities\Casts;

use App\Modules\Support\Models\Reply\Rate;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use InvalidArgumentException;

class RateCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes)
    {
        return is_null($value) ? null : new Rate($value);
    }

    public function set($model, string $key, $value, array $attributes)
    {
        if (!($value instanceof Rate)) {
            throw new InvalidArgumentException("The given value is not a " . class_basename(self::class));
        }
        return [
            $key => $value->__toString()
        ];
    }
}
