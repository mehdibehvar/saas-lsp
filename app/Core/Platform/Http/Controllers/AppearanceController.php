<?php

namespace App\Core\Platform\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Entities\Theme;
use Illuminate\Http\Request;

class AppearanceController
{
    public function list()
    {
        return WebResponse::appView('module.core.platform.appearance.list');
    }

    public function add()
    {
        return WebResponse::appView('module.core.platform.appearance.form');
    }

    public function edit(Theme $theme)
    {
        return WebResponse::appView(
            'module.core.platform.appearance.form',
            compact('theme')
        );
    }

    public function createOrUpdate(Theme $theme, Request $request)
    {
    }

    public function delete(Theme $theme)
    {
        $theme->delete();

        return JsonResponse::success('تم مورد نظر با موفقیت ایجاد شد.');
    }
}
