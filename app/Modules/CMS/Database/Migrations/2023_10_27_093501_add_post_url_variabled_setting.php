<?php

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Setting::query()->updateOrCreate(['key' => 'post_url_variabled'], [
            'module' => 'cms',
            'type' => SettingType::Text,
            'payload' => ['is_ltr' => 1],
            'title' => sprintf(
                'آدرس صفحه پست ها بصورت %s (مثال: %s)',
                'variabled',
                'https://your-site.com/blog/{{slug}}'
            ),
            'value' => 'https://7learn.com/blog/{{slug}}',
        ]);
    }

    public function down()
    {
        Setting::query()
            ->where('key', '=', 'post_url_variabled')
            ->delete();
    }
};
