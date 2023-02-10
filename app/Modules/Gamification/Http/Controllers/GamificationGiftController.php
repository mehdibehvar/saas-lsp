<?php

namespace App\Modules\Gamification\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Modules\Gamification\Entities\GamificationGift;
use App\Modules\Gamification\Http\Filters\GiftFilter;
use App\Modules\Gamification\Validators\GiftValidator;
use App\Modules\Organization\Entities\Organization;

class GamificationGiftController extends Controller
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
            'module.gamification.gift.list',
            compact('gifts')
        );
    }

    public function add()
    {
        $organizations = $this->getOrganizations();

        return WebResponse::appView(
            'module.gamification.gift.form',
            compact('organizations')
        );
    }

    public function edit(GamificationGift $gamificationGift)
    {
        $organizations = $this->getOrganizations();

        return WebResponse::appView('module.gamification.gift.form', compact('gamificationGift', 'organizations'));
    }

    public function createOrUpdate(Request $request, GamificationGift $gamificationGift)
    {
        $validator = GiftValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'organization_id', 'creator_id', 'title',
                                     'description', 'gift_type', 'access_mode',
                                     'price_value', 'is_active', 'gift_meta',
                                 ]);

        $gamificationGift->organization_id = $data['organization_id'];
        $gamificationGift->creator_id = UserService::userId();
        $gamificationGift->title = $data['title'];
        $gamificationGift->description = $data['description'];
        $gamificationGift->gift_type = $data['gift_type'];
        $gamificationGift->access_mode = $data['access_mode'];
        $gamificationGift->price_value = $data['price_value'];
        $gamificationGift->is_active = isset($data['is_active']);
        $gamificationGift->gift_meta = $data['gift_meta'] ?? null;
        $gamificationGift->save();

        return JsonResponse::success('هدیه با موفقیت ذخیره شد', ['backUrl' => route('gamification.gift.edit', $gamificationGift->id)]);
    }

    public function delete(GamificationGift $gamificationGift)
    {
        $gamificationGift->delete();

        return JsonResponse::success('هدیه مورد نظر با موفقیت حذف شد.', ['backUrl' => route('gamification.gift.list')]);
    }

    private function getOrganizations(): array
    {
        return Organization::query()->pluck('name_fa', 'id')->toArray();
    }
}
