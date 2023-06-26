<?php

namespace App\Modules\Marketing\Seo\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SeoController extends Controller
{
    public function add()
    {
        return WebResponse::view('modules.marketing.seo.add');
    }

    public function create(Request $request)
    {
        if (!$request->has('et') || !$request->has('ei'))
            return false;

        $entityType = modules($request->get('et'))->namespace;
        $entityId = $request->get('ei');
        $seo = json_encode($request->get('seo'));
        (new $entityType)->where('id', $entityId)->update(['seo' => $seo]);

        return JsonResponse::successfullyCreated('سئو با موفقت بروز شد!');
    }

    public function dashboard()
    {
        return WebResponse::view('modules.marketing.Seo.dashboard');
    }
}
