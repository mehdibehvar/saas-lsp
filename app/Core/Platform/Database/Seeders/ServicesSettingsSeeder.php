<?php

namespace App\Core\Platform\Database\Seeders;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ServicesSettingsSeeder extends Seeder
{
    public function run()
    {
        Cache::forget('settings.all:' . App::getLocale());

        $this->seedSMS();
        $this->seedMail();
        $this->seedSentry();
        $this->seedLinkShortener();
        $this->seedVideoStreaming();
        $this->seedClientKeys();
        $this->seedGoogleRecaptcha();
        $this->seedCollectionMediaMimeTypeSettings();
        $this->seedCollectionMediaFileSizeSettings();
        $this->seedPositionMediaSettings();
    }

    public function seedSMS(): void
    {
        Setting::query()->firstOrCreate(['key' => '_env_sms_provider'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'type' => SettingType::Select,
            'title' => 'سرویس دهنده پیامک',
            'options' => ['kavenegar' => 'کاوه نگار', 'sms.ir' => 'sms.ir', 'mediana' => 'مدیانا'],
            'value' => 'kavenegar',
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_sms_api_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید api پیامک',
            'value' => null,
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_sms_sender'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'شماره ارسال کننده',
            'value' => null,
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_sms_verification_code_pattern_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید الگوی اعتبارسنجی پیامک',
            'value' => null,
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_sms_verification_code_length'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Number,
            'title' => 'کد اعتبارسنجی چند رقمی باشد؟',
            'value' => 4,
        ]);
    }

    public function seedMail(): void
    {
        Setting::query()->firstOrCreate(['key' => '_env_mail_provider'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Select,
            'title' => 'سرویس دهنده ایمیل',
            'options' => ['sendinblue' => 'sendinblue', 'smtp2go' => 'smtp2go'],
            'value' => 'sendinblue',
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_mail_host'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'هاست mail',
            'value' => config('mail.mailers.smtp.host'),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_mail_port'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'پورت ایمیل',
            'value' => config('mail.mailers.smtp.port'),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_mail_username'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'نام کاربری سرویس ایمیل',
            'value' => config('mail.mailers.smtp.username'),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_mail_password'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'پسورد سرویس ایمیل',
            'value' => config('mail.mailers.smtp.password'),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_mail_encryption'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'رمزنگاری ایمیل',
            'value' => config('mail.mailers.smtp.encryption'),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_mail_from_address'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'آدرس ایمیل ارسالی',
            'value' => config('mail.mailers.from.address'),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_mail_from_name'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'نام ایمیل ارسالی',
            'value' => config('app.name'),
        ]);
    }

    public function seedSentry(): void
    {
        Setting::query()->firstOrCreate(['key' => '_env_sentry_laravel_dsn'], [
            'module' => 'platform.services',

            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید sentry',
            'value' => config('sentry.dsn'),
        ]);
    }

    public function seedLinkShortener(): void
    {
        Setting::query()->firstOrCreate(['key' => '_env_link_shortener_provider'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'type' => SettingType::Select,
            'title' => 'سرویس دهنده کوتاه کننده لینک',
            'options' => ['zaya' => 'زایا'],
            'value' => 'zaya',
        ]);

        Setting::query()->firstOrCreate(['key' => '_env_link_shortener_api_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید api کوتاه کننده لینک',
            'value' => null,
        ]);

        Setting::query()->where('key', '=', '_env_link_shortener_default_short_domain')->delete();
        Setting::query()->firstOrCreate(['key' => 'link_shortener_default_domain'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'title' => 'دامنه پیشفرض',
            'type' => SettingType::Select,
            'options' => [],
            'value' => null,
        ]);
    }

    public function seedVideoStreaming(): void
    {
        Setting::query()->firstOrCreate(['key' => '_env_video_streaming_provider'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'type' => SettingType::Select,
            'title' => 'سرویس دهنده استریم ویدیو',
            'options' => ['kavimo' => 'کاویمو', 'arvan' => 'ابر آروان'],
            'value' => 'kavimo',
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_video_streaming_api_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید api سرویس دهنده ویدیو',
            'value' => null,
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_video_streaming_enable'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Radio,
            'title' => 'سرویس دهنده استریم ویدیو فعال باشد؟',
            'options' => [
                'خیر',
                'بله',
            ],
            'value' => 0,
        ]);
    }

    public function seedClientKeys(): void
    {
        $clientWebKey = Setting::query()->firstOrCreate(['key' => '_env_client_web_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Json,
            'title' => 'کلید کلاینت وب',
            'value' => json_encode([
                '_env_client_web_key' => Str::random(32),
                '_env_client_web_domain' => 'example.com'
            ]),
        ]);

        $clientPWAKey = Setting::query()->firstOrCreate(['key' => '_env_client_pwa_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Json,
            'title' => 'کلید کلاینت pwa',
            'value' => json_encode([
                '_env_client_pwa_key' => Str::random(32),
                '_env_client_pwa_domain' => 'example.com'
            ]),
        ]);

        $clientFlutterKey = Setting::query()->firstOrCreate(['key' => '_env_client_flutter_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Json,
            'title' => 'کلید کلاینت فلاتر',
            'value' => json_encode([
                '_env_client_flutter_key' => Str::random(32),
                '_env_client_flutter_domain' => 'example.com'
            ]),
        ]);

        $clientIOSKey = Setting::query()->firstOrCreate(['key' => '_env_client_ios_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Json,
            'title' => 'کلید کلاینت ios',
            'value' => json_encode([
                '_env_client_ios_key' => Str::random(32),
                '_env_client_ios_domain' => 'example.com'
            ]),
        ]);

        $clientAndroid = Setting::query()->firstOrCreate(['key' => '_env_client_android_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Json,
            'title' => 'کلید کلاینت اندروید',
            'value' => json_encode([
                '_env_client_android_key' => Str::random(32),
                '_env_client_android_domain' => 'example.com'
            ]),
        ]);

        $clientTvKey = Setting::query()->firstOrCreate(['key' => '_env_client_tv_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Json,
            'title' => 'کلید کلاینت تلوزیون',
            'value' => json_encode([
                '_env_client_tv_key' => Str::random(32),
                '_env_client_tv_domain' => 'example.com'
            ]),
        ]);

        $clientDevKey = Setting::query()->firstOrCreate(['key' => '_env_client_dev_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Json,
            'title' => 'کلید کلاینت تیم توسعه',
            'value' => json_encode([
                '_env_client_dev_key' => Str::random(32),
                '_env_client_dev_domain' => 'example.com'
            ]),
        ]);

        Cache::forever('client_keys', [
            'web' => config('clients.client_web_key'),
            'pwa' => config('clients.client_pwa_key'),
            'flutter' => config('clients.client_flutter_key'),
            'ios' => config('clients.client_ios_key'),
            'android' => config('clients.client_android_key'),
            'tv' => config('clients.client_tv_key'),
            'dev' => config('clients.client_dev_key'),
        ]);
    }

    public function seedGoogleRecaptcha(): void
    {
        Setting::query()->firstOrCreate(['key' => 'google_recaptcha_v3_status'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'وضعیت گوگل ریکپچا ورژن ۳',
            'options' => [true, false],
            'value' => false,
        ]);
        Setting::query()->whereIn('key', ['google_recaptcha_v3_site_key', 'google_recaptcha_v3_secret_key'])->delete();
        Setting::query()->firstOrCreate(['key' => '_env_google_recaptcha_v3_site_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'site key گوگل ریکپچا ورژن ۳',
            'value' => null,
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_google_recaptcha_v3_secret_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'secret key گوگل ریکپچا ورژن ۳',
            'value' => null,
        ]);
    }

    public function seedCollectionMediaMimeTypeSettings(): void
    {
        Cache::forget('media.collection.mime_types');

        $imageMimeTypes = [
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/bmp',
            'image/tiff',
            'image/tif',
            'image/gif',
            'image/svg+xml',
            'image/svg',
            'image/webp',
        ];

        $videoMimeTypes = [
            'video/mp4',
            'video/quicktime',
            'video/x-msvideo',
            'video/x-ms-wmv',
            'video/x-flv',
            'video/webm',
            'video/3gpp',
            'video/3gpp2',
            'video/ogg',
            'video/avi',
            'video/mpeg',
            'video/x-matroska',
            'video/x-ms-asf',
            'video/x-m4v'
        ];

        $audioMimeTypes = [
            'audio/mpeg',
            'audio/mp3',
            'audio/wav',
            'audio/x-wav',
            'audio/x-pn-wav',
            'audio/ogg',
            'audio/x-aac',
            'audio/x-m4a',
            'audio/x-ms-wma',
            'audio/x-ms-wax',
            'audio/x-ms-wmv',
            'audio/x-ms-wvx',
            'audio/x-ms-asx',
            'audio/x-ms-asf',
        ];

        $documentMimeTypes = [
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
        ];

        $attachmentMimeTypes = [
            // Document Formats
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.slideshow',
            'text/plain',
            'application/x-subrip',
            'application/pdf',

            // Audio Formats
            'audio/ogg',

            // Image Formats
            'image/jpeg',
            'image/jpeg',
            'image/gif',
            'image/png',
            'image/webp',
            'image/svg+xml',

            // Spreadsheet Formats
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/csv',
        ];

        $archiveMimeTypes = [
            'application/zip',
            'application/rar',
            'application/x-zip-compressed',
            'application/x-rar-compressed',
            'application/x-tar',
            'application/x-7z-compressed',
            'application/x-bzip',
            'application/x-bzip2',
            'application/x-gzip',
            'application/x-lzip',
            'application/x-lzma',
            'application/x-lzop',
            'application/x-xz',
            'application/x-compress',
            'application/x-ace',
            'application/x-arc',
            'application/x-arj',
            'application/x-b1',
            'application/x-bat',
            'application/x-bzip',
            'application/x-bzip2',
            'application/x-cfs-compressed',
            'application/x-dar',
            'application/x-dgc-compressed',
            'application/x-gca-compressed',
            'application/x-lzh',
            'application/x-lzx',
            'application/x-rar',
            'application/x-stuffit',
            'application/x-stuffitx',
            'application/x-tar',
            'application/x-tarz',
            'application/x-tgz',
            'application/x-zip',
            'application/x-zoo',
        ];

        $supportMimeTypes = array_merge($archiveMimeTypes, $videoMimeTypes, [
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/bmp',
            'image/tiff',
            'image/tif',
            'image/gif',
            'image/webp',
            'application/pdf',
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::IMAGES->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود عکس ها',
            'value' => json_encode($imageMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::IMAGE->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود عکس',
            'value' => json_encode($imageMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::DESKTOP_IMAGE->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود عکس دسکتاپ',
            'value' => json_encode($imageMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::MOBILE_IMAGE->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود عکس موبایل',
            'value' => json_encode($imageMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::ICON->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود آیکون',
            'value' => json_encode($imageMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::ICON_MULTIPLE_COLOR->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود آیکون چند رنگ',
            'value' => json_encode($imageMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::AVATAR->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود آواتار',
            'value' => json_encode($imageMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::BANNER->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود بنر',
            'value' => json_encode($imageMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::LOGO->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود لوگو',
            'value' => json_encode($imageMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::VIDEOS->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود ویدیو',
            'value' => json_encode($videoMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::VIDEO->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود ویدیو',
            'value' => json_encode($videoMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::GALLERY->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود گالری (عکس و ویدئو)',
            'value' => json_encode(array_merge($imageMimeTypes, $videoMimeTypes)),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::AUDIOS->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود صدا ها',
            'value' => json_encode($audioMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::AUDIO->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود صدا',
            'value' => json_encode($audioMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::DOCUMENTS->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود داکیومنت',
            'value' => json_encode($documentMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::DOCUMENT->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود تک داکیومنت',
            'value' => json_encode($documentMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::ATTACHMENT->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود تک پیوست',
            'value' => json_encode(array_merge($archiveMimeTypes, $attachmentMimeTypes)),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::ATTACHMENTS->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود پیوست ها',
            'value' => json_encode(array_merge($archiveMimeTypes, $attachmentMimeTypes)),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::ARCHIVES->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود فایل فشرده',
            'value' => json_encode($archiveMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::MEDIA->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود مدیا',
            'value' => json_encode(array_merge($audioMimeTypes, $videoMimeTypes)),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::SUPPORT->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای آپلود مدیا',
            'value' => json_encode($supportMimeTypes),
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_mime_types_' . MediaCollectionEnum::CKEDITOR->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Json,
            'title' => 'نوع فایل های مجاز برای ckeditor',
            'value' => json_encode(array_merge($imageMimeTypes, $videoMimeTypes, $audioMimeTypes)),
        ]);
    }

    public function seedCollectionMediaFileSizeSettings(): void
    {
        Cache::forget('media.collection.file_size');

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_file_size_' . MediaCollectionEnum::IMAGE->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Number,
            'title' => 'بیشترین حد مجاز سایز برای آپلود عکس اصلی',
            'value' => 1 * 1000 * 1024, // Byte
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_file_size_' . MediaCollectionEnum::ICON->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Number,
            'title' => 'بیشترین حد مجاز سایز برای آپلود آیکون',
            'value' => 1 * 1000 * 1024, // Byte
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_file_size_' . MediaCollectionEnum::ICON_MULTIPLE_COLOR->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Number,
            'title' => 'بیشترین حد مجاز سایز برای آپلود آیکون چند رنگ',
            'value' => 1 * 1000 * 1024, // Byte
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_file_size_' . MediaCollectionEnum::AVATAR->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Number,
            'title' => 'بیشترین حد مجاز سایز برای آپلود آواتار',
            'value' => 1 * 1000 * 1024, // Byte
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_file_size_' . MediaCollectionEnum::BANNER->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Number,
            'title' => 'بیشترین حد مجاز سایز برای آپلود بنر',
            'value' => 1 * 1000 * 1024, // Byte
        ]);

        Setting::query()->firstOrCreate([
            'key' => 'media_collection_file_size_' . MediaCollectionEnum::LOGO->value,
            'module' => 'media',
            'hidden' => 1,
        ], [
            'type' => SettingType::Number,
            'title' => 'بیشترین حد مجاز سایز برای آپلود لوگو',
            'value' => 1 * 1000 * 1024, // Byte
        ]);
    }

    public function seedPositionMediaSettings(): void
    {
        Cache::forget('media.collection.mime_types');

        $managerMimeTypes = ['*'];
        $employeeMimeTypes = [

            //Images
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/bmp',
            'image/gif',
            'image/webp',

            //Video
            'video/mp4',
            'video/x-ms-wmv',
            'video/webm',
            'video/3gpp',
            'video/ogg',
            'video/avi',
            'video/mpeg',
            'video/x-m4v',

            //Audio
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

            //Files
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

            //Archives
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

        $normalMimeTypes = [
            //Images
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/bmp',
            'image/gif',
            'image/webp',

            //Video
            'video/mp4',
            'video/x-ms-wmv',
            'video/webm',
            'video/3gpp',
            'video/ogg',
            'video/avi',
            'video/mpeg',
            'video/x-m4v',

            //Files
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


            //Archives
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

        Position::query()
            ->whereIn('id', [
                45, //user_manager
                44, //dev_team_lead
                42, //platform_owner
                35, //pr_manager
                33, //hr_manager
                31, //okb_manager
                29, //financial_manager
                27, //crm_manager
                23, //sales_manager
                20, //marketing_manager
                17, //hlms_educational_manager
                14, //educational_manager
                13, //support_manager
                12, //supportـmanager
                7, //seo_manager
                3, //content_manager
                2, //system_admin
                1, //manager
            ])->each(function (Position $position) use ($managerMimeTypes) {
                Setting::query()->updateOrCreate([
                    'module' => 'media',
                    'key' => 'media_position_mime_types_' . $position->id,
                    'hidden' => 1,
                ], [
                    'type' => SettingType::Json,
                    'title' => 'نوع فایل های مجاز برای آپلود مدیران',
                    'value' => json_encode($managerMimeTypes)
                ]);
            });

        Position::query()
            ->whereIn('id', [
                43, //developer
                39, //slanderer
                38, //task_manager
                37, //business_process_manager
                36, //pr_expert
                34, //hr_expert
                32, //okb_editor
                30, //accountant
                28, //crm_expert
                26, //social_media_expert
                25, //site_page_editor
                24, //copywriter
                22, //sales_expert
                21, //marketing_expert
                19, //hlms_webmaster
                18, //hlms_coach
                16, //talent_acquisition_expert
                15, //qc_expert
                11, //lms_expert
                10, //senior_lms_support
                9, //teacher
                8, //seo_expert
                6, //graphic_expert
                5, //content_editor
                4, //content_writer
            ])->each(function (Position $position) use ($employeeMimeTypes) {
                Setting::query()->updateOrCreate([
                    'module' => 'media',
                    'key' => 'media_position_mime_types_' . $position->id,
                    'hidden' => 1,
                ], [
                    'type' => SettingType::Json,
                    'title' => 'نوع فایل های مجاز برای آپلود کارمندان',
                    'value' => json_encode($employeeMimeTypes)
                ]);
            });

        Position::query()
            ->whereIn('id', [
                41, //user
                40, //employee
            ])->each(function (Position $position) use ($normalMimeTypes) {
                Setting::query()->updateOrCreate([
                    'module' => 'media',
                    'key' => 'media_position_mime_types_' . $position->id,
                    'hidden' => 1,
                ], [
                    'type' => SettingType::Json,
                    'title' => 'نوع فایل های مجاز برای آپلود کاربران عادی و سازمان',
                    'value' => json_encode($normalMimeTypes)
                ]);
            });
    }
}
