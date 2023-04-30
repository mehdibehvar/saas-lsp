<?php

namespace App\Modules\Gamification\Badge\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Attachment\Entities\Attachment;
use Illuminate\Http\Request;
use App\Modules\Gamification\Badge\Entities\Badge;
use App\Modules\Gamification\Unit\Entities\Unit;
use App\Modules\Gamification\Badge\Http\Filters\BadgeFilter;
use App\Modules\Gamification\Badge\Validators\BadgeValidator;

class BadgeController
{
    public function list(Request $request)
    {
        $paginatePerPage = $request->get('p') ?? config('pagination.default_per_page');
        $badges = (new BadgeFilter)
            ->search($request->get('s'))
            ->orderBy('created_at', 'desc')
            ->paginate($paginatePerPage);

        return WebResponse::appView('modules.gamification.badge.list', compact('badges'));
    }

    public function add()
    {
        $unites = $this->getUnites();

        return WebResponse::appView(
            'modules.gamification.badge.form',
            compact('unites')
        );
    }

    public function edit(Badge $badge)
    {
        $unites = $this->getUnites();

        return WebResponse::appView(
            'modules.gamification.badge.form',
            compact('badge', 'unites')
        );
    }

    public function createOrUpdate(Request $request, Badge $badge)
    {
        $validator = BadgeValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'name_fa', 'name_en', 'badge_group',
                                     'order_in_group', 'is_active', 'icon_image',
                                     'icon_code', 'payload', 'assignment_conditions',
                                 ]);

        $badge->name_en = $data['name_en'];
        $badge->name_fa = $data['name_fa'];
        $badge->icon_code = $data['icon_code'];
        $badge->badge_group = $data['badge_group'];
        $badge->order_in_group = $data['order_in_group'];
        $badge->is_active = isset($data['is_active']);
        $badge->payload = $data['payload'] ?? null;

        $badge->assignment_conditions = $data['assignment_conditions'] ?? null;

        if (isset($data['icon_image'])) {
            $fileData = json_decode($data['icon_image'], true);
            $attachment = Attachment::createOrUpdate($fileData, $data['name_en']);
            $badge->icon_image = $attachment->url;
        }

        $badge->save();
        isset($attachment) && $badge->attachments()->save($attachment);

        return JsonResponse::success('نشان با موفقیت ذخیره شد', ['backUrl' => route('gamification.badge.edit', $badge->id)]);
    }

    public function delete(Badge $badge)
    {
        $badge->delete();

        return JsonResponse::success('نشان مورد نظر با موفقیت حذف شد.', ['backUrl' => route('gamification.badge.list')]);
    }

    private function getUnites(): array
    {
        return Unit::query()
            ->select(['id', 'name_fa', 'icon_code', 'name_fa'])->get()->toArray();
    }
}
