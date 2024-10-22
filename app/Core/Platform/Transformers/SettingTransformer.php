<?php

declare(strict_types = 1);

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

namespace App\Core\Platform\Transformers;

use App\Core\Platform\Contracts\CustomServiceInterface;
use App\Core\Platform\DTOs\TabDTO;
use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Services\HtmlGenerators\SettingInputHtmlGenerator;
use App\Core\Platform\Services\SettingViewFinder;
use App\Transformers\BaseTransformer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SettingTransformer extends BaseTransformer
{
    protected array $additionalFields = ['input', 'view'];

    private SettingInputHtmlGenerator $inputHtmlGenerator;

    private SettingViewFinder $viewFinder;

    public function __construct(
        SettingInputHtmlGenerator $inputHtmlGenerator,
        SettingViewFinder $viewFinder,
        Request $request
    ) {
        parent::__construct($request);
        $this->inputHtmlGenerator = $inputHtmlGenerator;
        $this->viewFinder         = $viewFinder;
    }

    public function transform($model, array $tabs =[]): array
    {
        return collect($tabs)->map(function ($tab) use ($model) {
            $tabSettings = $model->filter(fn ($setting) => ($setting->tab['slug'] ?? 'default') === $tab['slug']);

            $tabDTO = new TabDTO($tabSettings->toArray(), $tab);

            $transformedSettings = $tabSettings->map(function (Setting $setting) {
                return $this->transformSetting($setting);
            })->toArray();

            $tabDTO->settings = $transformedSettings;
            return $tabDTO;
        })->toArray();
    }


    protected function transformSetting(Setting $setting): array
    {
        $transformed = collect(parent::transform($setting))
            ->tap(static function (&$transformedSetting): void {
                $transformedSetting['hasView'] = !empty($transformedSetting['view']);
            })
        ;

        if ($transformed['hasView'] || $this->isCustomServiceJson($setting['value'])) {
            $transformed->put('value', $this->decodeOrHandleCustomService($setting['value']));
        }

        return $transformed->toArray();
    }

    protected function isCustomServiceJson(mixed $value): bool
    {
        $decoded = json_decode($value ?? '', true);

        return \is_array($decoded) && isset($decoded['customService']);
    }

    protected function decodeOrHandleCustomService(mixed $value): mixed
    {
        $decoded = json_decode($value, true);

        if (!$this->hasCustomService($decoded)) {
            return $this->handleDecodedValue($value, $decoded);
        }

        $service = $this->getCustomServiceInstance($decoded['customService']);

        if (!$service) {
            return $decoded;
        }

        return $service->handle($decoded['customService']['params'] ?? []);
    }

    /**
     * @param mixed $setting
     *
     * @throws \Exception
     */
    protected function addInput(Setting $setting)
    {
        return $this->inputHtmlGenerator->generate($setting);
    }

    protected function addView(Setting $setting): ?string
    {
        return $this->viewFinder->findViewPath($setting);
    }

    private function hasCustomService(?array $decoded): bool
    {
        return isset($decoded['customService']);
    }

    private function getCustomServiceInstance(array $customServiceData): ?CustomServiceInterface
    {
        $className = $customServiceData['className'] ?? null;

        if (!$className || !class_exists($className)) {
            return null;
        }

        $service = App::make($className);

        return $service instanceof CustomServiceInterface ? $service : null;
    }

    private function handleDecodedValue(mixed $value, mixed $decoded): mixed
    {
        return \is_string($value) && \is_array($decoded) ? $decoded : $value;
    }
}
