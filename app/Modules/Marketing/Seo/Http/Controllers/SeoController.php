<?php

namespace App\Modules\Marketing\Seo\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Entities\Setting;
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

    public function cacheSetting(Request $request)
    {
        $cacheSettingKeys = ['client_cache_driver', 'client_cache_request_setting', 'client_cache_request_cms', 'client_cache_request_lms', 'client_cache_request_hlms', 'client_cache_request_shop', 'client_cache_revalidation_time', 'client_cache_active_for_logged_in_user'];
        $settings = Setting::query()
            ->where('module', 'marketing.seo')
            ->whereIn('key', array_merge($cacheSettingKeys))
            ->get();

        $cacheSetting = $settings->whereIn('key', $cacheSettingKeys);
        $module = 'marketing.seo';

        return WebResponse::view(
            'modules.marketing.Seo.cache-setting',
            compact('settings', 'module', 'cacheSetting')
        );
    }
}
