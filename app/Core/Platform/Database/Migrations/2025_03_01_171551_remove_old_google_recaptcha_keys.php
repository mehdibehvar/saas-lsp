<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
return new class extends Migration {

    private function getKeysToDelete(): array
    {
        return [
            'google_recaptcha_v3_site_key',
            'google_recaptcha_v3_secret_key',
        ];
    }

    private function getOldKeysData(): array
    {
        return [
            [
                'key' => 'google_recaptcha_v3_site_key',
                'module' => 'platform.services',
                'hidden' => 1,
                'type' => SettingType::Text,
                'title' => 'site key گوگل ریکپچا ورژن ۳ (قدیمی)',
                'value' => null,
                'options' => null,
                'payload' => null,
            ],
            [
                'key' => 'google_recaptcha_v3_secret_key',
                'module' => 'platform.services',
                'hidden' => 1,
                'type' => SettingType::Text,
                'title' => 'secret key گوگل ریکپچا ورژن ۳ (قدیمی)',
                'value' => null,
                'options' => null,
                'payload' => null,
            ],
        ];
    }
    public function up(): void
    {
       DB::transaction(function () {
           DB::table('core_settings')
               ->whereIn('key', $this->getKeysToDelete())
               ->delete();
       });
    }

    public function down(): void
    {
       DB::transaction(function () {
           foreach ($this->getOldKeysData() as $keyData) {
               $exists = DB::table('core_settings')
                   ->where('key', $keyData['key'])
                   ->exists();

               if (!$exists) {
                   DB::table('core_settings')->insert([
                       'key' => $keyData['key'],
                       'module' => $keyData['module'],
                       'hidden' => $keyData['hidden'],
                       'type' => $keyData['type'],
                       'title' => $keyData['title'],
                       'options' => $keyData['options'],
                       'value' => $keyData['value'],
                       'payload' => $keyData['payload'],
                       'created_at' => now(),
                       'updated_at' => now(),
                   ]);
               }
           }
       });
    }
};
