<?php

namespace App\Core\Platform\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Utilities\DotEnvEditor;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\Platform\Entities\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StoreSettingService
{
    protected DotEnvEditor $dotEnv;
    protected array $envSettings = [];
    protected array $updates     = [];

    public function __construct(DotEnvEditor $dotEnv)
    {
        $this->dotEnv = $dotEnv;
    }

    public function storeSettings(Request $request, string $module): void
    {
        $params = $this->fetchSettings($module);

        foreach ($params->pluck('key')->toArray() as $key) {
            if (!$request->has($key)) {
                continue;
            }

            $value = $request->get($key);
            $this->processSetting($key, $value, $params);
        }

        $this->applyUpdates();
        $this->updateEnvSettings();
    }

    private function fetchSettings(string $module)
    {
        return Setting::query()
            ->select(['id', 'key', 'type'])
            ->where('module', '=', $module)
            ->get()
            ->keyBy('key');
    }

    private function processSetting(string $key, $value, $params): void
    {
        if (str_contains($key, '_env_')) {
            $this->processEnvSetting($key, $value);
        }

        $param = $params->get($key);

        if ($param->type->isFile()) {
            $value = $this->handleFileType($key);
        }

        if ($param->type->isJson() || is_array($value)) {
            $value = $this->handleJsonType($value);
        }

        $this->updates[$key] = ['value' => $value];
    }

    private function processEnvSetting(string $key, $value): void
    {
        $data = json_decode($value, true);
        if (\is_array($data) && JSON_ERROR_NONE === json_last_error()) {
            foreach ($data as $jsonKey => $jsonValue) {
                $this->envSettings[str_replace('_env_', '', $jsonKey)] = $jsonValue;
            }
        } else {
            $this->envSettings[str_replace('_env_', '', $key)] = $value;
        }
    }

    private function handleFileType(string $key): ?string
    {
        $media = Setting::query()->where('key', $key)->first()?->media;
        if ($media->first()){
            $transformed_media_data = MediaTransformUtility::transformSingleMedia($media->first());
            return $transformed_media_data['url'];
        }
        return null;
    }

    private function handleJsonType($value): bool | string
    {
        return json_encode(is_string($value) ? json_decode($value, true) : $value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private function applyUpdates(): void
    {
        $caseStatements = [];
        $keys           = array_keys($this->updates);

        foreach ($this->updates as $key => $update) {
            $value        = $update['value'];
            $escapedValue = $this->escapeValue($key, $value);

            $caseStatements[] = "WHEN `key` = '$key' THEN $escapedValue";
        }

        $caseQuery = implode(" ", $caseStatements);

        Setting::query()
            ->whereIn('key', $keys)
            ->update(['value' => DB::raw("(CASE $caseQuery END)")]);
    }
    private function escapeValue(string $key, mixed $value): string
    {
        $escapedValue = addslashes($value);
        return "'$escapedValue'";
    }

    private function updateEnvSettings(): void
    {
        $this->dotEnv->write($this->envSettings);
    }
}
