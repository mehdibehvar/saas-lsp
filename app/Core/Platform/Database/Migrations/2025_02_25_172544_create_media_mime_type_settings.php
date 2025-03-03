<?php

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MimeTypeEnum;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;



return new class extends Migration {

    private function getMediaMimeTypeSettings(): array
    {
        list(
            $imageMimeTypes,
            $videoMimeTypes,
            $audioMimeTypes,
            $documentMimeTypes,
            $archiveMimeTypes
            ) = $this->extractedTypes();

        return [
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::IMAGES->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود عکس ها',
                'value' => $imageMimeTypes,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::IMAGE->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود عکس',
                'value' => $imageMimeTypes,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::DESKTOP_IMAGE->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود عکس دسکتاپ',
                'value' => $imageMimeTypes,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::MOBILE_IMAGE->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود عکس موبایل',
                'value' => $imageMimeTypes,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::ICON->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود آیکون',
                'value' => $imageMimeTypes,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::ICON_MULTIPLE_COLOR->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود آیکون چند رنگ',
                'value' => $imageMimeTypes,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::AVATAR->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود آواتار',
                'value' => $imageMimeTypes,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::BANNER->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود بنر',
                'value' => $imageMimeTypes,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::LOGO->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود لوگو',
                'value' => $imageMimeTypes,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::VIDEOS->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود ویدیو',
                'value' => $videoMimeTypes,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::VIDEO->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود ویدیو',
                'value' => $videoMimeTypes,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::GALLERY->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود گالری (عکس و ویدئو)',
                'value' => array_merge($imageMimeTypes, $videoMimeTypes),
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::AUDIOS->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود صدا ها',
                'value' => $audioMimeTypes,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::AUDIO->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود صدا',
                'value' => $audioMimeTypes,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::DOCUMENTS->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود داکیومنت',
                'value' => $documentMimeTypes,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::DOCUMENT->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود تک داکیومنت',
                'value' => $documentMimeTypes,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::ATTACHMENT->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود تک پیوست',
                'value' => array_merge($archiveMimeTypes, $this->getAttachmentMimeTypes()),
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::ATTACHMENTS->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود پیوست ها',
                'value' => array_merge($archiveMimeTypes, $this->getAttachmentMimeTypes()),
                'payload' => null,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::ARCHIVES->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود فایل فشرده',
                'value' => $archiveMimeTypes,
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::MEDIA->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود مدیا',
                'value' => array_merge($audioMimeTypes, $videoMimeTypes),
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::SUPPORT->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود مدیا',
                'value' => $this->getSupportMimeTypes($archiveMimeTypes, $videoMimeTypes),
            ],
            [
                'key' => 'media_collection_mime_types_' . MediaCollectionEnum::CKEDITOR->value,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای ckeditor',
                'value' => array_merge($imageMimeTypes, $videoMimeTypes, $audioMimeTypes),
            ],
        ];
    }

    public function up(): void
    {
        foreach ($this->getMediaMimeTypeSettings() as $setting) {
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
                    'value' => json_encode($setting['value']),
                    'payload' =>
                        isset($setting['payload'])
                        ? json_encode($setting['payload'])
                        : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        foreach ($this->getMediaMimeTypeSettings() as $setting) {
            DB::table('core_settings')
                ->where([
                    ['key', $setting['key']],
                    ['module', $setting['module']],
                    ['hidden', $setting['hidden']]
                ])
                ->delete();
        }
    }

    /**
     * @return array
     */
    public function getAttachmentMimeTypes(): array
    {
        return [
            // Document Formats
            MimeTypeEnum::DOCUMENT_WORD,
            MimeTypeEnum::DOCUMENT_WORDX,
            MimeTypeEnum::DOCUMENT_POWERPOINT,
            MimeTypeEnum::DOCUMENT_POWERPOINTX,
            MimeTypeEnum::DOCUMENT_POWERPOINT_SLIDESHOW,
            MimeTypeEnum::DOCUMENT_TEXT_PLAIN,
            MimeTypeEnum::DOCUMENT_X_SUBRIP,
            MimeTypeEnum::DOCUMENT_PDF,
            MimeTypeEnum::DOCUMENT_EXCEL,
            MimeTypeEnum::DOCUMENT_EXCELX,
            MimeTypeEnum::DOCUMENT_CSV,

            // Audio Formats
            MimeTypeEnum::AUDIO_OGG,

            // Image Formats
            MimeTypeEnum::IMAGE_JPEG,
            MimeTypeEnum::IMAGE_GIF,
            MimeTypeEnum::IMAGE_PNG,
            MimeTypeEnum::IMAGE_WEBP,
            MimeTypeEnum::IMAGE_SVG_XML,
        ];
    }

    /**
     * @param array $archiveMimeTypes
     * @param array $videoMimeTypes
     * @return MimeTypeEnum[]|array
     */
    public function getSupportMimeTypes(array $archiveMimeTypes, array $videoMimeTypes): array
    {
        return array_merge($archiveMimeTypes, $videoMimeTypes, [
            MimeTypeEnum::IMAGE_JPEG,
            MimeTypeEnum::IMAGE_JPG,
            MimeTypeEnum::IMAGE_PNG,
            MimeTypeEnum::IMAGE_BMP,
            MimeTypeEnum::IMAGE_TIFF,
            MimeTypeEnum::IMAGE_TIF,
            MimeTypeEnum::IMAGE_GIF,
            MimeTypeEnum::IMAGE_WEBP,
            MimeTypeEnum::DOCUMENT_PDF,
        ]);
    }

    /**
     * @return array
     */
    public function extractedTypes(): array
    {
        $imageMimeTypes = MimeTypeEnum::getByCategory('image');
        $videoMimeTypes = MimeTypeEnum::getByCategory('video');
        $audioMimeTypes = MimeTypeEnum::getByCategory('audio');
        $documentMimeTypes = MimeTypeEnum::getByCategory('document');
        $archiveMimeTypes = MimeTypeEnum::getByCategory('archive');
        return array($imageMimeTypes, $videoMimeTypes, $audioMimeTypes, $documentMimeTypes, $archiveMimeTypes);
    }
};
