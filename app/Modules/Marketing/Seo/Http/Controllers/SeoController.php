<?php

namespace App\Modules\Marketing\Seo\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Entities\Setting;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Schema;

class SeoController extends Controller
{
    public function add()
    {
        return WebResponse::view('modules.marketing.seo.add');
    }

    public function create(Request $request)
    {
        $entityType = $request->get('et');
        $entityId = $request->get('ei');
        if (null === $entityType || null === $entityId) {
            return JsonResponse::unprocessableEntity('موجودیت انتخاب شده نامعتبر می باشد.');
        }

        $entity = EntitiesMap::getEntity($entityType, $entityId);
        if (null === $entity) {
            return JsonResponse::unprocessableEntity('موجودیت انتخاب شده یافت نشد!');
        }

        if (!Schema::hasColumn($entity->getTable(), 'seo')) {
            return JsonResponse::unprocessableEntity('موجودیت انتخاب شده قابلیت ذخیره تنظیمات SEO را ندارد!');
        }

        $entity->update(['seo' => $request->get('seo')]);

        return JsonResponse::successfullyCreated('سئو با موفقت بروز شد!');
    }

    public function dashboard()
    {
        return WebResponse::view('modules.marketing.Seo.dashboard');
    }

    public function cacheSetting(Request $request)
    {
        $cacheSettingKeys = ['client_cache_driver', 'client_cache_request_setting', 'client_cache_request_cms', 'client_cache_request_lms', 'client_cache_request_hlms', 'client_cache_request_shop', 'client_cache_revalidation_time', 'client_cache_active_for_logged_in_user'];
        $module = 'marketing.seo';
        $settings = Setting::query()
            ->where('module', $module)
            ->whereIn('key', array_merge($cacheSettingKeys))
            ->orderBy('type')
            ->get();

        $cacheSetting = $settings->whereIn('key', $cacheSettingKeys);

        return WebResponse::view(
            'modules.marketing.Seo.cache-setting',
            compact('settings', 'module', 'cacheSetting')
        );
    }

    public function staticCacheSetting(Request $request)
    {
        $staticCacheSettingKeys = [
            'client_static_cache_driver',
            'client_static_cache_index_page',
            'client_static_cache_blog_page',
            'client_static_cache_single_blog',
            'client_static_cache_single_product',
            'client_static_cache_single_course',
            'client_static_cache_single_topic',
            'client_static_cache_list_shop_products',
            'client_static_cache_list_topics',
            'client_static_cache_list_courses',
            'client_static_cache_list_communities',
            'client_static_cache_revalidation_time',
            'client_static_cache_minimal_landing',
        ];
        $module = 'marketing.seo';
        $settings = Setting::query()
            ->where('module', $module)
            ->whereIn('key', array_merge($staticCacheSettingKeys))
            ->orderBy('type')
            ->get();

        $staticCacheSetting = $settings->whereIn('key', $staticCacheSettingKeys);

        return WebResponse::view(
            'modules.marketing.Seo.static-cache-setting',
            compact('settings', 'module', 'staticCacheSetting')
        );
    }

    public function robotsTxt(Request $request)
    {
        $robotsTxtSettingKeys = ['client_robots_txt'];
        $module = 'marketing.seo';
        $settings = Setting::query()
            ->where('module', $module)
            ->whereIn('key', array_merge($robotsTxtSettingKeys))
            ->orderBy('type')
            ->get();

        $robotsTxtSetting = $settings->whereIn('key', $robotsTxtSettingKeys);

        return WebResponse::view(
            'modules.marketing.Seo.robots-txt-setting',
            compact('settings', 'module', 'robotsTxtSetting')
        );
    }

    public function monitor404(Request $request)
    {
        return WebResponse::view('modules.marketing.Seo.404-monitor');
    }

    public function general(Request $request)
    {
        $generalSettingKeys = ['seo_title_postfix'];
        $module = 'marketing.seo';
        $settings = Setting::query()
            ->where('module', $module)
            ->whereIn('key', array_merge($generalSettingKeys))
            ->orderBy('type')
            ->get();

        $generalSetting = $settings->whereIn('key', $generalSettingKeys);

        return WebResponse::view(
            'modules.marketing.Seo.general',
            compact('settings', 'module', 'generalSetting')
        );
    }
}
