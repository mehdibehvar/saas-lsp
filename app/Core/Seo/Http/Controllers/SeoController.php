<?php

namespace App\Core\Seo\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SeoController extends Controller
{
    public function add()
    {
        return app_view('module.core.seo.add');
    }

    public function create(Request $request)
    {
        if (!$request->has('et') || !$request->has('ei'))
            return false;

        $entityType = Str::plural($request->get('et'));
        $entityId = $request->get('ei');
        // TODO get model from platform
        $seo = json_encode($request->get('seo'));
        $data = DB::table($entityType)->where('id', $entityId)->update(['seo' => $seo]);

        return JsonResponse::successfullyCreated('سئو با موفقت بروز شد!');
    }
}
