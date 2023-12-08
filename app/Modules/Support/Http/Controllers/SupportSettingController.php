<?php

namespace App\Modules\Support\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Entities\Setting;
use Illuminate\Http\Request;

class SupportSettingController
{
    public function screen(Request $request)
    {
        $module = 'support';
        $settings = Setting::query()
            ->where('hidden', '=', false)
            ->where('module', $module)->get();
        $settings = $settings->groupBy('sub_module');
        $supportNotificationsSettings = json_decode(\setting('support_notifications', "[]"), true);

        return WebResponse::view(
            'modules.support.setting',
            compact('settings', 'module', 'supportNotificationsSettings')
        );
    }
}
