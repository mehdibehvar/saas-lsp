<?php

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Setting::query()->firstOrCreate(['key' => 'lms_product_url_variabled'], [
            'module' => 'lms',
            'type' => SettingType::Text,
            'payload' => ['is_ltr' => 1],
            'title' => sprintf(
                'آدرس صفحه محصولات آموزشی بصورت %s (مثال: %s)',
                'variabled',
                'https://your-site.com/product/{{slug}}'
            ),
            'value' => 'https://7learn.com/course/{{slug}}',
        ]);
    }

    public function down()
    {
        Setting::query()
            ->where('key', '=', 'lms_product_url_variabled')
            ->delete();
    }
};
