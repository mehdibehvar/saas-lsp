<?php

namespace App\Core\Platform\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Entities\Setting;
use Illuminate\Routing\Controller;

class MonitoringController extends Controller
{
    public function management()
    {
        $telescopeSettingKeys = [
//            '_env_TELESCOPE_DOMAIN',
            '_env_TELESCOPE_ENABLED',
            '_env_TELESCOPE_PATH',
            '_env_TELESCOPE_DRIVER',
            '_env_TELESCOPE_PRUNE_TIME',
            '_env_TELESCOPE_BATCH_WATCHER',
            '_env_TELESCOPE_CACHE_WATCHER',
            '_env_CLIENT_REQUEST_WATCHER',
            '_env_TELESCOPE_COMMAND_WATCHER',
            '_env_TELESCOPE_DUMP_WATCHER',
            '_env_TELESCOPE_DUMP_WATCHER_ALWAYS',
            '_env_TELESCOPE_EVENT_WATCHER',
            '_env_TELESCOPE_EXCEPTION_WATCHER',
            '_env_TELESCOPE_GATE_WATCHER',
            '_env_TELESCOPE_JOB_WATCHER',
            '_env_TELESCOPE_LOG_WATCHER',
            '_env_TELESCOPE_MAIL_WATCHER',
            '_env_TELESCOPE_MODEL_WATCHER',
            '_env_TELESCOPE_NOTIFICATION_WATCHER',
            '_env_TELESCOPE_QUERY_WATCHER',
            '_env_TELESCOPE_REDIS_WATCHER',
            '_env_TELESCOPE_REDIS_WATCHER',
            '_env_TELESCOPE_RESPONSE_SIZE_LIMIT',
            '_env_TELESCOPE_SCHEDULE_WATCHER',
            '_env_TELESCOPE_VIEW_WATCHER',
        ];
        $module = 'platform.monitoring';
        $settings = Setting::query()
            ->where('module', $module)
            ->whereIn('key', array_merge($telescopeSettingKeys))
            ->orderBy('type')
            ->get();

        $telescopeSetting = $settings->whereIn('key', $telescopeSettingKeys);

        return WebResponse::view(
            'modules.core.platform.monitoring.manage',
            compact('settings', 'module', 'telescopeSetting')
        );
    }
}
