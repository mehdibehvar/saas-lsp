<?php

namespace Core\Setting\Http\Controllers;

use App\Services\ResponseFactory\WebResponse;
use Core\Setting\Entities\Setting;
use \Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function list(Request $request)
    {
        if (!$request->has('module')) return abort(404, 'ماژول مورد نظر یافت نشد');

        $settings = Setting::where('module', $request->get('module'))->get();
        $settings = $settings->groupBy('sub_module');
        if (sizeof($settings) == 0) return abort(404);

        return WebResponse::appView('module.core.setting.list', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($request->all() as $key => $value) {
            $value = is_array($value) ? json_encode($value) : $value;
            Setting::where('key', $key)->update(['value' => $value]);
        }
        return WebResponse::redirectWithParameter('core.setting', ['module' => 'cms']);
    }
}
