<?php

namespace App\Core\Platform\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\DotEnvEditor;
use App\Core\Platform\Entities\Platform;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Enums\SettingType;
use App\Core\Platform\Validators\CreateSettingValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Core\Platform\Entities\Setting;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ServicesSettingController extends Controller
{
    public function list(Request $request)
    {
        $settings = Setting::query()
            ->where('module', 'platform')
            ->whereIn('key', [
                'sms_provider', 'sms_api_key', 'sms_sender', 'sms_verification_code_pattern_key', 'sms_verification_code_length',
                'mail_provider', 'mail_host', 'mail_port', 'mail_username', 'mail_password', 'mail_encryption', 'mail_from_address', 'mail_from_name',
                'link_shortener_provider', 'link_shortener_api_key', 'link_shortener_default_short_domain',
                'sentry_dsn',
            ])
            ->get();

        $smsSettings = $settings->whereIn('key', ['sms_provider', 'sms_api_key', 'sms_sender', 'sms_verification_code_pattern_key', 'sms_verification_code_length']);
        $mailSettings = $settings->whereIn('key', ['mail_provider', 'mail_host', 'mail_port', 'mail_username', 'mail_password', 'mail_encryption', 'mail_from_address', 'mail_from_name']);
        $linkShortenerSettings = $settings->whereIn('key', ['link_shortener_provider', 'link_shortener_api_key', 'link_shortener_default_short_domain']);
        $sentrySettings = $settings->whereIn('key', ['sentry_dsn']);
        $module = 'platform';
        return WebResponse::view(
            'modules.core.platform.services.list_setting',
            compact('settings', 'module', 'smsSettings', 'mailSettings', 'linkShortenerSettings', 'sentrySettings')
        );
    }

}
