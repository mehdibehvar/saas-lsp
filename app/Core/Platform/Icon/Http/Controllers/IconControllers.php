<?php

namespace App\Core\Platform\Icon\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Icon\Entities\Icon;
use App\Core\Platform\Icon\Http\Filters\IconFilter;
use App\Core\Platform\Icon\Listeners\FetchIcons;
use Illuminate\Http\Request;

class IconControllers
{
    public function list(Request $request)
    {
        $icons = (new IconFilter())
            ->search($request->get('s'))
            ->orderByDesc('id')
            ->get();

        return WebResponse::view(
            'modules.core.platform.icon.list',
            compact('icons')
        );
    }

    public function getForSelect(Request $request)
    {
        $data = (new IconFilter())
            ->search($request->get('s'))
            ->select(['class', 'id'])
            ->paginate(50)
            ->toArray();

        return JsonResponse::success('', compact('data'));
    }

    public function edit(Icon $icon)
    {
        return WebResponse::view(
            'modules.core.platform.icon.form',
            compact('icon')
        );
    }

    public function updateKeywords(Request $request, Icon $icon)
    {
        $icon->keywords = array_filter(preg_split('/\n|\r/', $request->get('keywords'), -1, PREG_SPLIT_NO_EMPTY));
        $icon->save();

        return JsonResponse::success('کلمات کلیدی با موفقیت ذخیره شدند.');
    }

    public function fetch()
    {
        FetchIcons::dispatch();

        return JsonResponse::success('ایکون ها با موفقیت ذخیره شدند.');
    }
}
