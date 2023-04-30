<?php

namespace App\Modules\Gamification\Gift\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Gamification\Gift\Enums\GiftType;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Modules\Gamification\Gift\Entities\Gift;
use App\Modules\Gamification\Gift\Http\Filters\GiftFilter;
use App\Modules\Gamification\Gift\Validators\GiftValidator;
use App\Modules\Organization\Entities\Organization;

class GiftController extends Controller
{
    public function list(Request $request)
    {
        $paginatePerPage = $request->get('p') ?? config('pagination.default_per_page');
        $gifts = (new GiftFilter)
            ->search($request->get('s'))
            ->type($request->get('type'))
            ->accessMode($request->get('access_mode'))
            ->orderBy('created_at', 'desc')
            ->paginate($paginatePerPage);

        return WebResponse::appView(
            'modules.gamification.gift.list',
            compact('gifts')
        );
    }

    public function add()
    {
        $organizations = $this->getOrganizations();

        return WebResponse::appView(
            'modules.gamification.gift.form',
            compact('organizations')
        );
    }

    public function updateForm(Request $request)
    {
        $organizations = $this->getOrganizations();
        $type = $request->get('gift_type');
        $giftId = $request->get('gift');
        $gift = Gift::query()->find($giftId);
        $inputs = $this->getInputs($type);
        $html = WebResponse::appViewRender(
            'modules.gamification.gift.partials._basic-form',
            compact('gift', 'inputs', 'organizations', 'type')
        );

        return JsonResponse::success('', ['html' => $html]);
    }

    public function edit(Gift $gift)
    {
        $organizations = $this->getOrganizations();
        $inputs = $this->getInputs($gift->gift_type->value);

        return WebResponse::appView('modules.gamification.gift.form',
                                    compact('gift', 'organizations', 'inputs'));
    }

    public function createOrUpdate(Request $request, Gift $gift)
    {
        $validator = GiftValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'organization_id', 'creator_id', 'title',
                                     'description', 'gift_type', 'access_mode',
                                     'price_value', 'is_active', 'gift_meta',
                                 ]);

        $gift->organization_id = $data['organization_id'];
        $gift->creator_id = UserService::userId();
        $gift->title = $data['title'];
        $gift->description = $data['description'];
        $gift->gift_type = $data['gift_type'];
        $gift->access_mode = $data['access_mode'];
        $gift->price_value = $data['price_value'];
        $gift->is_active = isset($data['is_active']);
        $gift->gift_meta = $data['gift_meta'] ?? null;
        $gift->save();

        return JsonResponse::success('هدیه با موفقیت ذخیره شد', ['backUrl' => route('gamification.gift.edit', $gift->id)]);
    }

    public function delete(Gift $gift)
    {
        $gift->delete();

        return JsonResponse::success('هدیه مورد نظر با موفقیت حذف شد.', ['backUrl' => route('gamification.gift.list')]);
    }

    private function getOrganizations(): array
    {
        return Organization::query()->pluck('name_fa', 'id')->toArray();
    }

    private function getInputs(mixed $type): array
    {
        $inputs = [];
        switch ($type) {
            case GiftType::PRODUCT->value :
                $inputs[] = [
                    'input_type' => 'select',
                    'label' => 'انتخاب محصول',
                    'name' => 'product',
                    'choices' => Product::query()->pluck('title', 'id')->toArray(),
                ];
                break;
            case GiftType::PRODUCT_ITEM->value :
                $inputs[] = [
                    'input_type' => 'select',
                    'label' => 'انتخاب آیتم محصول',
                    'name' => 'product_item',
                    'choices' => ProductItem::query()
                        ->where('type', '!=', ProductItemType::Chapter->value)
                        ->pluck('title', 'id')->toArray(),
                ];
                break;
            case GiftType::PRODUCT_CHAPTER->value :
                $inputs[] = [
                    'input_type' => 'select',
                    'label' => 'انتخاب فصل محصول',
                    'name' => 'chapter',
                    'choices' => ProductItem::query()
                        ->where('type', '=', ProductItemType::Chapter->value)
                        ->pluck('title', 'id')->toArray(),
                ];
                break;
            case GiftType::COUPON->value :
                $inputs = [
                    [
                        'input_type' => 'number',
                        'label' => 'مبلغ کدتخفیف',
                        'name' => 'amount',
                    ],
                    [
                        'input_type' => 'number',
                        'label' => 'حداقل مبلغ خرید',
                        'name' => 'minimum_spent',
                    ],
                    [
                        'input_type' => 'number',
                        'label' => 'مدت اعتبار (ساعت)',
                        'name' => 'expires_hours',
                    ]
                ];
                break;
        }

        return $inputs;
    }
}
