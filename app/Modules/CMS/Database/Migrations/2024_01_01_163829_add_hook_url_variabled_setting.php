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
        $panelUrl = Setting::query()->where('key','client_url')->first()->value;

        Setting::query()->updateOrCreate(['key' => 'hook_url_variabled'], [
            'module' => 'cms',
            'type' => SettingType::Text,
            'payload' => ['is_ltr' => 1],
            'title' => sprintf(
                'آدرس صفحه لندینگ هوک ها بصورت %s (مثال: %s)',
                'variabled',
                'https://your-panel.com/hook/{{slug}}'
            ),
            'value' => sprintf("%s/hook/%s", $panelUrl, '{{slug}}'),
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
