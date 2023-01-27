<?php

namespace Core\WpImporter\Http\Controllers;

use App\Core\WpImporter\Listeners\ImportProcessor;
use App\Core\WpImporter\Validations\StartImportValidator;
use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use Core\WpImporter\Entities\ImportSite;
use Core\WpImporter\Repositories\Stats;
use Core\WpImporter\Validations\SiteValidator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WpImporterController
{
    public function screen()
    {
        $site = ImportSite::query()
            ->orderByDesc('created_at')
            ->first();
        if ($site) {
            ImportProcessor::dispatch($site);
        }
        $timelines = $this->getTimelines($site);

        return WebResponse::appView('module.core.wp-importer.screen', compact('site', 'timelines'));
    }

    /**
     * @throws \Core\WpImporter\Exceptions\WpImporterException
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = SiteValidator::validateOrFail($request->all());

        $siteUrl = $validator->get('site_url');
        $apiKey = $validator->get('api_key');

        ImportSite::query()
            ->updateOrCreate(
                ['site_url' => $siteUrl],
                ['api_key' => $apiKey, 'payload' => $this->getSiteStats($siteUrl, $apiKey)]
            );

        return WebResponse::redirectSuccess('core.wp.importer', 'اطلاعات وبسایت وردپرسی شما با موفقیت دریافت شد.');
    }

    /**
     * @throws \Core\WpImporter\Exceptions\WpImporterException
     */
    private function getSiteStats($siteUrl, $apiKey): array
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

    public function start(ImportSite $importSite, Request $request)
    {
        $validator = StartImportValidator::validateOrFail($request->all());

        if (! is_null($importSite->in_process)) {
            return JsonResponse::forbidden('هم اکنون در حال پردازش قسمت دیگر می باشیم کمی بعد مجدد تلاش کنید.');
        }

        $importSite->in_process = $validator->get('type');
        $importSite->save();

        ImportProcessor::dispatch($importSite);

        return JsonResponse::success('ایمپورت با موفقیت آغاز شد.');
    }

    public function updateTimelines(ImportSite $importSite)
    {
        $type = $importSite->in_process;
        $timelines = $this->getTimelines($importSite);

        return JsonResponse::json('', Response::HTTP_OK, [
            'html' => WebResponse::appView('module.core.wp-importer.partials._timelines', [
                'site' => $importSite,
                'timelines' => $timelines,
                'completed' => ! $type,
            ])->render(),
        ]);
    }

    private function getTimelines(?ImportSite $site): array
    {
        return [
            'users' => ($site->payload['users'] ?? []) + ['name_fa' => 'کاربران', 'icon' => 'si-users-r'],
            'categories' => ($site->payload['categories'] ?? []) + ['name_fa' => 'دسته بندی‌ها', 'icon' => 'si-folder-r'],
            'tags' => ($site->payload['tags'] ?? []) + ['name_fa' => 'برچسب‌ها', 'icon' => 'si-tag-2-r'],
            'posts' => ($site->payload['posts'] ?? []) + ['name_fa' => 'مقالات', 'icon' => 'si-note-text-r'],
            'comments' => ($site->payload['comments'] ?? []) + ['name_fa' => 'نظرات', 'icon' => 'si-comment-text-r'],
        ];
    }
}
