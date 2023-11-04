<?php

namespace App\Modules\SalesFlow\Cart\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use Exception;
use Illuminate\Support\Facades\DB;

class CouponValidator extends EntityValidator
{
    public function rules(): array
    {
        $coupon = request()->route('coupon');
        $ownerType = $this->get('owner_type');

        return [
            'applicable_users' => 'nullable|array',
            'applicable_users.*' => 'numeric|exists:users,id',
            'applicable_entities' => 'nullable|array',
            'must_have_entities' => 'nullable|array',
            'label' => 'required|max:50|unique:salesflow_coupons,label,' . ($coupon->id ?? null),
            'type' => 'required|in:' . implode(',', array_column(CouponType::cases(), 'value')),
            'value' => 'required|numeric',
            'capacity' => 'required|numeric',
            'limit_per_user' => 'required|numeric',
            'min_cart_price' => 'nullable|numeric',
            'expires_at' => 'nullable',
            'is_grouped' => 'nullable|in:on',
            'apply_separately_to_all' => 'nullable|in:on',
            'source' => 'nullable|string',
            'owner_type' => 'nullable|string|in:' . implode(',', EntitiesMap::allTableName()),
            'owner_id' => "nullable|numeric|exists:$ownerType,id",
        ];
    }

    public function hasCustomError(): bool
    {
        $validTables = ['lms_products', 'hlms_courses', 'shop_products', 'survey_answersheets'];
        $applicableEntities = $this->get('applicable_entities') ?? [];
        $mustHaveEntities = $this->get('must_have_entities') ?? [];

        foreach (array_merge($applicableEntities, $mustHaveEntities) as $entity) {
            try {
                [$entityType, $entityId] = explode(',', $entity);
                if (!in_array($entityType, $validTables)) {
                    $this->setError('موجودیت انتخاب شده معتبر نیست!');

                    return true;
                }
                if (!DB::table($entityType)->where('id', '=', $entityId)->exists()) {
                    $this->setError('موجودیت انتخاب شده معتبر نیست!');

                    return true;
                }
            }catch (Exception $e) {
                $this->setError('موجودیت انتخاب شده معتبر نیست!');

                return true;
            }
        }

        return false;
    }
}
