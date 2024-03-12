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

namespace App\Modules\SalesFlow\Cart\Entities\Casts;

use App\Exceptions\LSPInvalidData;
use App\Modules\SalesFlow\Cart\Entities\ValueObjects\MustHaveEntities as CouponEntitiesObject;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class CouponEntities implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes)
    {
        if (null === $value) {
            return CouponEntitiesObject::empty();
        }
        $entities = json_decode($value, true);

        return new CouponEntitiesObject($entities);
    }

    public function set($model, string $key, $value, array $attributes)
    {
        if (!$value instanceof CouponEntitiesObject) {
            throw new LSPInvalidData('پارامتر ارسال شده معتبر نمی باشد.');
        }

        return json_encode($value->entities(), JSON_UNESCAPED_UNICODE);
    }
}
