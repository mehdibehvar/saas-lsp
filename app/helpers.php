<?php

use App\Core\General\Services\KeyValueStandard\KeyValueHelper;
use App\Core\General\Services\Shortcode\DoShortcode;
use App\Core\General\Utilities\Lang;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use App\Core\Access\Enums\RoleLevel;
use App\Exceptions\LSPInvalidData;

if (!function_exists('menu')) {
    function menu(): \App\Core\Access\Services\MenuService
    {
        return new \App\Core\Access\Services\MenuService();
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

if (!function_exists('convert_byte')) {
    function convert_byte($bytes, $decimals = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $persianUnits = ['بایت', 'کیلوبایت', 'مگابایت', 'گیگابایت', 'ترابایت'];

        $kilobytes = $bytes / 1024;
        $megabytes = $kilobytes / 1024;

        $selectedUnit = 0;
        $formattedValue = $bytes;

        if ($bytes >= 1024) {
            while ($kilobytes >= 1024 && $selectedUnit < count($units) - 1) {
                $kilobytes /= 1024;
                $megabytes /= 1024;
                $selectedUnit++;
            }

            $formattedValue = $selectedUnit === 1 ? round($kilobytes, $decimals) : round($megabytes, $decimals);
        }

        return [
            'unit' => $persianUnits[$selectedUnit],
            'size' => Lang::toPersian($formattedValue),
        ];
    }
}

if (!function_exists('convert_seconds_to_persian_time')) {
    function convert_seconds_to_persian_time($seconds)
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $remainingSeconds = $seconds % 60;

        if ($hours > 0) {
            $time = \Carbon\Carbon::createFromTime($hours, $minutes, $remainingSeconds, 'Asia/Tehran')->isoFormat('HH:mm:ss');
        } else {
            $time = \Carbon\Carbon::createFromTime(0, $minutes, $remainingSeconds, 'Asia/Tehran')->isoFormat('mm:ss');
        }

        return Lang::toPersian($time);
    }
}

if (!function_exists('has_min_access')) {
    function has_min_access(RoleLevel $roleLevel, string $module, ?User $user = null): bool
    {
        $user = $user ?? UserService::user();
        $userPermissions = collect($user->permissions);

        $filteredModulePermission = $userPermissions->filter(function ($item) use ($module) {
            [$currentModule, $currentPermission] = explode(':', $item);
            if ($currentModule == $module) {
                return $item;
            }
        })->values()->toArray();

        $modulePermissions = [];
        foreach ($filteredModulePermission as $permission) {
            [$moduleName, $permissionName] = explode(':', $permission);

            $modulePermissions[] = $permissionName;
        }

        $roleLevelByPermission = RoleLevel::getRoleLevelByPermissions($modulePermissions);

        if (is_null($roleLevelByPermission)) {
            return false;
        }

        return $roleLevelByPermission->value >= $roleLevel->value;
    }
}

if (!function_exists('modules')) {
    function modules(string $slug = null)
    {
        $modules = Cache::get('platform_modules');
        if (is_null($modules)) {
            \Illuminate\Support\Facades\Artisan::call('module:persist-to-table');
            \Illuminate\Support\Facades\Artisan::call('module:persist-to-table');
            $modules = \App\Core\Platform\Entities\Platform::all();
            Cache::forever('platform_modules', $modules);
        }
        if (!is_null($slug)) {
            return $modules->where('slug', $slug)->first();
        }
        return $modules;
    }
}

if (!function_exists('has_access')) {
    function has_access(string $permission, string $module, User $user = null): bool
    {
        if (!is_null($user)) {
            $userPermissions = $user->permissions ?? [];
        } else {
            $user = UserService::user();
            $userPermissions = $user->permissions ?? [];
        }

        foreach ($userPermissions as $modulePermission) {
            [$moduleName, $permissionName] = explode(':', $modulePermission);
            if ($moduleName == $module and $permissionName == $permission) {
                return true;
            }
        }

        return false;
    }
}

if (!function_exists('is_valid_email')) {
    function is_valid_email(string $email = null): bool
    {
        return !empty($email) and filter_var($email, FILTER_VALIDATE_EMAIL);
    }
}

if (!function_exists('is_valid_mobile')) {
    function is_valid_mobile(string $mobile = null): bool
    {
        return !empty($mobile) and preg_match("/^(\+98|0)?9\d{9}$/", $mobile);
    }
}

if (!function_exists('is_valid_url')) {
    function is_valid_url(string $url = null): bool
    {
        return !empty($url) and filter_var($url, FILTER_VALIDATE_URL);
    }
}

if (!function_exists('is_valid_national_code')) {
    function is_valid_national_code(string $national_code): bool
    {
        if (!preg_match('/^[0-9]{10}$/', $national_code))
            return false;
        for ($i = 0; $i < 10; $i++)
            if (preg_match('/^' . $i . '{10}$/', $national_code))
                return false;
        for ($i = 0, $sum = 0; $i < 9; $i++)
            $sum += ((10 - $i) * intval(substr($national_code, $i, 1)));
        $ret = $sum % 11;
        $parity = intval(substr($national_code, 9, 1));
        if (($ret < 2 && $ret == $parity) || ($ret >= 2 && $ret == 11 - $parity))
            return true;
        return false;
    }
}

if (!function_exists('upload_file')) {
    function upload_file(\Illuminate\Http\UploadedFile $file, int $userId): array
    {
        $curl = curl_init();
        curl_setopt_array($curl, [CURLOPT_URL => base_storage_url(),
            CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => ['file' => new \CURLFILE($file->getRealPath()), 'api_key' => generateStorageJWTToken($userId)],
        ]);
        $response = curl_exec($curl);

        curl_close($curl);

        if ($response == false) {
            throw new RuntimeException('Could not upload the file');
        }

        if (str_contains($response, '<br')) {
            return json_decode(substr($response, strpos($response, '{'), strpos($response, '}', -1)), true) ?? [];
        }

        return json_decode($response, true) ?? [];
    }
}

if (!function_exists('to_persian')) {
    function to_persian(string $number)
    {
        return Lang::toPersian($number);
    }
}

if (!function_exists('can')) {
    function can(string|array $permission, User $user = null, string $guard = null): bool
    {
        if (!auth($guard)->check() and is_null($user)) {
            throw new LSPInvalidData('User is not login');
        }
        if (!is_null($user)) {
            return in_array($permission, $user->permissions);
        }
        return in_array($permission, auth($guard)->user()->permissions);
    }
}

if (!function_exists('core_path')) {
    function core_path(string $name, string $path = '')
    {
        if (is_dir(app_path('Core/' . $name)) or is_file(app_path('Core/' . $name))) {
            return app_path('Core/' . $name) . ($path ? DIRECTORY_SEPARATOR . $path : $path);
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
        return \App\Core\General\Services\Jwt\Jwt::generate($userId, config('filesystems.jwt_secret'));
    }
}

if (!function_exists('FAKER')) {
    function FAKER($random)
    {
        $array = [
            "course" => [
                "متخصص php",
                "متخصص فلاتر",
                "متخصص جاوا‌اسکریپت",
                "متخصص React",
                "متخصص اندروید",
                "متخصص طراحی وب",
                "متخصص UI",
                "متخصص پایتون توسعه وب",
                "متخصص علم داده",
                "متخصص لاراول",
                "الفبای برنامه نویسی",
                "متخصص جاوا",
                "متخصص ASP.NET",
                "متخصص مهندسی داده و بیگ دیتا",
            ],
            "course_icon" => [
                "si-android",
                "si-wordpress-r",
                "si-codepen",
                "si-bootstrap",
                "si-gitlab",
                "si-apple",
                "si-dribbble",
                "si-spotify",
                "si-dropbox",
                "si-behance",
                "si-meta",
                "si-google",
                "si-pinterest-circle",
                "si-paypal",
                "si-twitter",
                "si-twitch",
                "si-tiktok",
                "si-github",
                "si-youtube",
            ],
            "color" => [
                "rgba(51,189,171,1) !important",
                "rgba(71,74,138,1) !important",
                "rgba(251,80,59,1) !important",
                "rgba(249,179,0,1) !important",
                "rgba(0,116,156,1) !important",
                "rgba(50,222,132,1) !important",
                "rgba(228,21,79,1) !important",
                "rgba(48,105,152,1) !important",
                "rgb(164, 69, 12) !important",
                "rgb(89, 89, 89) !important",
                "rgb(134, 21, 228) !important",
                "rgb(232, 25, 0) !important",
                "rgb(151, 25, 96) !important",
                "rgb(38, 170, 145) !important",
            ],
            "price" => [
                "۱۲۰۰,۰۰۰",
                "۹۷۶,۰۰۰",
                "۲,۳۴۵,۰۰۰",
                "۹۰,۰۰۰",
                "۵۴۶,۰۰۰",
                "۱,۲۳۵,۰۰۰",
                "۲۱۳,۰۰۰",
                "۹۵۱,۰۰۰",
                "۱,۷۶۰,۰۰۰",
            ],
            "avatar" => [
                "1.png",
                "2.png",
                "3.png",
                "4.png",
                "5.png",
                "6.png",
                "7.png",
                "8.png",
                "9.png",
                "10.png",
                "11.png",
                "12.png",
                "13.png",
                "14.png",
                "15.png",
                "16.png",
                "17.png",
                "18.png",
                "19.png",
                "20.png",
                "21.png",
                "22.png",
            ],
            "full_name" => [
                "میلاد بسحاق",
                "لقمان آوند",
                "امیر صالحی",
                "سیمین فیاض بخش",
                "حمیدرضا مالمیر",
                "زهرا قرائت",
                "مجید مظاهری",
                "محمد گازری",
                "ریحانه یزدانی",
                "کیوان علی‌محمدی",
                "فائقه نامور",
                "پوریا نادری",
                "حسین شعبانلو",
                "محسن موحد",
                "حدیث پناهی",
            ],
            "email" => [
                "miladboshaghh@gmail.com",
                "avand.loghman@gmail.com",
                "siminfayazbakjsh@gmail.com",
                "mamad.gazori@gmail.com",
                "hamidreza.malmir@gmail.com",
                "majidmaz1373@gmail.com",
                "mamad.gazori78@gmail.com",
                "zahragharaat@gmail.com",
                "k1alimohamadi@gmail.com",
                "hadispanahi@gmail.com",
                "xrayman@gmail.com",
                "mohswnjs@gmail.com",
            ],
            "mobile" => [
                "09168167426",
                "09129290012",
                "09173327782",
                "09132214573",
                "09367748399",
                "09912293992",
                "09210203320",
                "09377339924",
                "09153758392",
                "09176944625",
                "09122348593",
                "09190203865",
                "09392020756",
            ],
            "date" => [
                "۰۲ اردیبهشت ۱۴۰۱",
                "۲۴ اردیبهشت ۱۴۰۱",
                "۲۶ اردیبهشت ۱۴۰۱",
                "۰۵ خرداد ۱۴۰۱",
                "۱۱ خرداد ۱۴۰۱",
                "۱۹ خرداد ۱۴۰۱",
                "۰۲ تیر ۱۴۰۱",
                "۱۵ تیر ۱۴۰۱",
                "۱۷ تیر ۱۴۰۱",
                "۳۱ تیر ۱۴۰۱",
                "۰۱ مرداد ۱۴۰۱",
                "۰۶ مرداد ۱۴۰۱",
                "۱۲ مرداد ۱۴۰۱",
                "۱۹ مرداد ۱۴۰۱",
                "۲۴ مرداد ۱۴۰۱",
                "۰۳ شهریور ۱۴۰۱",
                "۰۷ شهریور ۱۴۰۱",
                "۰۸ شهریور ۱۴۰۱",
                "۲۴ شهریور ۱۴۰۱",
            ],
            "role" => [
                "education_manager",
                "support_manager",
                "product_editor",
                "teacher",
                "super_mentor",
                "mentor",
                "marketing_manager",
                "social_manager",
                "seo_manager",
                "marketing_agent",
                "marketing_member",
                "copywriter",
                "contact_editor",
                "crm_manager",
                "crm_member",
                "call_center",
                "accountant",
                "graphist",
                "ceo",
                "cto",
                "affiliate",
            ],
            "employees_position_fa" => [
                "مدیر مارکتینگ",
                "مدیر منابع انسانی",
                "مدیر سئو",
                "طراح رابط کاربری",
                "گرافیست",
                "مدیر عامل",
                "موسس اصلی",
                "مدیر ارشد فناوری",
                "کارشناس رسانه",
                "فرانت‌اند دولوپر",
                "بک‌اند دولوپر",
                "مدیر شبکه‌های اجتماعی",
                "مدیر فروش",
                "کارشناس دیجیتال مارکتینگ",
                "مدیر تیم پشتیبانی فنی",
                "کارشناس فروش",
                "پشتیبان فنی",
            ],
            "employees_position_en" => [
                "Marketing manager",
                "Human Resources Manager",
                "SEO Manager",
                "User interface designer",
                "Graphic Designer",
                "CEO",
                "founder",
                "Chief Technology Officer",
                "Media expert",
                "Front-end developer",
                "Backend developer",
                "social Manager",
                "Sales Manager",
                "Digital marketing expert",
                "technical support team",
                "Sales Expert",
                "technical support",
            ],
            "department_fa" => [
                "آموزش",
                "فروش",
                "پشتیبانی",
                "مارکتینگ",
                "تولید محتوا",
            ],
            "department_en" => [
                "Education",
                "Sale",
                "Support",
                "Marketing",
                "Content production",
            ],
            "employees_contract" => [
                "قرارداد رسمی",
                "قرارداد موقت",
                "فریلنسر",
            ],
            "competency_name_fa" => [
                "مهارت مذاکره",
                "مهارت فروش",
                "مهارت برنامه نویسی",
            ],
            "competency_name_en" => [
                "Negotiation skills",
                "selling skill",
                "Programming skills",
            ],
            "competency_question" => [
                "بنظر خودتان بزرگ‌ترین نقاط قوت و ضعف‌تان چیست؟",
                "5 سال آینده خود را در چه موقعیتی می‌بینید؟",
                "اگر با تصمیمی مخالف باشید آن را چگونه ابراز می‌کنید؟",
                "بنظر خودتان انسان موفقی هستید؟",
                "چرا شما را استخدام کنیم؟",
                "چرا قصد ترک شغل فعلی خود را دارید؟",
                "دوست دارید محیط کاری شما چگونه باشد؟",
            ],
            "password" => [
                "0%8GJ$4AZ70j",
                "65TK0Y#0IsdJ",
                "loghman!Z3h45",
                "milad72#XW%*!S0",
                "3Pz8X6KgJq^!",
                "7n806x3ew7nr",
                "hamidf284gj35",
                "t379m6102roi",
            ],
            "task_type" => [
                "فروش",
                "مشاوره",
            ],
            "ip" => [
                "162.158.50.101",
                "162.158.50.542",
                "162.158.43.122",
                "162.158.12.323",
                "162.158.67.1256",
            ],
            "coupon_code" => [
                "fetr1401",
                "seven30",
                "milad45only",
                "nowruz1401",
                "loghman-free",
            ],
            "question" => [
                "متغیرها در زبان برنامه نویسی پی اچ پی چه کاربردی دارند؟",
                "فرق بین متغیرهای static با global در پی اچ پی چیست؟",
                "برای تولید عدد تصادفی در PHP چکار می کنیم؟",
                "مفهوم interface در زبان برنامه نویسی پی اچ پی چیست و چگونه استفاده می شود؟",
                "تفاوت Error با Exception در PHP چیست؟",
                "چگونه می ‌توانید به کمک PHP، جزئیات مرورگر وب را به ‌دست آورید؟",
                "چطور می‌ توانید یک دیتابیس MySql را با پی اچ پی ایجاد کنید؟",
            ],
            "lesson" => [
                "آشنایی با اصول و مبانی طراحی",
                "چیدمان و طرح بندی (Layout)",
                "سبک های طراحی (Design Trends)",
                "قوانین تجربه کاربری - گشتالت (UX Principles Gestalt)",
                "الگوهای اسکن محتوا در صفحه (Scanning Patterns)",
                "طراحی بر اساس Grid و Layout",
                "طراحی همزمان و ارسال نظر (Multiplayer & Commenting)",
                "آشنایی با پروتوتایپ و انواع آن - قسمت دوم",
                "پروتوتایپ در Adobe XD - قسمت اول",
                "تعامل و ارتباط با برنامه نویس - قسمت دوم",
                "کلیدهای میانبر",
                "ماسک کردن (Mask)",
                "کامپوننت ها ، Character Style ها و تب Assets",
                "گریدبندی بر اساس Layout و Square",
                "پلاگین ها و معرفی آنها (Plugins)",
                "خروجی گرفتن (Exporting)",
                "معرفی و آشنایی Wireframe",
                "آشنایی با وایرفریم ، انواع آن و ابزارهای مورد نیاز",
                "گردش کاربر (Userflow)",
            ],
            "chapters" => [
                "قدم صفر برنامه‌نویسی: آشنایی با مسیر و پیش‌نیازهای آن",
                "مفاهیم پایه و پروتکل های وب",
                "نصب و راه اندازی بستر برنامه نویسی PHP",
                "آموزش کار با VSCode",
                "آموزش Git",
                "جعبه ابزار PHP",
                "مفاهیم پایگاه داده",
                "آموزش SQL مقدماتی",
                "اتصال به پایگاه داده MySQL با رابط های mysqli و PDO",
                "آشنایی با HTML , CSS و جاوااسکریپت برای استفاده در PHP",
                "آموزش Composer",
                "پروژه 7Map: ثبت و جستجوی لایو لوکیشن ها در نقشه تحت وب (PHP, Javascript & Ajax, MySQL)",
                "شی گرایی در PHP",
                "وب اسکرپینگ در PHP",
                "خطایابی و Error Handling در PHP",
                "آموزش JWT در PHP",
                "تست نویسی در PHP",
                "الگوهای طراحی در PHP",
                "بهینه سازی سرعت لود سایت های تحت PHP و وردپرسی",
            ],
            "cat_fa" => [
                "آموزش",
                "برنامه نویسی",
                "اندروید",
                "پایتون",
                "کودک و نوجوان",
                "ایمیل مارکتینگ",
                "تبلیغات",
                "بازاریابی محتوایی",
            ],
            "cat_en" => [
                "tutorials",
                "programming",
                "asp net",
                "html css",
                "php",
                "android",
                "python",
                "computer games development",
                "webservice",
                "digital marketing",
                "email marketing",
                "content marketing",
            ],
            "cat_slug" => [
                "tutorials",
                "programming",
                "asp-net",
                "html-css",
                "php",
                "android",
                "python",
                "computer-games-development",
                "webservice",
                "digital-marketing",
                "email-marketing",
                "content-marketing",
            ],
            "cat_content" => [
                "آموزش زبان های برنامه نویسی",
                "asp.net|blazor|entity framework|LINQ",
                "خصوصیات فردی که شخص را قادر می سازد تا به طور موثر و هماهنگ با دیگران تعامل داشته باشد.",
                "طراحی محصول|product design",
            ],
            "article" => [
                "چرا میزان نارضایتی کارفرماها از پروژه های نرم افزاری زیاد است؟",
                "اهمیت تمرکز و داشتن یک سبد برای همه تخم مرغ ها!",
                "چگونه با افراد حرفه‌ای ارتباط بگیریم؟ 8 نکته مهم از لقمان آوند",
                "راهنمای جامع شروع برنامه نویسی",
                " چیست؟ همه چیز درباره جاوا اسکریپت و کاربردهای آن",
                "فتوشاپ آنلاین | معرفی 3 ابزار کاربردی ویرایش تصاویر",
                "آموزش سئو : آشنایی با پیش نیازهای یادگیری SEO در سال 2022",
                "آمیخته بازاریابی چیست؟ نگاهی عمیق به تاکتیک یک کسب‌وکار",
                "پرسونا مشتری چیست؟ روش‌های جمع‌آوری پرسونای مشتریان",
                "تحقیقات بازاریابی چیست؟ روشی برای جمع‌آوری اطلاعات بازار و مشتریان",
                "بازاریابی چابک چیست؟ روش پرسرعت و اثربخش بازاریابی ",
                "نیچ مارکتینگ چیست؟ هدف گیری گوشۀ بازار",
                "قیف بازاریابی چیست؟ مدلی برای افزایش فروش سریع",
                "آنالیز SWOT چیست؟ استراتژی جنگ با رقبای پرقدرت",
                "هک رشد یا خلق رشد چیست؟ رشد کسب‌وکار بدون خون‌ریزی",
                "کدام فروشگاه ساز بهتر است؟ ورد پرس تا پرستاشاپ؟",
                "بازاریابی عصبی یا نورومارکتینگ چیست؟ تحولی در دنیای بازاریابی",
                "چگونه یک نام دامنه و سرویس ھاست مناسب انتخاب کنیم؟",
            ],
            "comment" => [
                "درود<br>
ما به تازگی دوره وردپرس 1401 رو آپدیت کردیم و احتمالا اشتباها دوره دیگه ای رو بررسی کردید، چون مبحث قدیمی نداریم! بخصوص که یکی از نقاط قوت سون لرن وردپرس و php هست.<br>
درمورد جامعیت که سوال فرمودید، براساس دوره خودمون مقایسه رو انجام میدم تا بتونید بهتر تصمیم گیری کنید:<br>
سایتی که میفرمایید مباحث بخش مقدمات ورود به دنیای وردپرس/آشنایی با وردپرس و امکانات آن + بخش پلاگین نویسی رو پوشش میده. اما شما برای اینکه به طور رسمی مشغول به کار باشید باید درک خوبی از مفاهیمی مثل api و پایگاه داده داشته باشید و ما این موارد رو توی دوره داریم اما تاجایی که بررسی کردم چنین چیزی در اون دوره نیست. همچنین ما همراه با دوره پشتیبانی و منتورینگ داریم که در اون سایت چنین چیزی پیدا نمیکنید.<br>
باز میتونید با بخش فروش تماس بگیرید احتمالا براتون شرایطی رو درنظر میگیرند که بتونید هردو دوره رو تست کنید و بهتر تصمیم بگیرید.",
                "درود<br>
توصیه میکنم انگلیسی و سرچ کردن در نت رو قوی کنید و یونیتی رو شروع کنید.<br>
منابع خیلی خوبی در همین مقاله معرفی کردیم که میتونید باهاشون شروع کنید و افراد زیادی در اینترنت هستند که میتونند جواب سوالات تون رو بدهند.<br>
مدت زمان یادگیری کاملا به خودتون بررسی داره و نمیتونم زمان دقیقی بهتون بدم.",
                "سلام<br>
ما در حال حاضر دوره بازی سازی برگزار نمی‌کنیم اما بهتون پیشنهاد می‌کنیم در دوره شرکت کنید و ابتدا با مهارت برنامه نویسی و چیستی و چرایی هایش آشنا بشید بعد وارد حوزه بازی سازی بشید.",
                "سلام و درود من میخوام آموزش طراحی سایت یاد بگیرم منتاها چون حس کردم آموزش طراحی سایت شما یکم قدیمی هست نیاز داشتم یکم راهنمایی بشم من با جستجوهایی که انجام دادم حس کردم بهترین آموزش طراحی سایت کدنویسی با وردپرس آموزش طراحی کیت است البته فقط به خاطر جامع بودنش حالا اگه کسی در این دوره شرکت کرده ممنون میشم راهنمایی کنه و از استاتید سون لرن هم درخواست کمک می کنم تا بهترین انتخاب رو انجام بدم ممنون از همه دوستان",
                " با سلام و ممنون  از سایت خوبتون . من میخواستم برنامه ای بنویسم که رویداد هایی که در چهار روز قبل و چهار روز بعد یادداشت شده هستند رو به صورت پیغام به کاربر نمایش بده.این برنامه رو فقط با js , html , css  میتونم بسازم یا نیاز به یک برنامه دیگه ای هم هست ؟",
                "سلام وقت بخیر<br>
من دانشجوی رشته برق ترم دوم هستم ولی درواقع به حوزه هوش مصنوعی علاقه دارم در کنار اون به iot هم علاقه مند بودم و میخواستم هر دو رو یاد بگیرم برای همین برق برداشتم و ارشد هم هوش مصنوعی بردارم<br>
تا الان چیز هایی که بلدم :<br>
زبان انگلیسی : متوسط به بالا تقریبا<br>
لینوکس : lpic 1 و از ادیتور vim استفاده میکنم و برای پایتون و سی و سی پلاس پلاس کافیگش کردم<br>
الگوریتم و فلوچارت : متوسط<br>
زبان سی و پایتون هم چندبار شروع کردم ولی ناقص ول کردم ولی بیسیکشون رو بلدم<br>
الان بازم بین دو راهی گیر کردم که کدوم زبان برنامه نویسی رو اول یاد بگیرم<br>
سی یا پایتون ؟ از طرفی پایتون فیدبک سریع میده و از طرفی سی هم دید خوب و برای embedded system بدرد بخوره الان پیشنهادتون چیه ؟ کدومو یاد بگیرم ؟ غیر از اینا چیا بهتره یاد بگیرم ؟ ممنون میشم راهنمایی کنید",
                "ممنون از شما بخاطر این همه تلاش و آموزش هاتون",
                "سلام وقت بخیر من ۲۰ سالمه و دیپلم انسانی دارم و درحال حاضر سربازم و سال دیگه تموم میشه به بازی سازی علاقه دارم خواستم بپرسم چطور و از کجا میتونم<br>
شروع کنم راهنمایی کنید ممنون میشم",
                "ممنون از مقاله خوبتون",
            ],
            "process" => [
                "سرنخ",
                "درحال مذاکره",
                "در انتظار پرداخت",
                "موفق",
                "ناموفق",
                "درحال بررسی",
                "بررسی فرم‌ها",
                "نظرسنجی",
                "تحلیل اطلاعات",
                "بازبینی",
                "مصاحبه حضوری",
            ],
            "career-path-fa" => [
                "فرانت‌اند دولوپر",
                "فول‌استک دولوپر پایتون",
                "فریلنسر طراحی رابط کاربری",
                "فول‌استک دولوپر اندروید",
            ],
            "career-path-en" => [
                "frontEnd developer",
                "python fullStack developer",
                "ui designer freelancer",
                "android fullStack developer",
            ],
            "address" => [
                "استان تهران، جاده شهرک صنعتی گلگون، خیابان 1 شمالی",
                "استان تهران، تهران، امیرآباد، مجتمع کوی دانشگاه تهران",
                "استان خراسان رضوی، مشهد، رده، بلوار طبرسی شمالی، طبرسی شمالی 9، حسینی 3 - عباس زاده 4",
                "استان خراسان رضوی، مشهد، الهیه، بلوار الهیه",
                "استان اصفهان، اصفهان، ابن سینا، باغ دردشت، مهر",
                "استان اصفهان، اصفهان، سید احمدیان، احمد آباد، شهید محمودی، خطیبی نژاد",
                "استان یزد، یزد، آزاد شهر، فلکه چهارم آزادشهر، بلوار واعظ، خیابان ولایت",
                "استان یزد، یزد، مهدی آباد، صحرا، معراج",
                "استان فارس، شیراز، فرگاز، بلوار عدالت جنوبی، عدالت جنوبی 54",
                "استان فارس، شیراز، احمدی جنوبی - ارتش، بلوار ارتش",
            ],
            "survey" => [
                "فرم ثبت‌نام",
                "فرم نظرسنجی همایش",
                "فرم پیشنهاد‌ها",
                "فرم ثبت‌نام رویداد",
                "فرم دریافت سفارش کار",
                "فرم تماس با ما",
                "دریافت بازخورد در مورد وب‌سایت",
                "پرسشنامه رضایت‌سنجی کارکنان",
                "فرم استخدام",
                "دریافت بازخورد درباره مدیران",
                "بازخورد در مورد نام محصول",
            ],
            "survey_question" => [
                "در چه صنعتی مشغول به کار هستید؟",
                "بزرگترین چالش‌های پیش‌روی سازمان چیست؟",
                "کدام کانال ارتباطی را ترجیح می‌دهید؟",
                "در حوزه‌ کاری، استفاده از کدام شبکه‌های اجتماعی را ترجیح می‌دهید؟",
                "چه وب‌سایت‌هایی را روزانه دنبال می‌کنید؟",
                "از آخرین اخبار حوزه کاری و تخصصی خود چگونه مطلع می‌شوید؟",
                "عنوان شغلی شما چیست؟",
                "یک روز کاری را معمولا صرف چه کارهایی می‌کنید؟",
            ],
            "quiz" => [
                "آزمون درس پایگاه داده",
                "آزمون درس تایپوگرافی",
                "آزمون درس متغیرها",
                "آزمون درس حلقه‌ها",
                "آزمون درس json",
            ],
            "candidate" => [
                "مسیر شغلی طراح رابط کاربری",
                "مسیر شغلی برنامه‌نویس اندروید",
                "مسیر شغلی فریلنسر وب",
            ],
            "theme" => [
                "تم دارک مود",
                "تم لایت مود",
                "تم شبنم آبی عمیق",
                "تم تابستان اسپلش",
                "تم جزر و مد"
            ],
            "icon" => [
                "si-user-square-r",
                "si-folder-r",
                "si-image-3-r",
                "si-video-library-r",
                "si-email-r",
                "si-comment-r",
            ],
            "feedback" => [
                "خیلی جلسه خوبی بود واقعا ممنونم از استاد",
                "محتوای دوره همون چیزی بود که میخواستم",
                "ممنونم استاد",
                "خیلی خلاصه توضیح داده شد",
                "لطفا تایم جلسات رو کوتاه تر کنید",
            ],
            "country" => [
                [
                    'name_fa' => 'ایران',
                    'name_en' => 'iran',
                    'flag' => 'ir.svg'
                ],
                [
                    'name_fa' => 'جمهوری چک',
                    'name_en' => 'czech republic',
                    'flag' => 'cz.svg'
                ],
                [
                    'name_fa' => 'برزیل',
                    'name_en' => 'brazil',
                    'flag' => 'br.svg'
                ],
                [
                    'name_fa' => 'استرالیا',
                    'name_en' => 'australia',
                    'flag' => 'au.svg'
                ],
                [
                    'name_fa' => 'آلبانی',
                    'name_en' => 'albania',
                    'flag' => 'al.svg'
                ],
                [
                    'name_fa' => 'چین',
                    'name_en' => 'china',
                    'flag' => 'cn.svg'
                ],
                [
                    'name_fa' => 'سوئیس',
                    'name_en' => 'cwitzerland',
                    'flag' => 'ch.svg'
                ],
                [
                    'name_fa' => 'افغانستان',
                    'name_en' => 'afghanistan',
                    'flag' => 'af.svg'
                ],
            ],
            "browser" => [
                [
                    'name_fa' => 'فایرفاکس',
                    'name_en' => 'firefox',
                    'flag' => 'firefox.svg'
                ],
                [
                    'name_fa' => 'گوگل کروم',
                    'name_en' => 'google chrome',
                    'flag' => 'google-chrome.svg'
                ],
                [
                    'name_fa' => 'سافاری',
                    'name_en' => 'safari',
                    'flag' => 'safari.svg'
                ],
                [
                    'name_fa' => 'اپرا',
                    'name_en' => 'opera',
                    'flag' => 'opera.svg'
                ],
            ],
            "device" => [
                [
                    'name_fa' => 'موبایل',
                    'name_en' => 'mobile',
                    'flag' => 'mobile.svg'
                ],
                [
                    'name_fa' => 'تبلت',
                    'name_en' => 'tablet',
                    'flag' => 'tablet.svg'
                ],
                [
                    'name_fa' => 'لپ‌تاپ',
                    'name_en' => 'laptop',
                    'flag' => 'laptop.svg'
                ],
                [
                    'name_fa' => 'کامپیوتر',
                    'name_en' => 'computer',
                    'flag' => 'computer.svg'
                ],
            ],
        ];

        return $array[$random][array_rand($array[$random], 1)];
    }
}

if (!function_exists('routes')) {
    function routes()
    {
        return include __DIR__ . '/menu.php';
    }
}

if (!function_exists('PERSIAN_NUMBER')) {
    function PERSIAN_NUMBER($num)
    {
        $persian_num_array = [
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
        ];
        $translated_num = '';
        $temp_array = [];
        while ($num > 0) {
            array_push($temp_array, $num % 10);
            $num = intval($num / 10);
        }
        foreach ($temp_array as $val) {
            $translated_num .= $persian_num_array[array_pop($temp_array)];
        }

        return $translated_num;
    }
}

if (!function_exists('COLOR_MAKER')) {
    function COLOR_MAKER()
    {
        return '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('COLOR_MAKER_LIGHT')) {
    function COLOR_MAKER_LIGHT()
    {
        return "hsl(" . rand(0, 359) . ",50%,87%)";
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
        if (is_null($key)) {
            return app('setting');
        }

        if (is_array($key)) {
            return app('setting')->set($key);
        }

        try {
            return app('setting')->get($key, $default);
        } catch (\PDOException $e) {
            return $default;
        }
    }
}

if (!function_exists('storage_url')) {
    function storage_url($uri)
    {
        return Storage::url($uri);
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
        $currentHostUrl = parse_url(request()->url(), PHP_URL_HOST);
        $foreignHostUrl = null;
        if (isset($_ENV['CORE_URL'])) {
            $foreignHostUrl = parse_url($_ENV['CORE_URL'], PHP_URL_HOST);
        } elseif (!is_null(setting('client_url'))) {
            $foreignHostUrl = parse_url(setting('client_url'), PHP_URL_HOST);
        }

        if (is_null($currentHostUrl) || is_null($foreignHostUrl) || $currentHostUrl == $foreignHostUrl) {
            return '';
        }

        $urlParts = explode('.', $currentHostUrl);
        $topLevelDomain = end($urlParts);
        $secondLevelDomain = $urlParts[count($urlParts) - 2] ?? '';
        if (empty($secondLevelDomain)) {
            return '';
        }

        // Example: .7learn.com
        return ".$secondLevelDomain.$topLevelDomain";
    }
}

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
    function get_required_registration_fields()
    {
        $requiredRegistrationFields = json_decode(setting('required_registration_fields'), true);

        return !is_array($requiredRegistrationFields) || empty($requiredRegistrationFields) ?
            config('platform.default_required_registration_fields') : $requiredRegistrationFields;
    }
}

if (!function_exists('get_verification_fields')) {
    function get_verification_fields()
    {
        $verificationFields = json_decode(setting('verification_fields'), true);

        return $verificationFields ?? [];
    }
}

if (!function_exists('auth_label')) {
    function auth_label()
    {
        $userLoginFields = get_user_login_fields();
        $usernameLabel = setting('username_label');
        $availableUserLoginFields = config('platform.available_user_login_fields');
        $text = '';
        foreach ($userLoginFields as $field) {
            if ($field == 'username') {
                $trans = $usernameLabel ?? ($availableUserLoginFields[$field] ?? $field);
            } else {
                $trans = $availableUserLoginFields[$field] ?? $field;
            }
            if (empty($text)) {
                $text .= $trans;
                continue;
            }
            $text .= " یا $trans";
        }

        return $text;
    }
}

if (!function_exists('do_shortcode')) {
    function do_shortcode(?string $content): string
    {
        if (is_null($content) || empty($content)) {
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
    function nice_price(int $tooman, string $format = '%.1f %s', bool $summary = false)
    {
        if ($tooman >= 1000000000000) {
            $digit = round($tooman / 1000000000000, 1);
            $string = 'هزار میلیارد تومان';
            $summaryString = 'ه.م.ت';
        } elseif ($tooman >= 1000000000) {
            $digit = round($tooman / 1000000000, 1);
            $string = 'میلیارد تومان';
            $summaryString = 'میلیارد.ت';
        } elseif ($tooman >= 1000000) {
            $digit = round($tooman / 1000000, 1);
            $string = 'میلیون تومان';
            $summaryString = 'م.ت';
        } elseif ($tooman >= 1000) {
            $digit = round($tooman / 1000, 1);
            $string = 'هزار تومان';
            $summaryString = 'ه.ت';
        } else {
            $digit = 0;
            $string = 'تومان';
            $summaryString = 'ت';
        }
        if (floor($digit) === $digit || $digit === 0) {
            $format = str_replace('%.1f', '%d', $format);
        }

        return to_persian(sprintf($format, $digit, $summary ? $summaryString : $string));
    }
}

if (!function_exists('nice_date')) {
    function nice_date($date, string $pattern = '%d %B Y'): string
    {
        return to_persian(verta($date)->format($pattern));
    }
}

if (!function_exists('nice_remaining_time')) {
    function nice_remaining_time(string|\Carbon\Carbon|Carbon $date): string
    {
        if (is_string($date)) {
            $date = Carbon::parse($date);
        }

        return to_persian($date->diffForHumans());
    }
}

if (!function_exists('remove_shared_cookie')) {
    function remove_shared_cookie(string $cookieName)
    {
        setcookie($cookieName, '', time() - 3600, '/', get_cookie_domain(), App::isProduction());
    }
}

if (!function_exists('client_url')) {
    function client_url($path = '')
    {
        $base = rtrim(setting('client_url'), '/');
        $path = ltrim($path, '/');

        return "$base/$path";
    }
}

if (!function_exists('getUrlHost')) {
    function getUrlHost(string $url): string
    {
        return parse_url($url)['host'] ?? '';
    }
}

if (!function_exists('getUrlWithoutProtocol')) {
    function getUrlWithoutProtocol(string $url): string
    {
        $url = str_replace('http://', '', $url);
        $url = str_replace('https://', '', $url);

        return $url;
    }
}

if (!function_exists('getFavIcon')) {
    function getFavIcon(string $name, string $folder): string
    {
        $name = strtolower($name);
        $extension = $folder == 'referrers' ? 'ico' : 'svg';
        $file = public_path("img/icons/$folder/$name.$extension");
        if (!file_exists($file)) {
            return asset("img/icons/$folder/default.$extension");
        }

        return asset("img/icons/$folder/$name.$extension");
    }
}

if (!function_exists('newLabel')) {
    function newLabel(): string
    {
        return Coupon::newLabel();
    }
}
if (!function_exists('flat_descendants')) {
    function flat_descendants($model, $key = null, $descendName = "children_nodes")
    {
        $result = [];
        foreach ($model[$descendName] as $child) {
            $result[] = is_null($key) ? $child : $child[$key];
            if ($child[$descendName]) {
                $result = array_merge($result, flat_descendants($child, $key, $descendName));
            }
        }
        return $result;
    }
}
