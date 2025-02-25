<?php

namespace App\Modules\SalesFlow\Cart\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\SalesFlow\Cart\Http\Requests\V3\Client\CouponCheckRequest;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CouponTransformer;
use App\Modules\SalesFlow\Cart\Repositories\CouponRepository;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\CheckApplyCoupon;
use App\Modules\SalesFlow\Cart\Utilities\CouponUtility;
use App\Services\EntitiesMapService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class CouponController extends BaseClientAPIController
{
    public function __construct(CouponRepository $repository, CouponTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function check(CouponCheckRequest $request): JsonResponse
    {
        $entity = EntitiesMapService::getEntity($request->entity_type, $request->entity_id);

        $user = Auth::user();
        if ($user) {
            $coupon = CheckApplyCoupon::checkWithUser(
                $request->coupon,
                $entity->price,
                [$entity],
                $user
            );
        } else {
            $coupon = CheckApplyCoupon::checkWithoutUser(
                $request->coupon,
                $entity->price,
                [$entity]
            );
        }

        $discountAmount = CouponUtility::discount($entity->price, $coupon->type, $coupon->value);
        $message = trans_choice('cart::coupon.valid_message', (bool) $coupon->expires_at, [
            'label' => $coupon->label,
            'date' => $coupon->expires_at ? verta($coupon->expires_at)->format('Y-m-d') : null,
            'amount' => number_format($discountAmount),
        ]);

        $this->transformer->pushKeyValue('discount_amount', $discountAmount);

        return $this->response->success($this->transformer->transformOne($coupon)->toArray(), $message);
    }
}
