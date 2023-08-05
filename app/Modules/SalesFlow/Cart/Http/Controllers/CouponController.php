<?php

namespace App\Modules\SalesFlow\Cart\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Http\Filters\CouponFilter;
use App\Modules\SalesFlow\Cart\Validators\CouponValidator;
use Illuminate\Http\Request;

class CouponController
{
    public function list(Request $request)
    {
        $users = User::getForSelect();
        $paginatePerPage = $request->get('p') ?? config('pagination.default_per_page');
        $coupons = (new CouponFilter)
            ->search($request->get('s'))
            ->type($request->get('type'))
            ->orderBy('created_at', 'DESC')
            ->paginate($paginatePerPage);

        return WebResponse::view('modules.salesflow.coupon.list', compact('coupons', 'users'));
    }

    public function createOrUpdate(Request $request, Coupon $coupon)
    {
        $validator = CouponValidator::validateOrFail($request->all());
        $user = UserService::user();
        $data = $validator->only([
            'label', 'type', 'value', 'capacity',
            'is_grouped', 'expires_at', 'user_id',
            'applicable_entities', 'must_have_entities',
            'applicable_users', 'apply_separately_to_all',
            'available_count', 'min_cart_price', 'source',
        ]);

        $coupon->creator_id = $user->id;
        $coupon->label = strtolower($data['label']);
        $coupon->type = $data['type'];
        $coupon->value = $data['value'];
        $coupon->capacity = $data['capacity'];
        $coupon->available_count = $data['capacity'];
        $coupon->min_cart_price = $data['min_cart_price'];
        $coupon->expires_at = $data['expires_at'];
        $coupon->applicable_users = $data['applicable_users'] ?? null;
        $coupon->applicable_entities = $this->separateEntities($data['applicable_entities'] ?? null);
        $coupon->must_have_entities = $this->separateEntities($data['must_have_entities'] ?? null);
        $coupon->apply_separately_to_all = isset($data['apply_separately_to_all']);
        $coupon->source = $data['source'] ?? null;
        $coupon->save();

        return JsonResponse::success('کوپن با موفقیت ذخیره شد.');
    }

    private function separateEntities(?array $data)
    {
        if (!$data) {
            return;
        }

        $result = [];
        foreach ($data as $entity) {
            [$entityType, $entityId] = explode(',', $entity);
            $result[$entityType][] = $entityId;
        }

        return $result;
    }

    public function edit(Coupon $coupon)
    {
        return WebResponse::view('modules.salesflow.coupon.form', compact('coupon'));
    }

    public function delete(Coupon $coupon)
    {
        if ($coupon->items()->exists() || $coupon->carts()->exists()) {
            return JsonResponse::error('این کدتخفیف را نمی توانید حذف کنید.');
        }

        $coupon->delete();

        return JsonResponse::success('کوپن با موفقیت حذف شد.');
    }
}
