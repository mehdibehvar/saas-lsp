<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;


return new class extends Migration {
   private function getLinkShortenerSettings(): array
   {
       return [
           [
               'key' => '_env_link_shortener_provider',
               'module' => 'platform.services',
               'hidden' => 1,
               'type' => SettingType::Select,
               'title' => 'سرویس دهنده کوتاه کننده لینک',
               'options' => [
                   'zaya' => 'زایا',
               ],
               'value' => 'zaya',
               'payload' => null,
           ],
           [
               'key' => '_env_link_shortener_api_key',
               'module' => 'platform.services',
               'hidden' => 1,
               'type' => SettingType::Text,
               'title' => 'کلید api کوتاه کننده لینک',
               'value' => null,
               'payload' => [
                   'is_ltr' => 1,
               ],
           ],
           [
               'key' => 'link_shortener_default_domain',
               'module' => 'platform.services',
               'hidden' => 1,
               'type' => SettingType::Select,
               'title' => 'دامنه پیشفرض',
               'options' => [],
               'value' => null,
               'payload' => [
                   'is_ltr' => 1,
               ],
           ],
       ];
   }

    public function up(): void
    {
        DB::transaction(function () {
            foreach ($this->getLinkShortenerSettings() as $setting) {

                $exists = DB::table('core_settings')
                    ->where('key', $setting['key'])
                    ->exists();

                if (!$exists) {
                    DB::table('core_settings')->insert([
                        'key' => $setting['key'],
                        'module' => $setting['module'],
                        'hidden' => $setting['hidden'],
                        'type' => $setting['type']->value,
                        'title' => $setting['title'],
                        'options' => isset($setting['options']) ? json_encode($setting['options']) : null,
                        'value' => $setting['value'],
                        'payload' => isset($setting['payload']) ? json_encode($setting['payload']) : null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        DB::transaction(function () {
            foreach ($this->getLinkShortenerSettings() as $setting) {
                DB::table('core_settings')
                    ->where('key', $setting['key'])
                    ->delete();
            }
        });
    }
};
