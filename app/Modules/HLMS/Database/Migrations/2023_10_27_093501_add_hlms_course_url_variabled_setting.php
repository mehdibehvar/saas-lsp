<?php

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Setting::query()->firstOrCreate(['key' => 'hlms_course_url_variabled'], [
            'module' => 'hlms',
            'type' => SettingType::Text,
            'payload' => ['is_ltr' => 1],
            'title' => sprintf(
                'آدرس صفحه محصولات آموزشی HLMS بصورت %s (مثال: %s)',
                'variabled',
                'https://your-site.com/course/{{slug}}'
            ),
            'value' => 'https://7learn.com/hlms/{{slug}}',
        ]);
    }

    public function down()
    {
        Setting::query()
            ->where('key', '=', 'hlms_course_url_variabled')
            ->delete();
    }
};
