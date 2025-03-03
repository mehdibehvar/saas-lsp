<?php

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;


return new class extends Migration {
    private function getMediaFileSizeSettings(): array
    {
        return [
            [
                'key' => 'media_collection_file_size_' . MediaCollectionEnum::IMAGE->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Number,
                'title' => 'بیشترین حد مجاز سایز برای آپلود عکس اصلی',
                'value' => $this->getDefaultSize(),
            ],
            [
                'key' => 'media_collection_file_size_' . MediaCollectionEnum::ICON->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Number,
                'title' => 'بیشترین حد مجاز سایز برای آپلود آیکون',
                'value' => $this->getDefaultSize(),
            ],
            [
                'key' => 'media_collection_file_size_' . MediaCollectionEnum::ICON_MULTIPLE_COLOR->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Number,
                'title' => 'بیشترین حد مجاز سایز برای آپلود آیکون چند رنگ',
                'value' => $this->getDefaultSize(),
            ],
            [
                'key' => 'media_collection_file_size_' . MediaCollectionEnum::AVATAR->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Number,
                'title' => 'بیشترین حد مجاز سایز برای آپلود آواتار',
                'value' => $this->getDefaultSize(),
            ],
            [
                'key' => 'media_collection_file_size_' . MediaCollectionEnum::BANNER->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Number,
                'title' => 'بیشترین حد مجاز سایز برای آپلود بنر',
                'value' => $this->getDefaultSize(),
            ],
            [
                'key' => 'media_collection_file_size_' . MediaCollectionEnum::LOGO->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Number,
                'title' => 'بیشترین حد مجاز سایز برای آپلود لوگو',
                'value' => $this->getDefaultSize(),
            ],
        ];
    }

    public function up(): void
    {
       DB::transaction(function () {
           foreach ($this->getMediaFileSizeSettings() as $setting) {
               $exists = DB::table('core_settings')
                   ->where([
                       ['key', $setting['key']],
                       ['module', $setting['module']],
                       ['hidden', $setting['hidden']]
                   ])
                   ->exists();

               if (!$exists) {
                   DB::table('core_settings')->insert([
                       'key' => $setting['key'],
                       'module' => $setting['module'],
                       'hidden' => $setting['hidden'],
                       'type' => $setting['type']->value,
                       'title' => $setting['title'],
                       'options' => null,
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
          foreach ($this->getMediaFileSizeSettings() as $setting) {
              DB::table('core_settings')
                  ->where([
                      ['key', $setting['key']],
                      ['module', $setting['module']],
                      ['hidden', $setting['hidden']]
                  ])
                  ->delete();
          }
      });
    }

    /**
     * @return int
     */
    public function getDefaultSize(): int
    {
        return 1 * 1000 * 1024;
    }
};
