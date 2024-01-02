<?php

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Setting::query()->updateOrCreate(['key' => 'hook_url_variabled'], [
            'module' => 'cms',
            'type' => SettingType::Text,
            'payload' => ['is_ltr' => 1],
            'title' => sprintf(
                'آدرس صفحه لندینگ هوک ها بصورت %s (مثال: %s)',
                'variabled',
                'https://your-site.com/{{slug}}'
            ),
            'value' => 'https://7learn.com/{{slug}}',
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Setting::query()
            ->where('key', '=', 'hook_url_variabled')
            ->delete();
    }
};
