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

namespace App\Modules\SalesFlow\Cart\Mappers;

use App\Core\General\Utilities\OrNull;
use App\Models\Contracts\BaseModelContract;
use App\Modules\SalesFlow\Cart\DTOs\CouponData;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Entities\ValueObjects\CouponEntities;
use App\Modules\SalesFlow\Cart\Entities\ValueObjects\MustHaveEntities;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CouponMapper
{
    public static function mapRequestToDTO(
        Request $request,
        ?BaseModelContract $ownerEntity = null,
    ): CouponData {
        $data = new CouponData(
            creatorId: $request->user()->id,
            label: $request->get('label'),
            type: CouponType::from($request->get('type')),
            value: (int) $request->get('value'),
            capacity: (int) $request->get('capacity'),
        );

        $expiresAt              = $request->get('expires_at');
        $data->expiresAt        = $expiresAt ? Carbon::parse($expiresAt) : null;
        $data->mustHaveEntities = MustHaveEntities::fromArray(
            $request->get('must_have_entities')
        );
        $data->minCartPrice         = OrNull::intOrNull($request->get('min_cart_price')) ?? 0;
        $data->limitPerUser         = OrNull::intOrNull($request->get('limit_per_user')) ?? 1;
        $data->applySeparatelyToAll = (bool) $request->get('apply_separately_to_all');
        $data->ownerType            = $ownerEntity?->getMorphClass();
        $data->ownerId              = $ownerEntity?->getKey();
        $entities                   = $request->get('applicable_entities', []);
        $data->applicableEntities   = CouponEntities::fromArray($entities)->entities();
        $data->applicableUsers      = $request->get('applicable_users', []);

        return $data;
    }

    public static function mapDTOToCoupon(Coupon $coupon, CouponData $data): Coupon
    {
        $usageCount                      = $coupon->paidCarts()->count() + $coupon->paidItems()->count();
        $coupon->creator_id              = $data->creatorId;
        $coupon->label                   = $data->label;
        $coupon->type                    = $data->type;
        $coupon->value                   = $data->value;
        $coupon->capacity                = $data->capacity;
        $coupon->available_count         = max($data->capacity - $usageCount, 0);
        $coupon->expires_at              = $data->expiresAt;
        $coupon->min_cart_price          = $data->minCartPrice;
        $coupon->limit_per_user          = $data->limitPerUser;
        $coupon->must_have_entities      = $data->mustHaveEntities;
        $coupon->apply_separately_to_all = $data->applySeparatelyToAll;
        $coupon->owner_type              = $data->ownerType;
        $coupon->owner_id                = $data->ownerId;
        $coupon->is_grouped              = $data->isGrouped;

        return $coupon;
    }
}
