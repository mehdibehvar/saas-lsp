<?php

namespace App\Core\Platform\Quickbar\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Quickbar\Entities\QuickbarLink;
use App\Core\Platform\Quickbar\Http\Filters\QuickbarLinkFilter;
use App\Core\Platform\Quickbar\Validators\QuickLinkValidator;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;

class QuickbarLinkControllers
{
    public function list(Request $request)
    {
        $quickbarLinks = (new QuickbarLinkFilter())
            ->search($request->get('s'))
            ->orderByDesc('order')
            ->get();

        return WebResponse::view(
            'modules.core.platform.quickbar.list',
            compact('quickbarLinks')
        );
    }

    public function menuForSelect(Request $request)
    {
        $searchKey = $request->get('s');

        $data = [];
        foreach (routes() as $key => $items) {
            foreach ($items as $id => $item) {
                if (!isset($item['url'])) {
                    continue;
                }
                if (isset($item['sub_module']) && !modules($item['sub_module'])?->is_active) {
                    continue;
                }
                if (isset($item['min_access']) && !has_min_access($item['min_access'], $item['sub_module'] ?? $key)) {
                    continue;
                }
                if ($searchKey && (!str_contains($item['title'] ,$searchKey) && !str_contains($item['icon'], $searchKey))) {
                    continue;
                }
                $data[] = $item;
            }
        }

        return JsonResponse::success('', ['data' => collect($data)]);
    }

    public function createOrUpdate(Request $request, QuickbarLink $quickbarLink)
    {
        $validator = QuickLinkValidator::validateOrFail($request->all());
        $data = $validator->only([
            'menu_item',
            'icon_class',
            'title',
            'url',
            'is_external',
            'is_global',
        ]);
        $menuItem = $data['menu_item'] ?? false;
        if ($menuItem) {
            [$class, $title, $url] = explode('_', $menuItem);
        } else {
            $class = $data['icon_class'];
            $title = $data['title'];
            $url = $data['url'];
            $quickbarLink->is_custom_link = true;
        }

        $quickbarLink->user_id = UserService::userId();
        $quickbarLink->icon_class = $class;
        $quickbarLink->title = $title;
        $quickbarLink->url = $url;
        $quickbarLink->is_external = isset($data['is_external']);
        $quickbarLink->is_global = isset($data['is_global']);
        $quickbarLink->save();

        return JsonResponse::success('لینک مورد نظر با موفقیت ذخیره شد.');
    }

    public function toggleStatus(QuickbarLink $quickbarLink)
    {
        $quickbarLink->is_active = !$quickbarLink->is_active;
        $quickbarLink->save();

        return JsonResponse::success('');
    }

    public function delete(QuickbarLink $quickbarLink)
    {
        $quickbarLink->delete();

        return JsonResponse::success('لینک مورد نظر با موفقیت حذف شد.');
    }
}
