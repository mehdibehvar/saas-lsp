<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Notify\Http\Filters\SmsCodeFilter;
use App\Core\Platform\Entities\Setting;
use Illuminate\Http\Request;

class BPMSSettingController
{
    public function screen(Request $request)
    {
        $module = 'bpms';
        $settings = Setting::query()
            ->where('hidden', '=', false)
            ->where('module', $module)->get();
        $settings = $settings->groupBy('sub_module');
        $smsCodes = (new SmsCodeFilter())
            ->select()
            ->search($request->get('s'))
            ->with(['entity'])
            ->latest()
            ->get()
        ;

        return WebResponse::view(
            'modules.bpms.setting',
            compact('settings', 'module', 'smsCodes')
        );
    }
}
