<?php

namespace App\Modules\Gamification\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Attachment\Entities\Attachment;
use Illuminate\Http\Request;
use App\Modules\Gamification\Entities\GamificationBadge;
use App\Modules\Gamification\Entities\GamificationUnit;
use App\Modules\Gamification\Http\Filters\BadgeFilter;
use App\Modules\Gamification\Validators\BadgeValidator;

class GamificationBadgeController
{
    public function list(Request $request)
    {
        $paginatePerPage = $request->get('p') ?? config('pagination.default_per_page');
        $badges = (new BadgeFilter)
            ->search($request->get('s'))
            ->orderBy('created_at', 'desc')
            ->paginate($paginatePerPage);

        return WebResponse::appView('module.gamification.badge.list', compact('badges'));
    }

    public function add()
    {
        $unites = $this->getUnites();

        return WebResponse::appView(
            'module.gamification.badge.form',
            compact('unites')
        );
    }

    public function edit(GamificationBadge $gamificationBadge)
    {
        $unites = $this->getUnites();

        return WebResponse::appView(
            'module.gamification.badge.form',
            compact('gamificationBadge', 'unites')
        );
    }

    public function createOrUpdate(Request $request, GamificationBadge $gamificationBadge)
    {
        $validator = BadgeValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'name_fa', 'name_en', 'badge_group',
                                     'order_in_group', 'is_active', 'icon_image',
                                     'icon_code', 'payload', 'assignment_conditions',
                                 ]);

        $gamificationBadge->name_en = $data['name_en'];
        $gamificationBadge->name_fa = $data['name_fa'];
        $gamificationBadge->icon_code = $data['icon_code'];
        $gamificationBadge->badge_group = $data['badge_group'];
        $gamificationBadge->order_in_group = $data['order_in_group'];
        $gamificationBadge->is_active = isset($data['is_active']);
        $gamificationBadge->payload = $data['payload'] ?? null;

        $gamificationBadge->assignment_conditions = $data['assignment_conditions'] ?? null;

        if (isset($data['icon_image'])) {
            $fileData = json_decode($data['icon_image'], true);
            $attachment = Attachment::createOrUpdate($fileData, $data['name_en']);
            $gamificationBadge->icon_image = $attachment->url;
        }

        $gamificationBadge->save();
        isset($attachment) && $gamificationBadge->attachments()->save($attachment);

        return JsonResponse::success('نشان با موفقیت ذخیره شد', ['backUrl' => route('gamification.badge.edit', $gamificationBadge->id)]);
    }

    public function delete(GamificationBadge $gamificationBadge)
    {
        $gamificationBadge->delete();

        return JsonResponse::success('نشان مورد نظر با موفقیت حذف شد.', ['backUrl' => route('gamification.badge.list')]);
    }

    private function getUnites(): array
    {
        return GamificationUnit::query()
            ->select(['id', 'name_fa', 'icon_code', 'name_fa'])->get()->toArray();
    }
}
