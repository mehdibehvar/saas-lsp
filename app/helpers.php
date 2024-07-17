<?php

declare(strict_types=1);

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
use App\Core\Notify\Strategies\Sms\KavenegarStrategy;
use App\Core\Notify\Strategies\Sms\SmsContext;
use App\Core\Notify\Strategies\Sms\SmsIrStrategy;
use App\Core\User\Entities\User;
use App\Core\User\Utilities\UserPosition;
use App\Exceptions\LSPInvalidData;
use App\MenuProcessor;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Utilities\RequestUserAgent;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Str;
use Morilog\Jalali\Jalalian;

if (! function_exists('build_full_url')) {
    function build_full_url(string $baseUrl, ?string $path = null): string
    {
        $baseUrl = rtrim($baseUrl, '/').'/';
        if ($path === null) {
            return $baseUrl;
        }

        $path = ltrim($path, '/');

        if (str_contains($path, $baseUrl)) {
            return $path;
        }

        return $baseUrl.$path;
    }
}

if (! function_exists('menu')) {
    function menu(): MenuService
    {
        return new MenuService();
    }
}

if (! function_exists('convert_seconds_to_hour')) {
    function convert_seconds_to_hour($seconds)
    {
        $hours = $seconds / 3600;
        if ($hours <= 1) {
            return 1;
        }

        return floor($hours);
    }
}

if (! function_exists('byte_to_readable')) {
    function byte_to_readable($bytes, $decimals = 2): string
    {
        return ByteConverter::toReadable($bytes, $decimals)->toPersianReadableText();
    }
}

if (! function_exists('convert_seconds_to_persian_time')) {
    function convert_seconds_to_persian_time($seconds)
    {
        if ($seconds <= 0) {
            return Lang::toPersian(0);
        }

        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $remainingSeconds = $seconds % 60;

        $format = $hours > 0 ? 'HH:mm:ss' : 'mm:ss';
        $time = Carbon::createFromTime($hours, $minutes, $remainingSeconds, 'Asia/Tehran')
            ->isoFormat($format);

        return Lang::toPersian($time);
    }
}

if (! function_exists('to_jalali_date')) {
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

if (! function_exists('has_min_access')) {
    function has_min_access(RoleLevel $roleLevel, string $module, ?User $user = null): bool
    {
        $user ??= Auth::user();
        $userPermissions = collect($user->permissions);

        $filteredPermission = $userPermissions->filter(static function ($item) use ($module) {
            [$currentModule, $currentPermission] = explode(':', $item);
            if ($currentModule === $module) {
                return $item;
            }
        })->values()->toArray();

        $modulePermissions = [];
        foreach ($filteredPermission as $permission) {
            [$moduleName, $permissionName] = explode(':', $permission);

            $modulePermissions[] = $permissionName;
        }

        $rlByPermission = RoleLevel::getRoleLevelByPermissions($modulePermissions);

        if ($rlByPermission === null) {
            return false;
        }

        return $rlByPermission->value >= $roleLevel->value;
    }
}

if (! function_exists('modules')) {
    function modules(string $slug = null)
    {
        $modules = PlatformService::getInstance()->getActiveModules();
        if ($slug !== null) {
            return $modules->where('slug', $slug)->first();
        }

        return $modules;
    }
}

if (! function_exists('has_access')) {
    function has_access(string $permission, string $module, User $user = null): bool
    {
        $user ??= Auth::user();
        if ($user === null) {
            return false;
        }

        return (new AccessControl($user))
            ->hasAccess($permission, $module);
    }
}

if (! function_exists('is_valid_email')) {
    function is_valid_email(string $email = null): bool
    {
        return CustomValidator::isEmailValid($email);
    }
}

if (! function_exists('is_valid_mobile')) {
    function is_valid_mobile(string $mobile = null): bool
    {
        return ! empty($mobile) && CustomValidator::isMobileValid($mobile);
    }
}

if (! function_exists('is_valid_url')) {
    function is_valid_url(string $url = null): bool
    {
        return ! empty($url) && filter_var($url, FILTER_VALIDATE_URL);
    }
}

if (! function_exists('is_valid_national_code')) {
    function is_valid_national_code(string $nationalCode): bool
    {
        return NationalCodeValidator::isValid($nationalCode);
    }
}

if (! function_exists('is_valid_jalali_date')) {
    function is_valid_jalali_date(string $date): bool
    {
        return CustomValidator::isJalaliDateValid($date);
    }
}

if (! function_exists('to_persian')) {
    function to_persian(string $number)
    {
        return $number;
    }
}

if (! function_exists('can')) {
    function can(array|string $permission, ?User $user = null, ?string $guard = null): bool
    {
        if (! auth($guard)->check() && $user === null) {
            throw new LSPInvalidData('User is not login');
        }
        if ($user !== null) {
            return in_array($permission, $user->permissions, true);
        }

        return in_array($permission, auth($guard)->user()->permissions, true);
    }
}

if (! function_exists('core_path')) {
    function core_path(string $name, string $path = ''): ?string
    {
        $corePath = app_path('Core/'.$name);

        if (is_dir($corePath) || is_file($corePath)) {
            return $corePath.(! empty($path) ? DIRECTORY_SEPARATOR.$path : '');
        }

        return null;
    }
}

if (! function_exists('site_url')) {
    function site_url(string $uri)
    {
        return url($uri);
    }
}

if (! function_exists('generateStorageJWTToken')) {
    function generateStorageJWTToken($userId)
    {
        return Jwt::generate($userId, config('filesystems.jwt_secret'));
    }
}

if (! function_exists('FAKER')) {
    function FAKER($random)
    {
        $array = config('faker');

        return $array[$random][array_rand($array[$random])];
    }
}

if (! function_exists('PERSIAN_NUMBER')) {
    function PERSIAN_NUMBER($num): string
    {
        return Lang::toPersian($num);
    }
}

if (! function_exists('COLOR_MAKER')) {
    function COLOR_MAKER()
    {
        return '#'.str_pad(dechex(random_int(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
    }
}

if (! function_exists('COLOR_MAKER_LIGHT')) {
    function COLOR_MAKER_LIGHT()
    {
        return 'hsl('.random_int(0, 359).',50%,87%)';
    }
}

if (! function_exists('SCREEN_ALERT')) {
    function SCREEN_ALERT($icon, $title, $text)
    {
        return '<div class="screen-alert">
                <i class="'.$icon.' icon"></i>
                <h1 class="title">'.$title.'</h1>
                <p class="text">'.$text.'</p>
            </div>';
    }
}

if (! function_exists('setting')) {
    function setting($key = null, $default = null)
    {
        if ($key === null) {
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

if (! function_exists('storage_url')) {
    function storage_url($uri)
    {
        return build_full_url(setting('_env_statics_base_url'), $uri);
    }
}

if (! function_exists('base_storage_url')) {
    function base_storage_url()
    {
        return config('filesystems.disks.uploader.base_url');
    }
}

if (! function_exists('get_cookie_domain')) {
    function get_cookie_domain(): string
    {
        return CookieDomainProvider::provide();
    }
}

//##################### TODO: should remove! ##################
if (! function_exists('get_user_login_fields')) {
    function get_user_login_fields()
    {
        $userLoginFields = json_decode(setting('user_login_fields'), true);

        return ! is_array($userLoginFields) || empty($userLoginFields)
            ? config('platform.default_user_login_fields') : $userLoginFields;
    }
}

if (! function_exists('get_registration_fields')) {
    function get_registration_fields()
    {
        $registrationFields = json_decode(setting('registration_fields'), true);
        if (! is_array($registrationFields) || empty($registrationFields)) {
            $registrationFields = config('platform.default_registration_fields');
        }
        sort($registrationFields);

        return $registrationFields;
    }
}

if (! function_exists('get_required_registration_fields')) {
    function get_required_registration_fields(): array
    {
        $fields = json_decode(setting('required_registration_fields'), true);

        if (is_array($fields) && ! empty($fields)) {
            return $fields;
        }

        return config('platform.default_required_registration_fields');
    }
}

if (! function_exists('get_verification_fields')) {
    function get_verification_fields(): array
    {
        $verificationFields = json_decode(setting('verification_fields'), true);

        return $verificationFields ?? [];
    }
}

if (! function_exists('auth_label')) {
    function auth_label(): string
    {
        $loginFields = get_user_login_fields();
        $usernameLabel = setting('username_label');
        $availableLoginFields = config('platform.available_user_login_fields');

        $labels = array_map(
            static function ($field) use ($usernameLabel, $availableLoginFields) {
                if ($field === 'username' && $usernameLabel) {
                    return $usernameLabel;
                }

                return $availableLoginFields[$field] ?? $field;
            },
            $loginFields
        );

        return implode(' یا ', $labels);
    }
}
//##################### TODO: should remove! ##################

if (! function_exists('do_shortcode')) {
    function do_shortcode(?string $content): string
    {
        if (empty($content)) {
            return '';
        }

        return DoShortcode::parse($content);
    }
}

if (! function_exists('serializeKeyValue')) {
    function serializeKeyValue($data)
    {
        return KeyValueHelper::serialize($data);
    }
}

if (! function_exists('deserializeKeyValue')) {
    function deserializeKeyValue($str): array
    {
        return KeyValueHelper::deserialize($str);
    }
}

if (! function_exists('nice_price')) {
    function nice_price(float|string $tooman, string $format = '%.1f %s'): string
    {
        if (! is_numeric($tooman)) {
            throw new InvalidArgumentException('The toman param is invalid!');
        }

        return PriceFormatter::normal((int) $tooman, $format);
    }
}

if (! function_exists('summary_nice_price')) {
    function summary_nice_price(int|float|string $tooman, string $format = '%.1f %s'): string
    {
        if (! is_numeric($tooman)) {
            throw new InvalidArgumentException('The toman param is invalid!');
        }

        return PriceFormatter::summary((int) $tooman, $format);
    }
}

if (! function_exists('nice_date')) {
    function nice_date($date, string $pattern = '%d %B Y'): string
    {
        return to_persian(verta($date)->format($pattern));
    }
}

if (! function_exists('nice_remaining_time')) {
    function nice_remaining_time(Carbon|string $date): string
    {
        if (is_string($date)) {
            $date = Carbon::parse($date);
        }

        return to_persian($date->diffForHumans());
    }
}

if (! function_exists('remove_shared_cookie')) {
    function remove_shared_cookie(string $cookieName): void
    {
        setcookie($cookieName, '', time() - 3600, '/', get_cookie_domain(), App::isProduction());
    }
}

if (! function_exists('client_url')) {
    function client_url($path = ''): ?string
    {
        $url = setting('client_url');
        if ($url === null) {
            return null;
        }
        $base = rtrim($url, '/');
        $path = ltrim($path, '/');

        return "{$base}/{$path}";
    }
}

if (! function_exists('getUrlHost')) {
    function getUrlHost(string $url): string
    {
        return parse_url($url, PHP_URL_HOST) ?? '';
    }
}

if (! function_exists('getUrlWithoutProtocol')) {
    function getUrlWithoutProtocol(string $url): string
    {
        return str_replace(['http://', 'https://'], '', $url);
    }
}

if (! function_exists('getFavIcon')) {
    function getFavIcon(string $name, string $folder): string
    {
        $name = strtolower($name);
        $extension = $folder === 'referrers' ? 'ico' : 'svg';

        try {
            return Vite::asset("resources/assets/img/icons/{$folder}/{$name}.{$extension}");
        } catch (\Exception $e) {
            return Vite::asset("resources/assets/img/icons/{$folder}/default.{$extension}");
        }
    }
}

if (! function_exists('new_label')) {
    function new_label(): string
    {
        return Coupon::newLabel();
    }
}

if (! function_exists('number_to_en')) {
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

if (! function_exists('html_anti_xss')) {
    function html_anti_xss(?string $html, array $whiteList = []): ?string
    {
        if ($html === null || $html === '') {
            return null;
        }

        $encodeMap = [];
        $decodeMap = [];
        foreach ($whiteList as $operator) {
            $encodedOperator = htmlspecialchars($operator, ENT_NOQUOTES, 'UTF-8');
            $encodeMap[$operator] = $encodedOperator;
            $decodeMap[$encodedOperator] = $operator;
        }

        // Encode the operators in the whitelist
        $html = strtr($html, $encodeMap);

        $purifierConfig = \HTMLPurifier_Config::createDefault();
        $purifierConfig->set('HTML.Doctype', 'HTML 4.01 Transitional');
        $purifierConfig->set(
            'HTML.Allowed',
            'a[href|title],img[src|alt],em,strong,cite,blockquote,code[class],ul,ol,li,dl,dt,dd,p,br,h1,h2,h3,h4,h5,h6,span,*[style],pre'
        );
        $purifierConfig->set(
            'URI.AllowedSchemes',
            [
                'data' => true,
                'http' => true,
                'https' => true,
                'file' => true,
            ]
        );
        $purifierConfig->set('Cache.DefinitionImpl', null);
        $purifier = new HTMLPurifier($purifierConfig);

        // Purify the HTML
        $clean_html = $purifier->purify($html);

        // Decode the operators back to their original form
        $clean_html = strtr($clean_html, $decodeMap);

        return $clean_html;
    }

}

if (! function_exists('safe_route')) {
    function safe_route($name, $parameters = [], $absolute = true): string
    {
        if (! Route::has($name)) {
            return '#route-not-found-check-related-module?'.$name;
        }

        return route($name, $parameters, $absolute);
    }
}

if (! function_exists('routes')) {
    function routes(): array
    {
        return MenuProcessor::getInstance(new \App\MenuService())->getFilteredMenus();
    }
}

if (! function_exists('sms_provider')) {
    function sms_provider(): SmsContext
    {
        $provider = config('services.sms.provider');
        $strategy = match ($provider) {
            'sms.ir' => new SmsIrStrategy(),
            'kavenegar' => new KavenegarStrategy(),
            default => throw new \Exception('Strategy not found for this sms.'),
        };

        return new SmsContext($strategy);
    }
}
if (! function_exists('device_is_mobile')) {
    function device_is_mobile(): bool
    {
        return RequestUserAgent::isMobile();
    }
}

if (! function_exists('user_is_a_manager')) {
    function user_is_a_manager(?User $user = null): bool
    {
        $user ??= auth()->user();

        return UserPosition::isAManager($user);
    }
}

if (! function_exists('str_replace_start')) {
    function str_replace_start(string $search, string $replace, string $haystack)
    {
        $pos = strpos($haystack, $search);
        if ($pos === 0) {
            return substr_replace($haystack, $replace, $pos, strlen($search));
        }

        return $haystack;
    }
}

if (! function_exists('html_anti_xss_recursive')) {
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
        } elseif ($variable instanceof \Illuminate\Http\Request) {
            $variable->merge(array_map('html_anti_xss_recursive', $variable->all()));
        }

        return $variable;
    }
}

if (! function_exists('is_json')) {
    function is_json($string): bool
    {
        if (! is_string($string)) {
            return false;
        }
        json_decode($string);

        return json_last_error() === JSON_ERROR_NONE;
    }
}

if (! function_exists('create_unique_id')) {
    function create_unique_id(): string
    {
        return Str::random(32);
    }
}

if (! function_exists('slugify')) {
    function slugify($str, $options = [])
    {
        // Make sure string is in UTF-8 and strip invalid UTF-8 characters
        $str = mb_convert_encoding((string) $str, 'UTF-8', mb_list_encodings());

        $defaults = [
            'delimiter' => '-',
            'limit' => null,
            'lowercase' => true,
            'replacements' => [],
            'transliterate' => false,
        ];

        // Merge options
        $options = array_merge($defaults, $options);

        $char_map = [
            // Latin
            'À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A', 'Å' => 'A', 'Æ' => 'AE', 'Ç' => 'C',
            'È' => 'E', 'É' => 'E', 'Ê' => 'E', 'Ë' => 'E', 'Ì' => 'I', 'Í' => 'I', 'Î' => 'I', 'Ï' => 'I',
            'Ð' => 'D', 'Ñ' => 'N', 'Ò' => 'O', 'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ö' => 'O', 'Ő' => 'O',
            'Ø' => 'O', 'Ù' => 'U', 'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U', 'Ű' => 'U', 'Ý' => 'Y', 'Þ' => 'TH',
            'ß' => 'ss',
            'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a', 'æ' => 'ae', 'ç' => 'c',
            'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e', 'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
            'ð' => 'd', 'ñ' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o', 'ő' => 'o',
            'ø' => 'o', 'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ű' => 'u', 'ý' => 'y', 'þ' => 'th',
            'ÿ' => 'y',
            // Latin symbols
            '©' => '(c)',
            // Greek
            'Α' => 'A', 'Β' => 'B', 'Γ' => 'G', 'Δ' => 'D', 'Ε' => 'E', 'Ζ' => 'Z', 'Η' => 'H', 'Θ' => '8',
            'Ι' => 'I', 'Κ' => 'K', 'Λ' => 'L', 'Μ' => 'M', 'Ν' => 'N', 'Ξ' => '3', 'Ο' => 'O', 'Π' => 'P',
            'Ρ' => 'R', 'Σ' => 'S', 'Τ' => 'T', 'Υ' => 'Y', 'Φ' => 'F', 'Χ' => 'X', 'Ψ' => 'PS', 'Ω' => 'W',
            'Ά' => 'A', 'Έ' => 'E', 'Ί' => 'I', 'Ό' => 'O', 'Ύ' => 'Y', 'Ή' => 'H', 'Ώ' => 'W', 'Ϊ' => 'I',
            'Ϋ' => 'Y',
            'α' => 'a', 'β' => 'b', 'γ' => 'g', 'δ' => 'd', 'ε' => 'e', 'ζ' => 'z', 'η' => 'h', 'θ' => '8',
            'ι' => 'i', 'κ' => 'k', 'λ' => 'l', 'μ' => 'm', 'ν' => 'n', 'ξ' => '3', 'ο' => 'o', 'π' => 'p',
            'ρ' => 'r', 'σ' => 's', 'τ' => 't', 'υ' => 'y', 'φ' => 'f', 'χ' => 'x', 'ψ' => 'ps', 'ω' => 'w',
            'ά' => 'a', 'έ' => 'e', 'ί' => 'i', 'ό' => 'o', 'ύ' => 'y', 'ή' => 'h', 'ώ' => 'w', 'ς' => 's',
            'ϊ' => 'i', 'ΰ' => 'y', 'ϋ' => 'y', 'ΐ' => 'i',
            // Turkish
            'Ş' => 'S', 'İ' => 'I', 'Ç' => 'C', 'Ü' => 'U', 'Ö' => 'O', 'Ğ' => 'G',
            'ş' => 's', 'ı' => 'i', 'ç' => 'c', 'ü' => 'u', 'ö' => 'o', 'ğ' => 'g',
            // Russian
            'А' => 'A', 'Б' => 'B', 'В' => 'V', 'Г' => 'G', 'Д' => 'D', 'Е' => 'E', 'Ё' => 'Yo', 'Ж' => 'Zh',
            'З' => 'Z', 'И' => 'I', 'Й' => 'J', 'К' => 'K', 'Л' => 'L', 'М' => 'M', 'Н' => 'N', 'О' => 'O',
            'П' => 'P', 'Р' => 'R', 'С' => 'S', 'Т' => 'T', 'У' => 'U', 'Ф' => 'F', 'Х' => 'H', 'Ц' => 'C',
            'Ч' => 'Ch', 'Ш' => 'Sh', 'Щ' => 'Sh', 'Ъ' => '', 'Ы' => 'Y', 'Ь' => '', 'Э' => 'E', 'Ю' => 'Yu',
            'Я' => 'Ya',
            'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'yo', 'ж' => 'zh',
            'з' => 'z', 'и' => 'i', 'й' => 'j', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o',
            'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'c',
            'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sh', 'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu',
            'я' => 'ya',
            // Ukrainian
            'Є' => 'Ye', 'І' => 'I', 'Ї' => 'Yi', 'Ґ' => 'G',
            'є' => 'ye', 'і' => 'i', 'ї' => 'yi', 'ґ' => 'g',
            // Czech
            'Č' => 'C', 'Ď' => 'D', 'Ě' => 'E', 'Ň' => 'N', 'Ř' => 'R', 'Š' => 'S', 'Ť' => 'T', 'Ů' => 'U',
            'Ž' => 'Z',
            'č' => 'c', 'ď' => 'd', 'ě' => 'e', 'ň' => 'n', 'ř' => 'r', 'š' => 's', 'ť' => 't', 'ů' => 'u',
            'ž' => 'z',
            // Polish
            'Ą' => 'A', 'Ć' => 'C', 'Ę' => 'e', 'Ł' => 'L', 'Ń' => 'N', 'Ó' => 'o', 'Ś' => 'S', 'Ź' => 'Z',
            'Ż' => 'Z',
            'ą' => 'a', 'ć' => 'c', 'ę' => 'e', 'ł' => 'l', 'ń' => 'n', 'ó' => 'o', 'ś' => 's', 'ź' => 'z',
            'ż' => 'z',
            // Latvian
            'Ā' => 'A', 'Č' => 'C', 'Ē' => 'E', 'Ģ' => 'G', 'Ī' => 'i', 'Ķ' => 'k', 'Ļ' => 'L', 'Ņ' => 'N',
            'Š' => 'S', 'Ū' => 'u', 'Ž' => 'Z',
            'ā' => 'a', 'č' => 'c', 'ē' => 'e', 'ģ' => 'g', 'ī' => 'i', 'ķ' => 'k', 'ļ' => 'l', 'ņ' => 'n',
            'š' => 's', 'ū' => 'u', 'ž' => 'z',
        ];

        // Make custom replacements
        $str = preg_replace(array_keys($options['replacements']), $options['replacements'], $str);

        // Transliterate characters to ASCII
        if ($options['transliterate']) {
            $str = str_replace(array_keys($char_map), $char_map, $str);
        }

        // Replace non-alphanumeric characters with our delimiter
        $str = preg_replace('/[^\p{L}\p{Nd}]+/u', $options['delimiter'], $str);

        // Remove duplicate delimiters
        $str = preg_replace('/('.preg_quote($options['delimiter'], '/').'){2,}/', '$1', $str);

        // Truncate slug to max. characters
        $str = mb_substr($str, 0, ($options['limit'] ? $options['limit'] : mb_strlen($str, 'UTF-8')), 'UTF-8');

        // Remove delimiter from ends
        $str = trim($str, $options['delimiter']);

        return $options['lowercase'] ? mb_strtolower($str, 'UTF-8') : $str;
    }
}
