<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    private function getNormalUserPositionSettings(): array
    {
        $settings = [];

        $normalUserPositions = DB::table('hr_positions')
            ->whereIn('id', $this->getNormalUserPositionIds())
            ->get();

        foreach ($normalUserPositions as $normalUserPosition) {
            $settings[] = [
                'key' => 'media_position_mime_types_' . $normalUserPosition->id,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود کاربران عادی و سازمان',
                'value' => $this->getNormalUserMimeTypes(),
            ];
        }

        return $settings;
    }

    public function up(): void
    {
        DB::transaction(function () {
            foreach ($this->getNormalUserPositionSettings() as $setting) {
                DB::table('core_settings')->updateOrInsert(
                    [
                        'module' => $setting['module'],
                        'key' => $setting['key'],
                        'hidden' => $setting['hidden'],
                    ],
                    [
                        'type' => $setting['type']->value,
                        'title' => $setting['title'],
                        'value' => json_encode($setting['value']),
                    ]
                );
            }
        });
    }

    public function down(): void
    {
        DB::transaction(function () {
            foreach ($this->getNormalUserPositionSettings() as $setting) {
                DB::table('core_settings')
                    ->where('key', $setting['key'])
                    ->delete();
            }
        });
    }

    /**
     * @return int[]
     */
    public function getNormalUserPositionIds(): array
    {
        return [
            41, // user
            40, // employee
        ];
    }

    /**
     * @return string[]
     */
    public function getNormalUserMimeTypes(): array
    {
        return [
            // Images
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/bmp',
            'image/gif',
            'image/webp',

            // Video
            'video/mp4',
            'video/x-ms-wmv',
            'video/webm',
            'video/3gpp',
            'video/ogg',
            'video/avi',
            'video/mpeg',
            'video/x-m4v',

            // Files
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/vnd.oasis.opendocument.text',
            'application/vnd.oasis.opendocument.spreadsheet',
            'application/vnd.oasis.opendocument.presentation',

            // Archives
            'application/zip',
            'application/x-rar-compressed',
            'application/x-tar',
            'application/x-7z-compressed',
            'application/x-bzip',
            'application/x-bzip2',
            'application/x-gzip',
            'application/x-lzip',
            'application/x-rar',
            'application/x-tar',
            'application/x-tarz',
            'application/x-tgz',
            'application/x-zip',
        ];
    }
};
