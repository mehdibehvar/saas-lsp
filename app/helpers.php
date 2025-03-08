<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use App\Core\Access\Enums\RoleLevel;
use App\Core\Access\Services\AccessControl;
use App\Core\Access\Services\MenuService;
use App\Core\General\Services\Jwt\Jwt;
use App\Core\General\Services\KeyValueStandard\KeyValueHelper;
use App\Core\General\Services\Shortcode\DoShortcode;
use App\Core\General\Utilities\ByteConverter;
use App\Core\General\Utilities\CookieDomainProvider;
use App\Core\General\Utilities\CustomValidator;
use App\Core\General\Utilities\Lang;
use App\Core\General\Utilities\NationalCodeValidator;
use App\Core\General\Utilities\PriceFormatter;
use App\Core\Platform\Services\PlatformService;
use App\Core\User\Entities\User;
use App\Core\User\Utilities\UserPosition;
use App\Exceptions\LSPInvalidData;
use App\MenuProcessor;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Utilities\RequestUserAgent;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Str;
use Morilog\Jalali\Jalalian;

if (!function_exists('build_full_url')) {
    function build_full_url(string $baseUrl, ?string $path = null): string
    {
        $baseUrl = rtrim($baseUrl, '/') . '/';
        if (null === $path) {
            return $baseUrl;
        }

        $path = ltrim($path, '/');

        if (str_contains($path, $baseUrl)) {
            return $path;
        }

        return $baseUrl . $path;
    }
}

if (!function_exists('menu')) {
    function menu(): MenuService
    {
        return new MenuService();
    }
}

if (!function_exists('convert_seconds_to_hour')) {
    function convert_seconds_to_hour($seconds)
    {
        $hours = $seconds / 3600;
        if ($hours <= 1) {
            return 1;
        }

        return floor($hours);
    }
}

if (!function_exists('byte_to_readable')) {
    function byte_to_readable($bytes, $decimals = 2): string
    {
        return ByteConverter::toReadable($bytes, $decimals)->toPersianReadableText();
    }
}

if (!function_exists('convert_seconds_to_persian_time')) {
    function convert_seconds_to_persian_time($seconds)
    {
        if ($seconds <= 0) {
            return Lang::toPersian(0);
        }

        $hours            = floor($seconds / 3600);
        $minutes          = floor(($seconds % 3600) / 60);
        $remainingSeconds = $seconds % 60;

        $format = $hours > 0 ? 'HH:mm:ss' : 'mm:ss';
        $time   = Carbon::createFromTime($hours, $minutes, $remainingSeconds, 'Asia/Tehran')
            ->isoFormat($format)
        ;

        return Lang::toPersian($time);
    }
}

if (!function_exists('to_jalali_date')) {
    function to_jalali_date(Carbon|string $datetime, string $format = 'Y-m-d H:m')
    {
        if (is_string($datetime)) {
            $datetime = Carbon::parse($datetime);
        }

        return Lang::toPersian(
            Jalalian::fromCarbon($datetime)->format($format)
        );
    }
}

if (!function_exists('has_min_access')) {
    function has_min_access(RoleLevel $roleLevel, string $module, ?User $user = null): bool
    {
        $user ??= Auth::user();
        $userPermissions = collect($user->permissions);

        $filteredPermission = $userPermissions->filter(static function ($item) use ($module) {
            list($currentModule, $currentPermission) = explode(':', $item);
            if ($currentModule === $module) {
                return $item;
            }
        })->values()->toArray();

        $modulePermissions = [];
        foreach ($filteredPermission as $permission) {
            list($moduleName, $permissionName) = explode(':', $permission);

            $modulePermissions[] = $permissionName;
        }

        $rlByPermission = RoleLevel::getRoleLevelByPermissions($modulePermissions);

        if (null === $rlByPermission) {
            return false;
        }

        return $rlByPermission->value >= $roleLevel->value;
    }
}

if (!function_exists('modules')) {
    function modules(?string $slug = null)
    {
        $modules = PlatformService::getInstance()->getActiveModules();
        if (null !== $slug) {
            return $modules->where('slug', $slug)->first();
        }

        return $modules;
    }
}

if (!function_exists('has_access')) {
    function has_access(string $permission, string $module, ?User $user = null): bool
    {
        $user ??= Auth::user();
        if (null === $user) {
            return false;
        }

        return (new AccessControl($user))
            ->hasAccess($permission, $module)
        ;
    }
}

if (!function_exists('is_valid_email')) {
    function is_valid_email(?string $email = null): bool
    {
        return CustomValidator::isEmailValid($email);
    }
}

if (!function_exists('is_valid_mobile')) {
    function is_valid_mobile(?string $mobile = null): bool
    {
        return CustomValidator::isMobileValid($mobile);
    }
}

if (!function_exists('is_valid_url')) {
    function is_valid_url(?string $url = null): bool
    {
        return !empty($url) && filter_var($url, FILTER_VALIDATE_URL);
    }
}

if (!function_exists('is_valid_national_code')) {
    function is_valid_national_code(string $nationalCode): bool
    {
        return NationalCodeValidator::isValid($nationalCode);
    }
}

if (!function_exists('is_valid_jalali_date')) {
    function is_valid_jalali_date(string $date): bool
    {
        return CustomValidator::isJalaliDateValid($date);
    }
}

if (!function_exists('to_persian')) {
    function to_persian(string $number)
    {
        return $number;
    }
}

if (!function_exists('can')) {
    function can(array|string $permission, ?User $user = null, ?string $guard = null): bool
    {
        if (!auth($guard)->check() && null === $user) {
            throw new LSPInvalidData('User is not login');
        }
        if (null !== $user) {
            return in_array($permission, $user->permissions, true);
        }

        return in_array($permission, auth($guard)->user()->permissions, true);
    }
}

if (!function_exists('core_path')) {
    function core_path(string $name, string $path = ''): ?string
    {
        $corePath = app_path('Core/' . $name);

        if (is_dir($corePath) || is_file($corePath)) {
            return $corePath . (!empty($path) ? DIRECTORY_SEPARATOR . $path : '');
        }

        return null;
    }
}

if (!function_exists('site_url')) {
    function site_url(string $uri)
    {
        return url($uri);
    }
}

if (!function_exists('generateStorageJWTToken')) {
    function generateStorageJWTToken($userId)
    {
        return Jwt::generate($userId, config('filesystems.jwt_secret'));
    }
}

if (!function_exists('FAKER')) {
    function FAKER($random)
    {
        $array = config('faker');

        return $array[$random][array_rand($array[$random])];
    }
}

if (!function_exists('PERSIAN_NUMBER')) {
    function PERSIAN_NUMBER($num): string
    {
        return Lang::toPersian($num);
    }
}

if (!function_exists('COLOR_MAKER')) {
    function COLOR_MAKER()
    {
        return '#' . str_pad(dechex(random_int(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('COLOR_MAKER_LIGHT')) {
    function COLOR_MAKER_LIGHT()
    {
        return 'hsl(' . random_int(0, 359) . ',50%,87%)';
    }
}

if (!function_exists('SCREEN_ALERT')) {
    function SCREEN_ALERT($icon, $title, $text)
    {
        return '<div class="screen-alert">
                <i class="' . $icon . ' icon"></i>
                <h1 class="title">' . $title . '</h1>
                <p class="text">' . $text . '</p>
            </div>';
    }
}

if (!function_exists('setting')) {
    function setting($key = null, $default = null)
    {
        if (null === $key) {
            return app('setting');
        }

        // @TODO: Remove this condition and separate in another function. Mehrdad Said it, or see his sward
        if (is_array($key)) {
            return app('setting')->set($key);
        }

        try {
            return app('setting')->get($key, $default);
        } catch (Exception $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

            return $default;
        }
    }
}

if (!function_exists('storage_url')) {
    function storage_url($uri)
    {
        return build_full_url(setting('_env_statics_base_url'), $uri);
    }
}

if (!function_exists('base_storage_url')) {
    function base_storage_url()
    {
        return config('filesystems.disks.uploader.base_url');
    }
}

if (!function_exists('get_cookie_domain')) {
    function get_cookie_domain(): string
    {
        return CookieDomainProvider::provide();
    }
}

// ##################### TODO: should remove! ##################
if (!function_exists('get_user_login_fields')) {
    function get_user_login_fields()
    {
        $userLoginFields = json_decode(setting('user_login_fields'), true);

        return !is_array($userLoginFields) || empty($userLoginFields)
            ? config('platform.default_user_login_fields') : $userLoginFields;
    }
}

if (!function_exists('get_registration_fields')) {
    function get_registration_fields()
    {
        $registrationFields = json_decode(setting('registration_fields'), true);
        if (!is_array($registrationFields) || empty($registrationFields)) {
            $registrationFields = config('platform.default_registration_fields');
        }
        sort($registrationFields);

        return $registrationFields;
    }
}

if (!function_exists('get_required_registration_fields')) {
    function get_required_registration_fields(): array
    {
        $fields = json_decode(setting('required_registration_fields'), true);

        if (is_array($fields) && !empty($fields)) {
            return $fields;
        }

        return config('platform.default_required_registration_fields');
    }
}

if (!function_exists('get_verification_fields')) {
    function get_verification_fields(): array
    {
        $verificationFields = json_decode(setting('verification_fields'), true);

        return $verificationFields ?? [];
    }
}

if (!function_exists('auth_label')) {
    function auth_label(): string
    {
        $loginFields          = get_user_login_fields();
        $usernameLabel        = setting('username_label');
        $availableLoginFields = config('platform.available_user_login_fields');

        $labels = array_map(
            static function ($field) use ($usernameLabel, $availableLoginFields) {
                if ('username' === $field && $usernameLabel) {
                    return $usernameLabel;
                }

                return $availableLoginFields[$field] ?? $field;
            },
            $loginFields
        );

        return implode(' یا ', $labels);
    }
}
// ##################### TODO: should remove! ##################

if (!function_exists('do_shortcode')) {
    function do_shortcode(?string $content): string
    {
        if (empty($content)) {
            return '';
        }

        return DoShortcode::parse($content);
    }
}

if (!function_exists('serializeKeyValue')) {
    function serializeKeyValue($data)
    {
        return KeyValueHelper::serialize($data);
    }
}

if (!function_exists('deserializeKeyValue')) {
    function deserializeKeyValue($str): array
    {
        return KeyValueHelper::deserialize($str);
    }
}

if (!function_exists('nice_price')) {
    function nice_price(float|string $tooman, string $format = '%.1f %s'): string
    {
        if (!is_numeric($tooman)) {
            throw new InvalidArgumentException('The toman param is invalid!');
        }

        return PriceFormatter::normal((int) $tooman, $format);
    }
}

if (!function_exists('summary_nice_price')) {
    function summary_nice_price(float|int|string $tooman, string $format = '%.1f %s'): string
    {
        if (!is_numeric($tooman)) {
            throw new InvalidArgumentException('The toman param is invalid!');
        }

        return PriceFormatter::summary((int) $tooman, $format);
    }
}

if (!function_exists('nice_date')) {
    function nice_date($date, string $pattern = '%d %B Y'): string
    {
        return to_persian(verta($date)->format($pattern));
    }
}

if (!function_exists('nice_remaining_time')) {
    function nice_remaining_time(Carbon|string $date): string
    {
        if (is_string($date)) {
            $date = Carbon::parse($date);
        }

        return to_persian($date->diffForHumans());
    }
}

if (!function_exists('remove_shared_cookie')) {
    function remove_shared_cookie(string $cookieName): void
    {
        setcookie($cookieName, '', time() - 3600, '/', get_cookie_domain(), App::isProduction());
    }
}

if (!function_exists('client_url')) {
    function client_url($path = ''): ?string
    {
        $url = setting('_env_client_url');
        if (null === $url) {
            return null;
        }
        $base = rtrim($url, '/');
        $path = ltrim($path, '/');

        return "{$base}/{$path}";
    }
}

if (!function_exists('getUrlHost')) {
    function getUrlHost(string $url): string
    {
        return parse_url($url, PHP_URL_HOST) ?? '';
    }
}

if (!function_exists('getUrlWithoutProtocol')) {
    function getUrlWithoutProtocol(string $url): string
    {
        return str_replace(['http://', 'https://'], '', $url);
    }
}

if (!function_exists('getFavIcon')) {
    function getFavIcon(string $name, string $folder): string
    {
        $name      = strtolower($name);
        $extension = 'referrers' === $folder ? 'ico' : 'svg';

        try {
            return Vite::asset("resources/assets/img/icons/{$folder}/{$name}.{$extension}");
        } catch (Exception $e) {
            return Vite::asset("resources/assets/img/icons/{$folder}/default.{$extension}");
        }
    }
}

if (!function_exists('new_label')) {
    function new_label(): string
    {
        return Coupon::newLabel();
    }
}

if (!function_exists('number_to_en')) {
    function number_to_en($string): string
    {
        return strtr(
            (string) $string,
            [
                '۰' => '0',
                '۱' => '1',
                '۲' => '2',
                '۳' => '3',
                '۴' => '4',
                '۵' => '5',
                '۶' => '6',
                '۷' => '7',
                '۸' => '8',
                '۹' => '9',
                '٠' => '0',
                '١' => '1',
                '٢' => '2',
                '٣' => '3',
                '٤' => '4',
                '٥' => '5',
                '٦' => '6',
                '٧' => '7',
                '٨' => '8',
                '٩' => '9',
            ]
        );
    }
}

if (!function_exists('number_to_fa')) {
    function number_to_fa($string): string
    {
        return strtr(
            (string) $string,
            [
                '0' => '۰',
                '1' => '۱',
                '2' => '۲',
                '3' => '۳',
                '4' => '۴',
                '5' => '۵',
                '6' => '۶',
                '7' => '۷',
                '8' => '۸',
                '9' => '۹',
                '0' => '٠',
                '1' => '١',
                '2' => '٢',
                '3' => '٣',
                '4' => '٤',
                '5' => '٥',
                '6' => '٦',
                '7' => '٧',
                '8' => '٨',
                '9' => '٩',
            ]
        );
    }
}

if (!function_exists('html_anti_xss')) {
    function html_anti_xss(?string $html, array $whiteList = []): ?string
    {
        if (null === $html || '' === $html) {
            return null;
        }

        $user = \Illuminate\Support\Facades\Auth::user();
        if (
            $user &&
            \App\Modules\HR\Shared\Utilities\EmployeePositionUtility::isUserAnOfficialUser($user)
        ) {
            return $html;
        }

        $encodeMap = [];
        $decodeMap = [];
        foreach ($whiteList as $operator) {
            $encodedOperator             = htmlspecialchars($operator, ENT_NOQUOTES, 'UTF-8');
            $encodeMap[$operator]        = $encodedOperator;
            $decodeMap[$encodedOperator] = $operator;
        }

        // Encode the operators in the whitelist
        $html = strtr($html, $encodeMap);

        $purifierConfig = HTMLPurifier_Config::createDefault();
        $purifierConfig->set('HTML.Doctype', 'HTML 4.01 Transitional');
        $purifierConfig->set('Attr.EnableID', true);
        $purifierConfig->set(
            'HTML.Allowed',
            'a[href|title],img[src|alt],em,strong,cite,blockquote,code,ul,ol,li,dl,dt,dd,p,br,h1,h2,h3,h4,h5,h6,span,*[style],*[id],*[class],pre,div,table,thead,tbody,tr,td,th'
        );
        $purifierConfig->set(
            'HTML.AllowedAttributes',
            'a.href,img.src,img.alt,div.class,div.style'
        );

        $purifierConfig->set(
            'URI.AllowedSchemes',
            [
                'data'  => true,
                'http'  => true,
                'https' => true,
                'file'  => true,
            ]
        );

        $purifierConfig->set('Cache.DefinitionImpl', null);
        // Set some HTML5 properties
        $purifierConfig->set('HTML.DefinitionID', 'html5-definitions');
        $purifierConfig->set('HTML.DefinitionRev', 1);

//        $purifierConfig->set('CSS.AllowTricky', true);
//        $purifierConfig->set('CSS.Proprietary', true);
//        $purifierConfig->set('HTML.SafeIframe', true);
//        $purifierConfig->set('URI.SafeIframeRegexp', '%^(https?:)?//(www\.)?aparat\.com/%');

//        if ($def = $purifierConfig->maybeGetRawHTMLDefinition()) {
//            $def->addElement('video', 'Block', 'Optional: (source, Flow) | (Flow, source) | Flow', 'Common', array(
//                'src' => 'URI',
//                'type' => 'Text',
//                'width' => 'Length',
//                'height' => 'Length',
//                'poster' => 'URI',
//                'preload' => 'Enum#auto,metadata,none',
//                'controls' => 'Bool',
//            ));
//            $def->addElement('source', 'Block', 'Flow', 'Common', array(
//                'src' => 'URI',
//                'type' => 'Text',
//            ));
//            $def->addElement('style', 'Inline', 'Empty', 'Common', [
//                'type' => 'Text',
//            ]);
//            $def->addElement('iframe', 'Inline', 'Empty', 'Common', [
//                'src' => 'URI',
//                'width' => 'Length',
//                'height' => 'Length',
//                'frameborder' => 'Enum#0,1',
//                'allow' => 'Text',
//                'allowfullscreen' => 'Bool',
//            ]);
//        }

        $purifier = new HTMLPurifier($purifierConfig);
        // Purify the HTML
        $clean_html = $purifier->purify($html);

        // Decode the operators back to their original form
        return strtr($clean_html, $decodeMap);
    }

}

if (!function_exists('safe_route')) {
    function safe_route($name, $parameters = [], $absolute = true): string
    {
        if (!Route::has($name)) {
            return '#route-not-found-check-related-module?' . $name;
        }

        return route($name, $parameters, $absolute);
    }
}

if (!function_exists('routes')) {
    function routes(): array
    {
        return MenuProcessor::getInstance(new \App\MenuService())->getFilteredMenus();
    }
}

if (!function_exists('device_is_mobile')) {
    function device_is_mobile(): bool
    {
        return RequestUserAgent::isMobile();
    }
}

if (!function_exists('user_is_a_manager')) {
    function user_is_a_manager(?User $user = null): bool
    {
        $user ??= auth()->user();

        return UserPosition::isAManager($user);
    }
}

if (!function_exists('str_replace_start')) {
    function str_replace_start(string $search, string $replace, string $haystack)
    {
        $pos = strpos($haystack, $search);
        if (0 === $pos) {
            return substr_replace($haystack, $replace, $pos, strlen($search));
        }

        return $haystack;
    }
}

if (!function_exists('html_anti_xss_recursive')) {
    function html_anti_xss_recursive(mixed $variable, array $whiteList = []): mixed
    {
        if (is_array($variable)) {
            foreach ($variable as $key => $value) {
                $variable[$key] = html_anti_xss_recursive($value, $whiteList);
            }
        } elseif (is_json($variable)) {
            $variable = json_decode($variable, true);
            $variable = html_anti_xss_recursive($variable, $whiteList);
            $variable = json_encode($variable);
        } elseif (is_string($variable)) {
            $variable = html_anti_xss($variable, $whiteList);
        } elseif ($variable instanceof Request) {
            $variable->merge(array_map('html_anti_xss_recursive', $variable->all()));
        }

        return $variable;
    }
}

if (!function_exists('is_json')) {
    function is_json($string): bool
    {
        if (!is_string($string)) {
            return false;
        }
        json_decode($string);

        return JSON_ERROR_NONE === json_last_error();
    }
}

if (!function_exists('create_unique_id')) {
    function create_unique_id(): string
    {
        return Str::random(32);
    }
}

if (! function_exists('file_size_human_readable')) {
    function file_size_human_readable(int $size): string
    {
        return ByteConverter::toReadable($size)->toReadableText();
    }
}

if (! function_exists('convert_number_to_persian_word')) {
        function convert_number_to_persian_word($number, $ordinal = false): string
        {
            // لیست معادل اعداد در فارسی
            $numbers = [
                0 => "صفر",
                1 => "یک",
                2 => "دو",
                3 => "سه",
                4 => "چهار",
                5 => "پنج",
                6 => "شش",
                7 => "هفت",
                8 => "هشت",
                9 => "نه",
                10 => "ده",
                11 => "یازده",
                12 => "دوازده",
                13 => "سیزده",
                14 => "چهارده",
                15 => "پانزده",
                16 => "شانزده",
                17 => "هفده",
                18 => "هجده",
                19 => "نوزده",
                20 => "بیست",
                30 => "سی",
                40 => "چهل",
                50 => "پنجاه",
                60 => "شصت",
                70 => "هفتاد",
                80 => "هشتاد",
                90 => "نود",
            ];

            // لیست معادل‌های ترتیبی
            $ordinals = [
                1 => "اول",
                2 => "دوم",
                3 => "سوم",
                4 => "چهارم",
                5 => "پنجم",
                6 => "ششم",
                7 => "هفتم",
                8 => "هشتم",
                9 => "نهم",
                10 => "دهم",
                20 => "بیستم",
                30 => "سی‌ام",
                40 => "چهلم",
                50 => "پنجاهم",
                60 => "شصتم",
                70 => "هفتادم",
                80 => "هشتادم",
                90 => "نودم",
            ];

            // اگر عدد کمتر از 20 است
            if ($number < 20) {
                return $ordinal ? ($ordinals[$number] ?? $numbers[$number]."م") : $numbers[$number];
            }

            // اگر عدد مضرب 10 باشد
            if ($number % 10 === 0) {
                return $ordinal ? ($ordinals[$number] ?? $numbers[$number]."م") : $numbers[$number];
            }

            // برای اعداد ترکیبی (مثلاً 21، 45 و ...)
            $tens = intval($number / 10) * 10; // بخش دهگان
            $ones = $number % 10; // بخش یکان
            $word = $numbers[$tens]." و ".$numbers[$ones];

            if ($ordinal) {
                return $word."م";
            }

            return $word;
        }
    }

if (! function_exists('deprecated_log')) {
    function deprecated_log(string $message = '', int $traceIndex = 1): void
    {
        $backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, $traceIndex + 1);
        $trace = $backtrace[$traceIndex] ?? null;

        $file = $trace['file'] ?? 'Unknown';
        $line = $trace['line'] ?? 'Unknown';
        $class = $trace['class'] ?? 'Unknown';
        $function = $trace['function'] ?? 'Unknown';

        $route = Route::current()?->uri() ?? 'CLI';
        $project = config('app.name', 'Laravel');

        $logTitle = "[DEPRECATED] [$project] [$route] [$class] [$function] $message";

        Log::channel('sentry_and_default')
            ->error($logTitle, [
                'file' => $file,
                'line' => $line,
                'class' => $class,
                'function' => $function,
                'route' => $route,
                'project' => $project,
                'env' => App::environment(),
            ]);
    }
}

if (! function_exists('deleteCookieFromAllDomains')) {
    function deleteCookieFromAllDomains(string $cookieName): void
    {
        $host = parse_url(
            config('app.url'),
            PHP_URL_HOST
        );
        $domains = [$host];

        if (substr_count($host, '.') > 1) {
            $parts = explode('.', $host);
            array_shift($parts);
            $rootDomain = implode('.', $parts);
            $domains[] = $rootDomain;
        }

        foreach ($domains as $domain) {
            foreach (['/', '/some-path'] as $path) {
                setcookie($cookieName, '', time() - 3600, $path, $domain);
                setcookie($cookieName, '', time() - 3600, $path, '.' . $domain);
            }
        }
    }
}
