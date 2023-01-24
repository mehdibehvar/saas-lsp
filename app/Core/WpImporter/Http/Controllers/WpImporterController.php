<?php

namespace Core\WpImporter\Http\Controllers;

use App\Services\ResponseFactory\WebResponse;
use Core\WpImporter\Entities\ImportSite;
use Core\WpImporter\Repositories\Stats;
use Core\WpImporter\Validations\SiteValidator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WpImporterController
{
    public function screen()
    {
        $site = ImportSite::query()
            ->orderByDesc('created_at')
            ->first();
        $timelines = [
            'users' => $site->stats['users'] + ['name_fa' => 'کاربران', 'icon' => 'si-users-r'],
            'categories' => $site->stats['categories']  + ['name_fa' => 'دسته بندی‌ها', 'icon' => 'si-folder-r'],
            'tags' => $site->stats['tags']  + ['name_fa' => 'برچسب‌ها', 'icon' => 'si-tag-2-r'],
            'posts' => $site->stats['posts']  + ['name_fa' => 'مقالات', 'icon' => 'si-note-text-r'],
            'comments' => $site->stats['comments']  + ['name_fa' => 'نظرات', 'icon' => 'si-comment-text-r'],
        ];

        return WebResponse::appView('module.core.wp-importer.screen', compact('site', 'timelines'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = SiteValidator::validateOrFail($request->all());

        $siteUrl = $validator->get('site_url');
        $apiKey = $validator->get('api_key');

        ImportSite::query()
            ->updateOrCreate(
                ['site_url' => $siteUrl],
                ['api_key' => $apiKey, 'stats' => $this->getSiteStats($siteUrl, $apiKey), 'in_process' => 'users']
            );

        return WebResponse::redirectSuccess('core.wp.importer', 'اطلاعات وبسایت وردپرسی شما با موفقیت دریافت شد.');
    }

    /**
     * @throws \Core\WpImporter\Exceptions\WpImporterException
     */
    protected function getSiteStats($siteUrl, $apiKey): array
    {
        $stats = [];
        foreach ((new Stats($siteUrl, $apiKey))->entities() as $key => $value) {
            if ($key == 'users') {
                $stats[$key]['total'] = $value['total_users'];
                $stats[$key]['imported'] = 0;
                continue;
            }
            $stats[$key]['total'] = $value;
            $stats[$key]['imported'] = 0;
        }

        return $stats;
    }
}
