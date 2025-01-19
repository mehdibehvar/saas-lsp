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

namespace App\Modules\SalesFlow\Cart\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use Illuminate\Support\Facades\DB;

class CouponValidator extends EntityValidator
{
    public function rules(): array
    {
        $coupon    = request()->route('coupon');
        $ownerType = $this->get('owner_type');

        return [
            'applicable_users'        => 'nullable|array',
            'applicable_users.*'      => 'numeric|exists:users,id',
            'applicable_entities'     => 'nullable|array',
            'must_have_entities'      => 'nullable|array',
            'label'                   => 'required|max:50|unique:salesflow_coupons,label,' . ($coupon->id ?? null),
            'type'                    => 'required|in:' . implode(',', array_column(CouponType::cases(), 'value')),
            'value'                   => 'required|numeric|min:0',
            'capacity'                => 'required|numeric',
            'limit_per_user'          => 'required|numeric',
            'min_cart_price'          => 'nullable|numeric',
            'expires_at'              => 'nullable',
            'is_grouped'              => 'nullable|in:on',
            'apply_separately_to_all' => 'nullable|in:on',
            'source'                  => 'nullable|string',
            'owner_type'              => 'nullable|string|tableName',
            'owner_id'                => "nullable|numeric|exists:{$ownerType},id",
        ];
    }

    public function attributes(): array
    {
        return [
            'value' => 'مبلغ یا درصد کدتخفیف',
        ];
    }

    public function hasCustomError(): bool
    {
        $validTables        = ['lms_products', 'hlms_courses', 'shop_products', 'survey_answersheets'];
        $applicableEntities = $this->get('applicable_entities') ?? [];
        $mustHaveEntities   = $this->get('must_have_entities')  ?? [];

        foreach (array_merge($applicableEntities, $mustHaveEntities) as $entity) {
            try {
                list($entityType, $entityId) = explode(',', $entity);
                if (!\in_array($entityType, $validTables, true)) {
                    $this->setError('موجودیت انتخاب شده معتبر نیست!');

                    return true;
                }
                if (!DB::table($entityType)->where('id', '=', $entityId)->exists()) {
                    $this->setError('موجودیت انتخاب شده معتبر نیست!');

                    return true;
                }
            } catch (\Exception $e) {
                $this->setError('موجودیت انتخاب شده معتبر نیست!');

                return true;
            }
        }

        return false;
    }
}
