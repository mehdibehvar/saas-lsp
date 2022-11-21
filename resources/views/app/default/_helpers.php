<?php
function ASSETS_URL($path = ''){
    if(stripos($_SERVER['HTTP_HOST'],'7learn') !== false)
        return "http://".$_SERVER['HTTP_HOST']."/projects/ada-static/assets/$path";
    return "http://".$_SERVER['HTTP_HOST']."/assets/$path";
}

function site_url($path = ''){
    if(stripos($_SERVER['HTTP_HOST'],'7learn') !== false)
        return "http://".$_SERVER['HTTP_HOST']."/projects/ada-static/$path";
    return "http://".$_SERVER['HTTP_HOST']."/$path";
}

function VIEW_PATH($path = ''){
    return 'views/'.$path;
}

function FAKER($random){
    $array = array(
        "course" => array(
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
        ),
        "course_icon" => array(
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
            "si-youtube"
        ),
        "color" => array(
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
            "rgb(38, 170, 145) !important"
        ),
        "price" => array(
            "۱۲۰۰,۰۰۰",
            "۹۷۶,۰۰۰",
            "۲,۳۴۵,۰۰۰",
            "۹۰,۰۰۰",
            "۵۴۶,۰۰۰",
            "۱,۲۳۵,۰۰۰",
            "۲۱۳,۰۰۰",
            "۹۵۱,۰۰۰",
            "۱,۷۶۰,۰۰۰",
        ),
        "avatar" => array(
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
            "22.png"
        ),
        "full_name" => array(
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
            "حدیث پناهی"
        ),
        "email" => array(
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
            "mohswnjs@gmail.com"
        ),
        "mobile" => array(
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
            "09392020756"
        ),
        "date" => array(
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
            "۲۴ شهریور ۱۴۰۱"
        ),
        "role" => array(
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
            "affiliate"
        ),
        "password" => array(
            "0%8GJ$4AZ70j",
            "65TK0Y#0IsdJ",
            "loghman!Z3h45",
            "milad72#XW%*!S0",
            "3Pz8X6KgJq^!",
            "7n806x3ew7nr",
            "hamidf284gj35",
            "t379m6102roi"
        ),
        "task_type" => array(
            "فروش",
            "مشاوره"
        ),
        "ip" => array(
            "162.158.50.101",
            "162.158.50.542",
            "162.158.43.122",
            "162.158.12.323",
            "162.158.67.1256"
        ),
        "coupon_code" => array(
            "fetr1401",
            "seven30",
            "milad45only",
            "nowruz1401",
            "loghman-free"
        ),
        "question" => array(
            "دکمه شروع تمرین کجاست؟",
            "انتقاد نسبت به این دوره",
            "نشان ندادن زیر منو در زمان hover کردن",
            "جلوگیری از خواندن آدرس ایمیل توسط ربات های email crawler",
            "کاهش و افزایش شتاب و سرعت انیمیشن",
            "اضافه نشدن یک قسمت از ویدئو در هنگام ادیت",
            "فرق مدیر محصول و مالک محصول چی هست؟",
            "خطا هنگام ران کردن پروژه"
        ),
        "lesson" => array(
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
            "گردش کاربر (Userflow)"
        ),
        "cat_fa" => array(
            "آموزش",
            "برنامه نویسی",
            "اندروید",
            "پایتون",
            "کودک و نوجوان",
            "ایمیل مارکتینگ",
            "تبلیغات",
            "بازاریابی محتوایی"
        ),
        "cat_en" => array(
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
            "content marketing"
        ),
        "cat_slug" => array(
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
            "content-marketing"
        ),
        "cat_content" => array(
            "آموزش زبان های برنامه نویسی",
            "asp.net|blazor|entity framework|LINQ",
            "خصوصیات فردی که شخص را قادر می سازد تا به طور موثر و هماهنگ با دیگران تعامل داشته باشد.",
            "طراحی محصول|product design"
        ),
        "article" => array(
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
            "چگونه یک نام دامنه و سرویس ھاست مناسب انتخاب کنیم؟"
        ),
        "comment" => array(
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
            "ممنون از مقاله خوبتون"
        ),
        "process" => array(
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
            "مصاحبه حضوری"
        ),
    );
    return $array[$random][array_rand($array[$random], 1)];
}

function Routes(){
    return array(
        "داشبورد (هسته)" => array(
            ["icon" => "si-user-r", "title" => "کاربران", "url" => "views/dashboard/customers/users"],
            ["icon" => "si-shield-r", "title" => "نقش ها", "url" => "views/dashboard/management/roles"],
            ["icon" => "", "title" => "دسته بندی ها", "url" => "views/dashboard/cms/category"],
            ["icon" => "si-folder-r", "title" => "فایل منیجر", "url" => "views/dashboard/cms/media"],
            ["icon" => "si-webcam-r", "title" => "جلسات (رویدادها)", "url" => "views/dashboard/education/events"],
            ["icon" => "si-user-square-r", "title" => "پرسونا", "url" => "views/dashboard/cms/persona"],
            ["icon" => "si-monitor-r", "title" => "اکشن لاگ", "url" => "views/dashboard/core/action_log"],
            ["icon" => "si-link-2-r", "title" => "لینک شورتنر", "url" => "views/dashboard/core/link_shorter"],
            ["icon" => "si-calendar-dates-r", "title" => "تقویم کاری", "url" => "views/dashboard/core/work_calendar"],
            ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => "views/dashboard/setting"]
        ),
        "وبلاگ" => array(
            ["icon" => "", "title" => "مقالات", "url" => "views/dashboard/cms/post"],
            ["icon" => "", "title" => "برگه ها", "url" => "views/dashboard/cms/pages"],
            ["icon" => "", "title" => "قلاب ها", "url" => "views/dashboard/cms/hooks"],
            ["icon" => "", "title" => "نظرات", "url" => "views/dashboard/cms/comment"],
            ["icon" => "", "title" => "گزارشات", "url" => "views/dashboard/cms/reports"],
            ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => "views/dashboard/setting"]
        ),
        "آموزش" => array(
            ["icon" => "", "title" => "محصولات", "url" => "views/dashboard/products/all-products.php"],
            ["icon" => "", "title" => "دانشجویان", "url" => "views/dashboard/customers/enrollments"],
            ["icon" => "", "title" => "تمرینات", "url" => "views/dashboard/lms/practice"],
            ["icon" => "", "title" => "آزمون ها", "url" => "views/dashboard/lms/tests"],
            ["icon" => "", "title" => "مدرسین", "url" => "views/dashboard/education/teachers"],
            ["icon" => "", "title" => "منتورها", "url" => "views/dashboard/education/mentors"],
            ["icon" => "", "title" => "کنترل کیفیت", "url" => "views/dashboard/lms/qc"],
            ["icon" => "", "title" => "ریویوها", "url" => "views/dashboard/education/reviews"],
            ["icon" => "", "title" => "مدارک", "url" => "views/dashboard/lms/documents"],
            ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => "views/dashboard/setting"],
        ),
        "پشتیبانی" => array(
            ["icon" => "", "title" => "تاپیک ها", "url" => "views/dashboard/support"],
            ["icon" => "", "title" => "گزارشات", "url" => "views/dashboard/support/reports"],
            ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => "views/dashboard/support/setting"]
        ),
        "مارکتینگ" => array(
            ["icon" => "", "title" => "کد تخفیف", "url" => "views/dashboard/customers/coupons"],
            ["icon" => "", "title" => "کمپین ها", "url" => "views/dashboard/marketing/campaign"],
            ["icon" => "", "title" => "پیج بیلدر", "url" => "views/dashboard/marketing/page-builder"],
            ["icon" => "", "title" => "مدیریت بنرها", "url" => "views/dashboard/marketing/banners"],
            ["icon" => "", "title" => "باشگاه مشتریان", "url" => "views/dashboard/marketing/club"],
            ["icon" => "", "title" => "اتومیشن", "url" => "views/dashboard/marketing/automation"],
            ["icon" => "", "title" => "لینک پرداخت مستقیم", "url" => "views/dashboard/marketing/direct-payment-link"],
            ["icon" => "", "title" => "اطلاع رسانی", "url" => "views/dashboard/marketing/notification"],
            ["icon" => "", "title" => "گزارشات", "url" => "views/dashboard/marketing/reports"],
            ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => "views/dashboard/marketing/setting"]
        ),
        "سفارش‌ها" => array(
            ["icon" => "", "title" => "سبدهای خرید", "url" => "views/dashboard/baskets"],
            ["icon" => "", "title" => "سفارشات", "url" => "views/dashboard/customers/carts"],
            ["icon" => "", "title" => "پراداخت ها", "url" => "views/dashboard/orders/payments"],
            ["icon" => "", "title" => "فاکتورها", "url" => "views/dashboard/orders/factors"],
            ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => "views/dashboard/orders/setting"]
        ),
        "مالی و حسابداری" => array(
            ["icon" => "", "title" => "حقوق کارکنان", "url" => "views/dashboard/accounting/Staff_salaries"],
            ["icon" => "", "title" => "لیست تراکنش ها", "url" => "views/dashboard/management/transactions"],
            ["icon" => "", "title" => "گزارشات", "url" => "views/dashboard/accounting/reports"],
            ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => "views/dashboard/accounting/setting"]
        ),
        "پایگاه دانش سازمان" => array(
            ["icon" => "", "title" => "پایگاه دانش", "url" => "views/dashboard/kbo"],
            ["icon" => "", "title" => "گزارشات", "url" => "views/dashboard/kbo/reports"],
            ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => "views/dashboard/kbo/setting"]
        ),
        "منابع انسانی" => array(
            ["icon" => "", "title" => "چارت سازمانی", "url" => "views/dashboard/hr/organizational_chart"],
            ["icon" => "", "title" => "کارکنان", "url" => "views/dashboard/hr/staff"],
            ["icon" => "", "title" => "پایگاه استخدامی", "url" => "views/dashboard/hr/recruitment_base"],
            ["icon" => "", "title" => "سیبا", "url" => "views/dashboard/hr/siba"],
            ["icon" => "", "title" => "گزارشات", "url" => "views/dashboard/hr/reports"],
            ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => "views/dashboard/hr/setting"]
        ),
        "فرایندها" => array(
            ["icon" => "si-clipboard-text-r", "title" => "کارهای من", "url" => "views/dashboard/customers/tasks"],
            ["icon" => "si-activity-r", "title" => "فرایندها", "url" => "views/dashboard/management/list-workflow"],
            ["icon" => "si-chart-line-r", "title" => "آمار و گزارشات", "url" => "views/dashboard/bpm/reports"],
            ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => "views/dashboard/bpm/setting"]
        ),
        "گیمیفیکیشن" => array(
            ["icon" => "", "title" => "سکه‌ها", "url" => "views/dashboard/gamification/coins"],
            ["icon" => "", "title" => "نکته‌ها", "url" => "views/dashboard/gamification/"],
            ["icon" => "", "title" => "نشان‌ها", "url" => "views/dashboard/gamification/"],
            ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => "views/dashboard/gamification/setting"]
        )
    );
}

function PERSIAN_NUMBER($num)
{
    $persian_num_array = [
        '0'=>'۰',
        '1'=>'۱',
        '2'=>'۲',
        '3'=>'۳',
        '4'=>'۴',
        '5'=>'۵',
        '6'=>'۶',
        '7'=>'۷',
        '8'=>'۸',
        '9'=>'۹',
    ];
    $translated_num = '';
    $temp_array=[];
    while ($num > 0) {
        array_push($temp_array,$num % 10);
        $num = intval($num / 10);
    }
    foreach($temp_array as $val){
        $translated_num.= $persian_num_array[array_pop($temp_array)];
    }
    return $translated_num;
}

function COLOR_MAKER() {
    return '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
}
function COLOR_MAKER_LIGHT() {
    return "hsl(".rand(0,359).",50%,87%)";
}

function progress($count, $total, $params = [])
{
    $percent = $total > 0 ? round(($count / $total) * 100) : 0;
    $css_classes = $params['css_class'] ?? '';
    $size = $params['size'] ?? 36;
    $item_name = $params['item_name'] ?? 'مورد';

    $color = ($percent == 0) ? 'var(--bs-gray-500)' : $params['color'] ?? '#1663a6';
    if ($percent == 100)
        $color = '#579528';
    echo "<span class='cmp-btn-progress btn btn-lg $css_classes' style='width:{$size}px;width:{$size}px' title='" . to_persian($count) . " از " . to_persian($total) . " $item_name'>
                <div class='single-chart'>
                    <svg viewBox='0 0 36 36' class='circular-chart' style='stroke: $color;width:{$size}px;width:{$size}px'>
                        <path class='circle-bg' d='M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831'></path>
                        <path class='circle' stroke-dasharray='$percent, 100' d='M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831'></path>
                        <text x='18' y='21' class='percentage' style='fill: $color;'>" . to_persian($percent) . "</text>
                    </svg>
                </div>
        </span>";
}