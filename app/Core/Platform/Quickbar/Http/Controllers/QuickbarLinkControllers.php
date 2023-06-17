<?php

namespace App\Core\Platform\Quickbar\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Icon\Entities\Icon;
use App\Core\Platform\Quickbar\Entities\QuickbarLink;
use App\Core\Platform\Quickbar\Http\Filters\QuickbarLinkFilter;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;

class QuickbarLinkControllers
{
    public function list(Request $request)
    {
        $quickbarLinks = (new QuickbarLinkFilter())
            ->search($request->get('s'))
            ->orderBy('order')
            ->get();
        $icons = Icon::getForSelect();

        return WebResponse::view(
            'modules.core.platform.quickbar.list',
            compact('quickbarLinks', 'icons')
        );
    }

    public function createOrUpdate(Request $request, QuickbarLink $quickbarLink)
    {
        $data = $request->only([
            'menu_item', 'icon_class',
            'title', 'url', 'is_external',
        ]);
        $menuItem = $data['menu_item'] ?? false;
        if ($menuItem) {
            [$class, $title, $url] = explode('_', $menuItem);
        } else {
            $class = $data['icon_class'];
            $title = $data['title'];
            $url = $data['url'];
            $quickbarLink->is_custom_link = 1;
        }

        $quickbarLink->user_id = UserService::userId();
        $quickbarLink->icon_class = $class;
        $quickbarLink->title = $title;
        $quickbarLink->url = $url;
        $quickbarLink->is_external = $data['is_external'] ?? false;
        $quickbarLink->is_global = $data['is_global'] ?? false;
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
