<?php

namespace App\Core\Platform\Database\Seeders;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class MonitoringSettingsSeeder extends Seeder
{
    public function run()
    {
        Cache::forget('settings.all:' . App::getLocale());

//        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_DOMAIN'], [
//            'module' => 'platform.monitoring',
//            'hidden' => 1,
//            'type' => SettingType::Text,
//            'payload' => ['is_ltr' => 1],
//            'title' => 'دامنه تلسکوپ',
//            'value' => config('telescope.domain') ?? config('app.url'),
//        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_PATH'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'آدرس تلسکوپ (path)',
            'value' => config('telescope.path'),
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_DRIVER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Select,
            'payload' => ['is_ltr' => 1],
            'title' => 'درایور تلسکوپ',
            'options' => ['database' => 'database'],
            'value' => 'database',
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_ENABLED'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'فعالسازی تلسکوپ',
            'value' => config('telescope.enabled'),
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_PRUNE_TIME'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Number,
            'title' => 'میزان زمان نگهداری داده به ساعت',
            'value' => 168,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_BATCH_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_BATCH_WATCHER',
            'value' => true,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_CACHE_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_CACHE_WATCHER',
            'value' => false,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_CLIENT_REQUEST_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'CLIENT_REQUEST_WATCHER',
            'value' => false,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_COMMAND_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_COMMAND_WATCHER',
            'value' => true,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_DUMP_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_DUMP_WATCHER',
            'value' => false,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_DUMP_WATCHER_ALWAYS'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_DUMP_WATCHER_ALWAYS',
            'value' => false,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_EVENT_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_EVENT_WATCHER',
            'value' => true,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_EXCEPTION_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_EXCEPTION_WATCHER',
            'value' => true,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_GATE_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_GATE_WATCHER',
            'value' => false,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_JOB_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_JOB_WATCHER',
            'value' => true,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_LOG_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_LOG_WATCHER',
            'value' => true,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_MAIL_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_MAIL_WATCHER',
            'value' => true,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_MODEL_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_MODEL_WATCHER',
            'value' => false,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_NOTIFICATION_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_NOTIFICATION_WATCHER',
            'value' => false,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_QUERY_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_QUERY_WATCHER',
            'value' => false,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_REDIS_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_REDIS_WATCHER',
            'value' => false,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_REQUEST_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_REQUEST_WATCHER',
            'value' => false,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_RESPONSE_SIZE_LIMIT'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Number,
            'title' => 'TELESCOPE_RESPONSE_SIZE_LIMIT',
            'value' => 64,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_SCHEDULE_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_SCHEDULE_WATCHER',
            'value' => true,
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_TELESCOPE_VIEW_WATCHER'], [
            'module' => 'platform.monitoring',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'TELESCOPE_VIEW_WATCHER',
            'value' => false,
        ]);
    }
}
