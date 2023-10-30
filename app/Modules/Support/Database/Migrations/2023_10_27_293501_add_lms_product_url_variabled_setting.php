<?php

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Setting::query()->firstOrCreate(['key' => 'support_topic_url_variabled'], [
            'module' => 'support',
            'type' => SettingType::Text,
            'payload' => ['is_ltr' => 1],
            'title' => sprintf(
                'آدرس صفحه تاپیک پشتیبانی بصورت %s (مثال: %s)',
                'variabled',
                'https://your-site.com/topic/{{slug}}'
            ),
            'value' => 'https://7learn.com/topic/{{id}}/{{slug}}',
        ]);
    }

    public function down()
    {
        Setting::query()
            ->where('key', '=', 'support_topic_url_variabled')
            ->delete();
    }
};
