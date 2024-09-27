<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Platform\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Utilities\DotEnvEditor;
use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use App\Core\Platform\Repositories\PlatformRepository;
use App\Core\Platform\Repositories\SettingRepository;
use App\Core\Platform\Transformers\SettingTransformer;
use App\Core\Platform\Validators\CreateSettingValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class SettingController extends Controller
{

    public SettingTransformer $settingTransformer;
    public PlatformRepository $platformRepository;
    public SettingRepository $settingRepository;

    public function __construct(
        SettingTransformer $settingTransformer,
        PlatformRepository $platformRepository,
        SettingRepository $settingRepository,
    )
    {
        $this->settingTransformer = $settingTransformer;
        $this->platformRepository = $platformRepository;
        $this->settingRepository = $settingRepository;
    }

    public function moduleSettings(Request $request, string $module)
    {
        $settings = $this->settingRepository->where('module',$module)->get();
        $modules = $this->platformRepository->pluck('name_fa', 'slug')->toArray();

        $transformedSettings = $this->transformSettings($settings);
        $tabs = $this->generateTabs($request, $settings, $module, $modules);

        return WebResponse::view(
            'modules.core.platform.setting.list',
            compact('transformedSettings', 'modules', 'module', 'tabs')
        );
    }
    private function transformSettings($settings)
    {
        $transformedSettings = [
            'default' => ['settings' => []]
        ];

        foreach ($settings as $setting) {
            $tabSlug = $setting->tab['slug'] ?? 'default';
            $transformedSettings[$tabSlug]['settings'][] = $this->settingTransformer->transform($setting);

            if (isset($setting->tab['view'])) {
                $transformedSettings[$tabSlug]['view'] = $setting->tab['view'];
            }
        }

        return $transformedSettings;
    }
    private function generateTabs(Request $request, $settings, string $module, array $modules)
    {
        $tabs = [
            'default' => [
                'slug' => 'default',
                'title' => 'تنظیمات ماژول' . ' ' . $modules[$module],
                'icon' => 'si-gear-2',
                'isActive' => $request->query('tab', 'default') === 'default',
            ]
        ];

        foreach ($settings as $setting) {
            $tabSlug = $setting->tab['slug'] ?? 'default';

            if (!isset($tabs[$tabSlug]) && $tabSlug !== 'default') {
                $tabs[$tabSlug] = [
                    'slug' => $tabSlug,
                    'title' => $setting->tab['title'] ?? 'تنظیمات دیگر',
                    'icon' => $setting->tab['icon'] ?? 'si-gear-2',
                    'isActive' => $request->query('tab', 'default') === $tabSlug,
                ];
            }
        }

        return $tabs;
    }
    public function storeModuleSettings(Request $request, string $module, DotEnvEditor $dotEnv)
    {
        \Illuminate\Support\Facades\Log::info(json_encode($request->all()));
        $module = $request->get('module');
        $params = Setting::query()
            ->select(['id', 'key', 'type'])
            ->where('module', '=', $module)
            ->get()
        ;

        $envSettings = [];
        foreach ($params->pluck('key')->toArray() as $key) {
            if (!$request->has($key)) {
                continue;
            }
            $value = $request->get($key);
            if (str_contains($key, '_env_')) {
                $data = json_decode($value);
                if (\is_object($data) && JSON_ERROR_NONE === json_last_error()) {
                    foreach ($data as $jsonKey => $jsonValue) {
                        $envSettings[str_replace('_env_', '', $jsonKey)] = $jsonValue;
                    }
                } else {
                    $envSettings[str_replace('_env_', '', $key)] = $value;
                }
            }
            $param = $params->where('key', '=', $key)->first();
            if ($param->type->isFile()) {
                $file  = Attachment::createOrUpdate(json_decode($value, true), $key);
                $value = $file?->url ? Storage::url($file->url) : null;
            }
            if ($param->type->isJson()) {
                if (is_string($value)) {
                    $value = json_decode($value);
                }
                $value = json_encode($value, JSON_UNESCAPED_UNICODE);
            }

            Setting::query()->where('key', $key)->update(['value' => $value]);
        }
        $dotEnv->write($envSettings);
        Setting::forgetCache();
        Artisan::call('cache:clear');
        Artisan::call('config:cache');

        return JsonResponse::json('تنظیمات با موفقیت بروزرسانی شد!', Response::HTTP_ACCEPTED);
    }

    public function management()
    {
        $modules      = Platform::all();
        $settings     = json_encode(Setting::all());
        $settingTypes = SettingType::cases();

        return WebResponse::view('modules.core.platform.setting.manage', compact('modules', 'settings', 'settingTypes'));
    }

    public function store(Request $request)
    {
        CreateSettingValidator::validateOrFail($request->all());

        $options = null;
        if (\in_array($request->get('type'), ['radio', 'select', 'checkbox'], true) && !empty($request->get('options'))) {
            $optionsKeyValues = explode(PHP_EOL, $request->get('options'));
            foreach ($optionsKeyValues as $optionsKeyValue) {
                $option              = explode(':', $optionsKeyValue);
                $options[$option[0]] = $option[1];
            }
        }

        $data            = $request->all();
        $data['options'] = json_encode($options);
        $data['key']     = "{$data['module']}_{$data['sub_module']}_{$data['key']}";
        Setting::query()->create($data);

        return JsonResponse::json('تنظیمات با موفقیت ابجاد شد!', Response::HTTP_ACCEPTED, [
            'backUrl' => route('core.setting', [
                'module' => $request->get('module'),
            ]),
        ]);
    }

    public function export(Request $request)
    {
        $exportData = Setting::whereIn('module', $request->only('modules')['modules'])
            ->orWhereIn('sub_module', $request->only('modules')['modules'])
            ->get()
        ;
        $exportData = json_encode($exportData->toArray());

        $headers = [
            'Content-Description' => 'Export Setting',
            'Content-Type'        => 'application/json',
        ];

        return response()->streamDownload(static function () use ($exportData): void {
            echo $exportData;
        }, date('Y-m-d_h:i:s') . '_settings-export.json', $headers);
    }

    public function import(Request $request)
    {
        $settings = json_decode($request->file('import')->getContent(), true);
        foreach ($settings as $setting) {
            $oldSetting = Setting::query()->where('key', $setting['key'])->first();
            unset($setting['id'], $setting['created_at'], $setting['updated_at']);

            if ('true' === $request->get('update') && null !== $oldSetting) {
                Setting::query()->where('id', $oldSetting->id)->update($setting);
            }

            if (null === $oldSetting && \in_array($request->get('update'), ['false', 'true'], true)) {
                Setting::query()->create($setting);
            }
        }

        return WebResponse::redirect('platform.setting.manage');
    }

    public function flush(Request $request)
    {
        Setting::query()
            ->whereIn('module', $request->get('modules'))
            ->orWhereIn('sub_module', $request->get('modules'))
            ->get()
        ;

        return JsonResponse::json('تنظیمات انتخابی پاک شد!', Response::HTTP_ACCEPTED);
    }
}
