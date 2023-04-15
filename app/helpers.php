<?php

use App\Modules\HR\Shared\Entities\Employee;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\PersonalAccessToken;

if (!function_exists('has_access')) {
    function has_access(string $permission, string $module, \App\Core\User\Entities\User $user = null): bool
    {
        if (!is_null($user)) {
            $userPermissions = $user->permissions ?? [];
        } else {
            $user = \App\Core\User\Facades\UserService::user();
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
    function is_valid_email(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
}

if (!function_exists('is_valid_mobile')) {
    function is_valid_mobile(string $mobile): bool
    {
        return preg_match("/((\+98|0)?9\d{9})|((\+)?\d{10,12})/", $mobile);
    }
}

if (!function_exists('current_user')) {
    function current_user(): ?\App\Core\User\Entities\User
    {
        $currentUser = Cache::get('current_user');
        if (isset($_COOKIE['token']) and !is_null($currentUser)) {
            return Cache::get('current_user');
        } elseif (isset($_COOKIE['token']) and is_null($currentUser)) {
            $currentUser = PersonalAccessToken::findToken($_COOKIE['token'])?->tokenable;
            if (is_null($currentUser)) {
                return null;
            }

            Cache::forever('current_user', $currentUser);
            Cache::forever('is_employee', Employee::where('user_id', $currentUser->id)->count());

            return $currentUser;
        } else {
            return null;
        }
    }
}

if (!function_exists('upload_file')) {
    function upload_file(\Illuminate\Http\UploadedFile $file, int $userId): array
    {
        $curl = curl_init();
        curl_setopt_array($curl, [CURLOPT_URL => config('services.uploader.url'),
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
        return \App\Core\General\Utilities\Lang::toPersian($number);
    }
}

if (!function_exists('can')) {
    function can(string|array $permission, \App\Core\User\Entities\User $user = null, string $guard = null): bool
    {
        if (!auth($guard)->check() and is_null($user)) {
            throw new InvalidArgumentException('User is not login');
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

if (!function_exists('front_view')) {
    function front_view($view = null, $data = [], $mergeData = [])
    {
        return view(sprintf("front.%s.%s", config('theme.front'), $view), $data, $mergeData);
    }
}

if (!function_exists('front_asset_url')) {
    function front_asset_url($path, $secure = null)
    {
        return asset(sprintf("front/%s/%s", config('theme.front'), $path), $secure);
    }
}

if (!function_exists('site_url')) {
    function site_url(string $uri)
    {
        return url($uri);
    }
}

if (!function_exists('app_view')) {
    function app_view($view = null, $data = [], $mergeData = [])
    {
        return view(sprintf("app.%s.%s", config('theme.app'), $view), $data, $mergeData);
    }
}

if (!function_exists('app_asset_url')) {
    function app_asset_url($path, $secure = null)
    {
        return asset(sprintf("app/%s/%s", config('theme.app'), $path), $secure);
    }
}

if (!function_exists('app_url')) {
    function app_url(string $uri)
    {
        return url(sprintf("%s/%s", 'app', $uri));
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
        ];

        return $array[$random][array_rand($array[$random], 1)];
    }
}

if (!function_exists('routes')) {
    function routes()
    {
        return [
            "داشبورد" => [
                ["icon" => "si-user-r", "title" => "کاربران", "url" => route('core.user.list'), 'access' => '', 'module' => ''],
                ["icon" => "si-shield-r", "title" => "نقش ها", "url" => route('core.role.list')],
                ["icon" => "si-share-r", "title" => "دسته بندی ها", "url" => route('core.term.list', ['type' => 'category'])],
                ["icon" => "si-tag-2-r", "title" => "برچسب ها", "url" => route('core.term.list', ['type' => 'tag'])],
                ["icon" => "si-folder-r", "title" => "فایل منیجر", "url" => route('core.file.manager.list')],
                ["icon" => "si-webcam-r", "title" => "جلسات", "url" => route('core.meet.list')],
                ["icon" => "si-user-square-r", "title" => "پرسونا", "url" => route('core.persona.list')],
                ["icon" => "si-monitor-r", "title" => "اکشن لاگ", "url" => route('core.action.log.list')],
                ["icon" => "si-link-2-r", "title" => "لینک شورتنر", "url" => route('core.shortlinks.list')],
                ["icon" => "si-calendar-note-r", "title" => "تقویم کاری", "url" => route('core.work.calendar')],
                ["icon" => "si-calendar-dates-r", "title" => "wp importer", "url" => route('core.wp.importer')],
                ["icon" => "si-megaphone-r", "title" => "اطلاع رسانی", "url" => route('core.notificationMessage.list')],
                ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('core.reports')],
                ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'core'])],
            ],
            "وبلاگ" => [
                ["icon" => "si-chart-bar-r", "title" => "مقالات", "url" => route('cms.post.list')],
                ["icon" => " si-note-text-r", "title" => "برگه ها", "url" => route('cms.post.list', ['type' => 'page'])],
                ["icon" => "si-calendar-note-r", "title" => "تقویم محتوا", "url" => route('cms.content.calendar.list')],
                ["icon" => "si-comment-text-r", "title" => "نظرات", "url" => route('core.comment.list', ['et' => 'post'])],
                ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('cms.reports')],
                ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'CMS'])],
            ],
            "آموزش" => [
                ["icon" => "si-video-queue-r", "title" => "محصولات", "url" => route('lms.product.list')],
                ["icon" => "si-layers-r", "title" => "مسیر شغلی", "url" => route('lms.career-path.list')],
                ["icon" => "si-users-r", "title" => "دانشجویان", "url" => route('lms.enrollment.list')],
                ["icon" => "", "title" => "تمرینات", "url" => route('lms.kata.list')],
                ["icon" => "", "title" => "آزمون ها", "url" => route('lms.quiz.list')],
                ["icon" => "si-users-r", "title" => "مدرسین", "url" => route('lms.teacher.list')],
                ["icon" => "", "title" => "منتورها", "url" => route('lms.mentor.list')],
                ["icon" => "", "title" => "کنترل کیفیت", "url" => route('lms-qc-list')],
                ["icon" => "", "title" => "ریویوها", "url" => route('lms.review.list')],
                ["icon" => "", "title" => "مدارک", "url" => route('lms-document-list')],
                ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('lms-reports')],
                ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'LMS'])],
            ],
            "پشتیبانی" => [
                ["icon" => "si-book-open-r", "title" => "تاپیک ها", "url" => route('support.topic.list')],
                ["icon" => "si-book-open-r", "title" => "جامعه ها", "url" => route('support.community.list')],
                ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('support.reports')],
                ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'Support'])],
            ],
            "مارکتینگ" => [
                ["icon" => "", "title" => "کد تخفیف", "url" => route('marketing-coupon-list')],
                ["icon" => "", "title" => "کمپین ها", "url" => route('marketing-campaign-list')],
                ["icon" => "", "title" => "پیج بیلدر", "url" => route('marketing-page-builder-list')],
                ["icon" => "", "title" => "مدیریت بنرها", "url" => route('marketing-banner-list')],
                ["icon" => "", "title" => "باشگاه مشتریان", "url" => route('marketing-customer-club-list')],
                ["icon" => "", "title" => "اتومیشن", "url" => route('marketing-automation-list')],
                ["icon" => "", "title" => "لینک پرداخت مستقیم", "url" => ''],
                ["icon" => "", "title" => "قلاب ها", "url" => route('cms.post.list')],
                ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('marketing-reports')],
                ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'CMS'])],
            ],
            "سفارش‌ها" => [
                ["icon" => "si-shopping-cart-r", "title" => "سفارشات", "url" => route('salesflow.cart.list')],
                ["icon" => "si-procent-circle-r", "title" => "کدهای تخفیف", "url" => route('salesflow.coupon.list')],
                ["icon" => "si-dollar-circle-r", "title" => "پراداخت ها", "url" => route('salesflow.payment.list')],
                ["icon" => "si-ticket-r", "title" => "درگاه ها", "url" => route('salesflow.gateway.list')],
                ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => '#'],
                ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'SalesFlow'])],
            ],
            "مالی و حسابداری" => [
                ["icon" => "", "title" => "اسناد حسابداری", "url" => route('accounting.document.list')],
                ["icon" => "", "title" => "درختواره حساب‌ها", "url" => route('accounting.node.list')],
                ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => '#'],
                ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'Accounting'])],
            ],
            "پایگاه دانش سازمان" => [
                ["icon" => "si-book-open-r", "title" => "پایگاه دانش", "url" => route('okb.topic.list')],
                ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('okb.reports')],
                ["icon" => "si-layers-r", "title" => "تایپ ها", "url" => route('core.entityCustomTypes.list', ['et' => 'OKBTopic'])],
                ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'OKB'])],
            ],
            "ساختار سازمانی" => [
                ["icon" => "si-home-r", "title" => "مدیریت سازمان‌ها", "url" => route('app.organization.list')],
                ["icon" => "si-users-r", "title" => "ثبت نامی‌ها", "url" => '#'],
                ["icon" => "si-shopping-cart-2-r", "title" => "خرید جدید", "url" => '#'],
                ["icon" => "si-newspaper-r", "title" => "گزارشات", "url" => '#'],
                ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'Organization'])],
            ],
            "منابع انسانی" => [
                ["icon" => "si-user-r", "title" => "کارکنان", "url" => route('hr.employees.list')],
                ["icon" => "si-briefcase-r", "title" => "عناوین شغلی", "url" => route('hr.position.list')],
                ["icon" => "si-share-r", "title" => "چارت سازمانی", "url" => route('hr.organizational.chart.list')],
                ["icon" => "si-box-r", "title" => "تیم‌ها", "url" => route('hr.team.list')],
                ["icon" => "si-award-r", "title" => "شایستگی‌ها", "url" => route('hr.competency.list')],
                ["icon" => "", "title" => "پایگاه جذب", "url" => route('hr-recruitment-list')],
                ["icon" => "", "title" => "سیبا", "url" => route('hr-siba-list')],
                ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('hr-reports')],
                ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'HR'])],
            ],
            "فرایندها" => [
                ["icon" => "si-clipboard-text-r", "title" => "کارهای من", "url" => route('bpm.task.list')],
                ["icon" => "si-activity-r", "title" => "فرایندها", "url" => route('bpm.workflow.list')],
                ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('bpm.reports')],
                ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'BPM'])],
            ],
            "گیمیفیکیشن" => [
                ["icon" => "si-dollar-r", "title" => "واحد‌های امتیازی", "url" => route('gamification.unit.list')],
                ["icon" => "si-award-r", "title" => "نشان‌ها", "url" => route('gamification.badge.list')],
                ["icon" => "si-gift-r", "title" => "هدایا", "url" => route('gamification.gift.list')],
                ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('gamification-reports')],
                ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'Gamification'])],
            ],
            "پرسشنامه" => [
                ["icon" => "si-comment-text-r", "title" => "پرسشنامه‌ها", "url" => route('survey.list')],
                ["icon" => "si-comment-2-text-r", "title" => "پاسخنامه‌ها", "url" => route('survey.answer.list')],
                ["icon" => "si-box-r", "title" => "کاندیدا‌ها", "url" => route('survey.candidate.list')],
            ],
            "پلتفرم" => [
                ["icon" => "si-file-agreement-r", "title" => "تنظیمات پروژه", "url" => route('core.setting', ['module' => 'Platform'])],
                ["icon" => "si-brush-r", "title" => "تنظیمات ظاهری", "url" => route('platform.appearance')],
                ["icon" => "si-chart-column-r", "title" => "مانیتورینگ", "url" => route('platform.monitoring.management')],
                ["icon" => "si-fire-r", "title" => "رویدادها", "url" => route('platform.event.list')],
                ["icon" => "si-box-r", "title" => "مدیریت ماژول‌ها", "url" => route('platform.module.management')],
                ["icon" => "si-wrench-r", "title" => "مدیریت تنظیمات", "url" => route('platform.setting.management')],
            ],
        ];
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
