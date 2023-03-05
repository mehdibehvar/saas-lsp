<?php

namespace App\Core\Platform\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Platform\Entities\Platform;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Enums\SettingType;
use App\Core\Platform\Validators\CreateSettingValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Core\Platform\Entities\Setting;
use Symfony\Component\HttpFoundation\Response;

class SettingController extends Controller
{
    public function list(Request $request)
    {
        if (!$request->has('module')) return abort(404, 'ماژول مورد نظر یافت نشد');

        $settings = Setting::where('module', $request->get('module'))->get();
        $settings = $settings->groupBy('sub_module');
        if (sizeof($settings) == 0) return abort(404);
        $modules = Platform::select('slug', 'name_fa')->get();
        $modules = $modules->pluck('name_fa', 'slug')->toArray();

        return WebResponse::appView('module.core.platform.setting.list', compact('settings', 'modules'));
    }

    public function management()
    {
        $modules = Platform::all();
        $settings = json_encode(Setting::all());
        $settingTypes = SettingType::cases();

        return WebResponse::appView('module.core.platform.setting.manage', compact('modules', 'settings', 'settingTypes'));
    }


    public function store(Request $request)
    {
        CreateSettingValidator::validateOrFail($request->all());

        $options = null;
        if (in_array($request->get('type'), ['radio', 'select', 'checkbox']) && !empty($request->get('options'))) {
            $optionsKeyValues = explode(PHP_EOL, $request->get('options'));
            foreach ($optionsKeyValues as $optionsKeyValue) {
                $option = explode(':', $optionsKeyValue);
                $options[$option[0]] = $option[1];
            }
        }

        $data = $request->all();
        $data['options'] = json_encode($options);
        $data['key'] = "{$data['module']}_{$data['sub_module']}_{$data['key']}";
        Setting::create($data);

        return JsonResponse::json('تنظیمات با موفقیت ابجاد شد!', Response::HTTP_ACCEPTED, [
            'backUrl' => route('core.setting', ['module' => $request->get('module')])
        ]);
    }

    public function update(Request $request)
    {
        foreach ($request->all() as $key => $value) {
            $value = is_array($value) ? json_encode($value) : $value;
            Setting::where('key', $key)->update(['value' => $value]);
        }
        return JsonResponse::json('تنظیمات با موفقیت بروزرسانی شد!', Response::HTTP_ACCEPTED);
    }

    public function export(Request $request)
    {
        $exportData = Setting::whereIn('module', $request->only('modules')['modules'])
            ->orWhereIn('sub_module', $request->only('modules')['modules'])
            ->get();
        $exportData = json_encode($exportData->toArray());

        $headers = [
            'Content-Description' => 'Export Setting',
            'Content-Type' => 'application/json',
        ];

        return response()->streamDownload(function () use ($exportData) {
            echo $exportData;
        }, date('Y-m-d_h:i:s') . '_settings-export.json', $headers);
    }

    public function import(Request $request)
    {
        $settings = json_decode($request->file('import')->getContent(), true);
        foreach ($settings as $setting) {
            $oldSetting = Setting::where('key', $setting['key'])->first();
            unset($setting['id'], $setting['created_at'], $setting['updated_at']);

            if ($request->get('update') == 'true' && !is_null($oldSetting))
                Setting::where('id', $oldSetting->id)->update($setting);

            if (
                $request->get('update') == 'false' && is_null($oldSetting) ||
                $request->get('update') == 'true' && is_null($oldSetting)
            )
                Setting::create($setting);

        }
        return WebResponse::redirect('platform.setting.manage');
    }

    public function flush(Request $request)
    {
        Setting::whereIn('module', $request->only('modules')['modules'])
            ->orWhereIn('sub_module', $request->only('modules')['modules'])
            ->get();
        return JsonResponse::json('تنظیمات انتخابی پاک شد!', Response::HTTP_ACCEPTED);
    }
}
