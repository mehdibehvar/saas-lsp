<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    private function getEmployeePositionSettings(): array
    {
        $settings = [];

        $employeePositions = DB::table('hr_positions')
            ->whereIn('id', $this->getEmployeePositionIds())
            ->get();

        foreach ($employeePositions as $employeePosition) {
            $settings[] = [
                'key' => 'media_position_mime_types_' . $employeePosition->id,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود کارمندان',
                'value' => $this->getEmployeeMimeTypes(),
            ];
        }

        return $settings;
    }

    public function up(): void
    {
        DB::transaction(function () {
            foreach ($this->getEmployeePositionSettings() as $setting) {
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
            foreach ($this->getEmployeePositionSettings() as $setting) {
                DB::table('core_settings')
                    ->where('key', $setting['key'])
                    ->delete();
            }
        });
    }

    public function getEmployeePositionIds(): array
    {
        return [
            43, // developer
            39, // slanderer
            38, // task_manager
            37, // business_process_manager
            36, // pr_expert
            34, // hr_expert
            32, // okb_editor
            30, // accountant
            28, // crm_expert
            26, // social_media_expert
            25, // site_page_editor
            24, // copywriter
            22, // sales_expert
            21, // marketing_expert
            19, // hlms_webmaster
            18, // hlms_coach
            16, // talent_acquisition_expert
            15, // qc_expert
            11, // lms_expert
            10, // senior_lms_support
            9,  // teacher
            8,  // seo_expert
            6,  // graphic_expert
            5,  // content_editor
            4,  // content_writer
        ];
    }

    /**
     * @return string[]
     */
    public function getEmployeeMimeTypes(): array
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

            // Audio
            'audio/mpeg',
            'audio/mp3',
            'audio/wav',
            'audio/x-wav',
            'audio/x-pn-wav',
            'audio/ogg',
            'audio/x-aac',
            'audio/x-m4a',
            'audio/x-ms-wma',
            'audio/x-ms-wmv',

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
            'application/vnd.oasis.opendocument.graphics',
            'application/vnd.oasis.opendocument.chart',
            'application/vnd.oasis.opendocument.formula',
            'application/vnd.oasis.opendocument.image',
            'application/vnd.oasis.opendocument.text-master',
            'application/vnd.oasis.opendocument.text-web',
            'application/vnd.oasis.opendocument.text-template',
            'application/vnd.oasis.opendocument.spreadsheet-template',
            'application/vnd.oasis.opendocument.presentation-template',
            'application/vnd.oasis.opendocument.graphics-template',
            'application/vnd.oasis.opendocument.chart-template',
            'application/vnd.oasis.opendocument.formula-template',
            'application/vnd.oasis.opendocument.image-template',
            'application/vnd.oasis.opendocument.text-master-template',
            'application/vnd.oasis.opendocument.text-web-template',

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
