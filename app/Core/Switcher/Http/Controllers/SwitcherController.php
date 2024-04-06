<?php

namespace App\Core\Switcher\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Switcher\Services\Switcher;
use Illuminate\Http\Request;

class SwitcherController
{
    public function index()
    {
        $databases = Switcher::databases()->getDatabaseList();

        return WebResponse::view('modules.core.platform.switcher.list', compact('databases'));
    }

    public function changeActiveDatabase(Request $request)
    {
        Switcher::databases()->changeActiveDatabase($request->get('database'));

        return JsonResponse::success('دیتابیس پروژه با موفقیت تغییر یافت.');
    }
}
