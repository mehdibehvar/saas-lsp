<?php

namespace App\Core\Platform\Quickbar\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Icon\Entities\Icon;
use App\Core\Platform\Quickbar\Entities\QuickbarLink;
use App\Core\Platform\Quickbar\Http\Filters\QuickbarFilter;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;

class QuickbarControllers
{
    public function list(Request $request)
    {
        $quickbarLinks = (new QuickbarFilter())
            ->search($request->get('s'))
            ->orderBy('order')
            ->get();
        $icons = Icon::query()->pluck('class', 'id')->toArray();

        return WebResponse::view(
            'modules.core.platform.quickbar.list',
            compact('quickbarLinks', 'icons')
        );
    }

    public function createOrUpdate(Request $request, QuickbarLink $quickbarLink)
    {
        $menuItem = $request->get('menu_item');
        if ($menuItem) {
            [$class, $title, $url] = explode('_', $menuItem);
            $icon_id = Icon::query()->where('class', '=', $class)->first()->id;
        } else {
            $icon_id = $request->get('icon_id');
            $title = $request->get('title');
            $url = $request->get('url');
            $quickbarLink->is_custom_link = 1;
        }

        $quickbarLink->user_id = UserService::userId();
        $quickbarLink->icon_id = $icon_id;
        $quickbarLink->title = $title;
        $quickbarLink->url = $url;
        $quickbarLink->is_external = $request->get('is_external');
        $quickbarLink->is_global = $request->has('is_global');
        $quickbarLink->save();

        return JsonResponse::success('کلمات کلیدی با موفقیت ذخیره شدند.');
    }

    public function toggleStatus(QuickbarLink $quickbarLink)
    {
        $quickbarLink->is_active = !$quickbarLink->is_active;
        $quickbarLink->save();
    }

    public function delete(Request $request, QuickbarLink $quickbarLink)
    {
        $quickbarLink->delete();

        return JsonResponse::success('لینک مورد نظر با موفقیت حذف شد.');
    }
}
