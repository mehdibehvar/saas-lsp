<?php

namespace App\Core\Platform\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Routing\Controller;
use App\Core\Platform\Entities\Setting;

class ServicesSettingController extends Controller
{
    public function list()
    {
        $notificationSettingKeys = [
            'notification_channels',
            'email_theme_banner',
        ];
        $smsSettingKeys = [
            '_env_sms_provider',
            '_env_sms_api_key',
            '_env_sms_sender',
            '_env_sms_verification_code_pattern_key',
            '_env_sms_verification_code_length'
        ];
        $mailSettingKeys = [
            '_env_mail_provider',
            '_env_mail_host',
            '_env_mail_port',
            '_env_mail_username',
            '_env_mail_password',
            '_env_mail_encryption',
            '_env_mail_from_address',
            '_env_mail_from_name'
        ];
        $videoStreamingSettingKeys = [
            '_env_video_streaming_provider',
            '_env_video_streaming_api_key',
            '_env_video_streaming_enable',
        ];
        $linkShortenerSettingKeys = [
            '_env_link_shortener_provider',
            '_env_link_shortener_api_key',
            'link_shortener_default_domain'
        ];
        $sentrySettingKeys = ['_env_sentry_laravel_dsn'];
        $clientSettingKeys = [
            '_env_client_web_key',
            '_env_client_pwa_key',
            '_env_client_flutter_key',
            '_env_client_ios_key',
            '_env_client_android_key',
            '_env_client_tv_key',
            '_env_client_dev_key'
        ];
        $googleRecaptchaV3SettingKeys = [
            'google_recaptcha_v3_status',
            '_env_google_recaptcha_v3_site_key',
            '_env_google_recaptcha_v3_secret_key'
        ];

        $settings = Setting::query()
            ->where('module', 'platform.services')
            ->whereIn(
                'key',
                array_merge(
                    $notificationSettingKeys,
                    $smsSettingKeys,
                    $mailSettingKeys,
                    $linkShortenerSettingKeys,
                    $sentrySettingKeys,
                    $videoStreamingSettingKeys,
                    $clientSettingKeys,
                    $googleRecaptchaV3SettingKeys
                )
            )
            ->get();

        $notificationSettings = $settings->whereIn('key', $notificationSettingKeys);
        $smsSettings = $settings->whereIn('key', $smsSettingKeys);
        $mailSettings = $settings->whereIn('key', $mailSettingKeys);
        $videoStreamingSettings = $settings->whereIn('key', $videoStreamingSettingKeys);
        $linkShortenerSettings = $settings->whereIn('key', $linkShortenerSettingKeys);
        $sentrySettings = $settings->whereIn('key', $sentrySettingKeys);
        $clientSettings = $settings->whereIn('key', $clientSettingKeys);
        $googleRecaptchaV3Setting = $settings->whereIn('key', $googleRecaptchaV3SettingKeys);
        $module = 'platform.services';

        return WebResponse::view(
            'modules.core.platform.services.list_setting',
            compact(
                'settings',
                'module',
                'notificationSettings',
                'smsSettings',
                'mailSettings',
                'linkShortenerSettings',
                'sentrySettings',
                'videoStreamingSettings',
                'clientSettings',
                'googleRecaptchaV3Setting'
            )
        );
    }

}
