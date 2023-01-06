<?php

namespace Core\Seo\Http\Controllers;

use App\Services\ResponseFactory\JsonResponse;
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
        if (empty($request->get('et')) || empty($request->get('ei')))
            return false;

        $entity_type = Str::plural($request->get('et'));
        $entity_id = $request->get('ei');
        $seo = json_encode($request->get('seo'));
        $data = DB::table($entity_type)->where('id', $entity_id)->update(['seo' => $seo]);

        return JsonResponse::successfullyCreated('سئو با موفقت بروز شد!');
    }
}
