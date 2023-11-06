<?php

namespace App\Modules\SalesFlow\Cart\Entities\Casts;

use App\Modules\SalesFlow\Cart\Entities\ValueObjects\CouponEntities as CouponEntitiesObject;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use InvalidArgumentException;

class CouponEntities implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes)
    {
        if (is_null($value)) {
            return CouponEntitiesObject::empty();
        }
        $entities = json_decode($value, true);

        return new CouponEntitiesObject($entities);
    }

    public function set($model, string $key, $value, array $attributes)
    {
        if (!$value instanceof CouponEntitiesObject) {
            throw new InvalidArgumentException('پارامتر ارسال شده معتبر نمی باشد.');
        }

        return json_encode($value->entities(), JSON_UNESCAPED_UNICODE);
    }
}
