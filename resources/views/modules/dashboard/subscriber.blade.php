@extends('layouts.base')
@section('title', 'داشبورد کاربری')
@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard'=>true])
        @slot('items', ['داشبورد کاربر'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section class="parent">
            <section class="transparent">
                <div class="card-info grid row row-fix mb-2 mb-sm-0 align-items-stretch">
                    <div class="col-xl-4 col-6">
                        <div class="item lg active"
                             style="--color-active: var(--primary)">
                            <i class="icon si-chart-line"></i>
                            <div class="text">
                                <span class="title">امروز، چهارشنبه ۱۰ خرداد</span>
                                <span class="subtitle">
                                    {{ '۲۵ کاربر'.'، '.'۲۰ خرید'.'، '.'۳,۵ میلیون تومان' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-6">
                        <div class="item lg active"
                             style="--color-active: var(--warning)">
                            <i class="icon si-chart-line"></i>
                            <div class="text">
                                <span class="title">ماه جاری، خرداد</span>
                                <span class="subtitle">
                                    {{ '۲۹۷ کاربر'.'، '.'۳۴۸ خرید'.'، '.'۱۷۶ میلیون تومان' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-6">
                        <div class="item lg active"
                             style="--color-active: var(--success)">
                            <i class="icon si-chart-line"></i>
                            <div class="text">
                                <span class="title">سال جاری،۱۴۰۳ </span>
                                <span class="subtitle">
                                    {{ '۴۰۵۶ کاربر'.'، '.'۴۱۹۰ خرید'.'، '.'۹۷۰ میلیون تومان' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section>
                <div class="header card-info p-0">
                    <div class="item active">
                        <div class="text">
                            <span class="title">فروش تجمیعی</span>
                        </div>
                    </div>
                </div>
                <div class="padding-x">
                    <div class="col-12 pb-5">
                        <div class="row justify-content-end">
                            <div class="col-md-2 col-sm-4 col-6">
                                <select class="sm" name="">
                                    <option value="">روزانه</option>
                                    <option value="">ماهانه</option>
                                    <option value="">سالانه</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div id="aggregate_sales_statistics"></div>
                    </div>
                </div>
            </section>
            <section class="d-none">
                <div class="header card-info p-0">
                    <a class="item active">
                        <i class="icon si-activity"></i>
                        <div class="text">
                            <span class="title">وضعیت پیشرفت من</span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-playlist-play"></i>
                        <div class="text">
                            <span class="title">آخرین مشاهدات</span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-comment-2-question"></i>
                        <div class="text">
                            <span class="title">سوالات</span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-comment-2-text"></i>
                        <div class="text">
                            <span class="title">نظرات</span>
                        </div>
                    </a>
                </div>
                <div class="tab-content active padding pt-0">
                    <div class="row row align-items-center flex-sm-row flex-column-reverse">
                        <div class="col-lg-9 col-sm-8 truncate">
                                        <span class="t-title lg d-inline">
                                            <?= 'تابلوی دوره ' . FAKER('course') ?>
                                        </span>
                            <span class="badge-secondary-light me-2"><?= PERSIAN_NUMBER(rand(10, 300)) . ' جلسه' ?></span>
                        </div>
                        <div class="col-lg-3 col-sm-4 mb-2 mb-sm-0">
                            <select name="" id="" class="w-100">
                                <option value="" selected><?= FAKER('course') ?></option>
                                <option value=""><?= FAKER('course') ?></option>
                                <option value=""><?= FAKER('course') ?></option>
                                <option value=""><?= FAKER('course') ?></option>
                                <option value=""><?= FAKER('course') ?></option>
                                <option value=""><?= FAKER('course') ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="course-tableau mb-2 mb-sm-5 mt-3 mt-lg-5">
                        <a class="chapter not-visited" onclick="return false" title="اصول و مبانی طراحی"></a>

                        <a class="video completed " href="/item/814"
                           target="_blank" title="آشنایی با اصول و مبانی طراحی"></a>

                        <a class="video completed " href="/item/815"
                           target="_blank" title="چیدمان و طرح بندی (Layout)"></a>

                        <a class="video completed " href="/item/816"
                           target="_blank" title="سلسله مراتب بصری (Visual Hierarchy)"></a>

                        <a class="video completed " href="/item/817"
                           target="_blank"
                           title="انواع رنگ ها ، پالت رنگی و تضاد رنگ ها (Color Palette &amp; Contrast)"></a>

                        <a class="video completed " href="/item/818"
                           target="_blank" title="تایپوگرافی (Typography)"></a>

                        <a class="video completed " href="/item/819"
                           target="_blank" title="فاصله گذاری (Spacing)"></a>

                        <a class="video completed " href="/item/820"
                           target="_blank" title="نویز بصری (Visual Noise)"></a>

                        <a class="video completed " href="/item/821"
                           target="_blank" title="ترکیب بندی (Composition)"></a>

                        <a class="video completed " href="/item/822"
                           target="_blank" title="راهنمای طراحی (Design Guide)"></a>

                        <a class="video completed " href="/item/823"
                           target="_blank" title="الگوهای طراحی (Design Patterns)"></a>

                        <a class="video completed " href="/item/824"
                           target="_blank" title="ثبات در طراحی (Design Consistency)"></a>

                        <a class="video completed " href="/item/825"
                           target="_blank" title="آیکونوگرافی (Iconography)"></a>

                        <a class="video completed " href="/item/826"
                           target="_blank" title="سبک های طراحی (Design Trends)"></a>

                        <a class="video completed " href="/item/827"
                           target="_blank" title="گردش کار در طراحی (Design Workflow)"></a>

                        <a class="video completed " href="/item/828"
                           target="_blank" title="طراحی واکنش گرا و اصول آن (Responsive Design)"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="کاربرد تجربه کاربری در طراحی رابط کاربری"></a>

                        <a class="video completed " href="/item/863"
                           target="_blank" title="آشنایی با کاربرد تجربه کاربری در طراحی رابط کاربری"></a>

                        <a class="video completed " href="/item/864"
                           target="_blank" title="تفاوت طراحی رابط کاربری (UI) و طراحی تجربه کاربری (UX)"></a>

                        <a class="video completed " href="/item/865"
                           target="_blank" title="اشتباهات رایج در طراحی و Best Practice ها"></a>

                        <a class="video not-visited "
                           href="/item/866"
                           target="_blank" title="تجربه کاربری در وب و موبایل"></a>

                        <a class="video not-visited "
                           href="/item/867"
                           target="_blank"
                           title="قوانین روانشناسی در تجربه کاربری (UX Psychology Principles)"></a>

                        <a class="video not-visited "
                           href="/item/868"
                           target="_blank" title="قوانین تجربه کاربری - گشتالت (UX Principles Gestalt)"></a>

                        <a class="video not-visited "
                           href="/item/869"
                           target="_blank" title="تفکر طراحی (Design Thinking)"></a>

                        <a class="video not-visited "
                           href="/item/870"
                           target="_blank" title="الگوهای اسکن محتوا در صفحه (Scanning Patterns)"></a>


                        <a class="chapter not-visited" onclick="return false" title="آموزش نرم افزار Figma"></a>

                        <a class="video completed "
                           href="/item/1031"
                           target="_blank" title="معرفی و آشنایی با Figma"></a>

                        <a class="video completed "
                           href="/item/1032"
                           target="_blank" title="آشنایی با محیط Figma"></a>

                        <a class="video completed "
                           href="/item/1033"
                           target="_blank" title="صفحات ، آرتبوردها و لایه ها"></a>

                        <a class="video completed "
                           href="/item/1034"
                           target="_blank" title="آشنایی با نوار ابزار (Toolbar)"></a>

                        <a class="video completed "
                           href="/item/1035"
                           target="_blank" title="اشکال و تغییرات روی آنها (Shapes)"></a>

                        <a class="video completed "
                           href="/item/1036"
                           target="_blank" title="ترکیب اشکال (Boolean Operations)"></a>

                        <a class="video completed "
                           href="/item/1037"
                           target="_blank" title="متون و استایل ها آنها (Text &amp; Text Styles)"></a>

                        <a class="video completed "
                           href="/item/1038"
                           target="_blank" title="استایل ها (Styling)"></a>

                        <a class="video completed "
                           href="/item/1039"
                           target="_blank" title="ماسک کردن (Mask)"></a>

                        <a class="video completed "
                           href="/item/1040"
                           target="_blank" title="کامپوننت ها (Components)"></a>

                        <a class="video not-visited "
                           href="/item/1041"
                           target="_blank" title="طراحی بر اساس Grid و Layout"></a>

                        <a class="video not-visited "
                           href="/item/1042"
                           target="_blank" title="پلاگین ها و معرفی آنها (Plugins)"></a>

                        <a class="video not-visited "
                           href="/item/1043"
                           target="_blank" title="خروجی گرفتن (Exporting)"></a>

                        <a class="video visited " href="/item/1044"
                           target="_blank" title="چیدمان خودکار ۱ (Auto Layout)"></a>

                        <a class="video not-visited "
                           href="/item/1045"
                           target="_blank" title="طراحی همزمان و ارسال نظر (Multiplayer &amp; Commenting)"></a>

                        <a class="video not-visited "
                           href="/item/1046"
                           target="_blank" title="آشنایی با Library و استفاده تیمی از کامپوننت ها"></a>

                        <a class="video not-visited "
                           href="/item/1047"
                           target="_blank" title="کلیدهای میانبر"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="آموزش نرم افزار Adobe XD"></a>

                        <a class="video completed " href="/item/955"
                           target="_blank" title="معرفی و آشنایی با Adobe XD"></a>

                        <a class="video completed " href="/item/956"
                           target="_blank" title="آشنایی با نوار منو بالا (Menu bar)"></a>

                        <a class="video completed " href="/item/957"
                           target="_blank" title="آشنایی با نوار ابزار (Toolbar)"></a>

                        <a class="video completed " href="/item/958"
                           target="_blank" title="آرتبوردها و لایه ها"></a>

                        <a class="video completed " href="/item/959"
                           target="_blank" title="چیدمان و مرتب سازی (Align)"></a>

                        <a class="video completed " href="/item/960"
                           target="_blank" title="اشکال و تغییرات روی آنها (Shapes)"></a>

                        <a class="video completed " href="/item/961"
                           target="_blank" title="ترکیب اشکال (Boolean Operations)"></a>

                        <a class="video completed " href="/item/962"
                           target="_blank" title="متون و استایل ها آنها (Text &amp; Text Styles)"></a>

                        <a class="video completed " href="/item/963"
                           target="_blank" title="استایل ها (Styling)"></a>

                        <a class="video completed " href="/item/964"
                           target="_blank" title="ماسک کردن (Mask)"></a>

                        <a class="video completed " href="/item/965"
                           target="_blank" title="کامپوننت ها ، Character Style ها و تب Assets"></a>

                        <a class="video completed " href="/item/966"
                           target="_blank" title="گریدبندی بر اساس Layout و Square"></a>

                        <a class="video completed " href="/item/967"
                           target="_blank" title="پلاگین ها و معرفی آنها (Plugins)"></a>

                        <a class="video completed " href="/item/968"
                           target="_blank" title="خروجی گرفتن (Exporting)"></a>

                        <a class="video completed " href="/item/969"
                           target="_blank" title="کلیدهای میانبر"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="آموزش نرم افزار Sketch"></a>

                        <a class="video not-visited "
                           href="/item/894"
                           target="_blank" title="آشنایی با نرم افزار Sketch"></a>

                        <a class="video not-visited "
                           href="/item/895"
                           target="_blank" title="آشنایی با ظاهر و امکانات Sketch"></a>

                        <a class="video not-visited "
                           href="/item/896"
                           target="_blank" title="صفحات ، آرتبوردها و لایه ها"></a>

                        <a class="video not-visited "
                           href="/item/897"
                           target="_blank" title="نوار ابزار (Toolbar) - بخش اول"></a>

                        <a class="video not-visited "
                           href="/item/898"
                           target="_blank" title="نوار ابزار (Toolbar) - بخش دوم"></a>

                        <a class="video not-visited "
                           href="/item/899"
                           target="_blank" title="ترکیب اشکال (Boolean Operations)"></a>

                        <a class="video not-visited "
                           href="/item/900"
                           target="_blank" title="اشکال و تغییرات روی آنها (Shapes)"></a>

                        <a class="video not-visited "
                           href="/item/901"
                           target="_blank" title="متون و استایل ها آنها (Text &amp; Text Styles)"></a>

                        <a class="video not-visited "
                           href="/item/902"
                           target="_blank" title="تصاویر (Images)"></a>

                        <a class="video not-visited "
                           href="/item/903"
                           target="_blank" title="ترازبندی لایه ها (Layers Alignment)"></a>

                        <a class="video not-visited "
                           href="/item/904"
                           target="_blank" title="ماسک کردن (Mask)"></a>

                        <a class="video not-visited "
                           href="/item/905"
                           target="_blank" title="طراحی بر اساس Grid و Layout"></a>

                        <a class="video not-visited "
                           href="/item/906"
                           target="_blank" title="سیمبل ها (Symbols)"></a>

                        <a class="video not-visited "
                           href="/item/907"
                           target="_blank" title="نصب پلاگین و معرفی آنها (Plugins)"></a>

                        <a class="video not-visited "
                           href="/item/908"
                           target="_blank" title="خروجی گرفتن (Exporting)"></a>

                        <a class="video not-visited "
                           href="/item/909"
                           target="_blank" title="عناصر پویا (Smart Layout)"></a>

                        <a class="video not-visited "
                           href="/item/910"
                           target="_blank" title="ساخت Library و استفاده در پروژه ها"></a>

                        <a class="video not-visited "
                           href="/item/911"
                           target="_blank" title="کلیدهای میانبر و ساخت آنها"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="عناصر در طراحی رابط کاربری"></a>

                        <a class="video visited " href="/item/1086"
                           target="_blank" title="آشنایی با عناصر رابط کاربری"></a>

                        <a class="video not-visited "
                           href="/item/1087"
                           target="_blank" title="دکمه ها (Buttons)"></a>

                        <a class="video not-visited "
                           href="/item/1088"
                           target="_blank" title="فیلدهای متنی (Text Fields)"></a>

                        <a class="video not-visited "
                           href="/item/1089"
                           target="_blank" title="لیست های بازشو (Dropdown Lists)"></a>

                        <a class="video not-visited "
                           href="/item/1090"
                           target="_blank" title="لیست ها (Lists)"></a>

                        <a class="video not-visited "
                           href="/item/1091"
                           target="_blank" title="کنترل های اسلایدری (Slider Controls)"></a>

                        <a class="video not-visited "
                           href="/item/1092"
                           target="_blank" title="جعبه های راهنما (Tooltip)"></a>

                        <a class="video not-visited "
                           href="/item/1093"
                           target="_blank" title="کنترل های انتخابی (Selection Controls)"></a>

                        <a class="video not-visited "
                           href="/item/1094"
                           target="_blank" title="لیبل ها (Labels)"></a>

                        <a class="video not-visited "
                           href="/item/1095"
                           target="_blank" title="چیپ ها (Chips)"></a>

                        <a class="video not-visited "
                           href="/item/1096"
                           target="_blank" title="کارت ها (Cards)"></a>

                        <a class="video not-visited "
                           href="/item/1097"
                           target="_blank" title="جعبه های دیالوگ (Dialogs)"></a>

                        <a class="video not-visited "
                           href="/item/1098"
                           target="_blank" title="تقسیم کننده ها (Dividers)"></a>

                        <a class="video not-visited "
                           href="/item/1099"
                           target="_blank" title="تب ها (Tabs)"></a>

                        <a class="video not-visited "
                           href="/item/1100"
                           target="_blank" title="منو ها (Menus)"></a>

                        <a class="video not-visited "
                           href="/item/1101"
                           target="_blank" title="نمودارها (Charts)"></a>

                        <a class="video completed "
                           href="/item/1102"
                           target="_blank" title="استپرها (Steppers)"></a>

                        <a class="video not-visited "
                           href="/item/1103"
                           target="_blank" title="نوبار پایین (Bottom Navigation)"></a>

                        <a class="video not-visited "
                           href="/item/1104"
                           target="_blank" title="جدول ها (Tables)"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="طراحی وایرفریم (Wireframing)"></a>

                        <a class="video not-visited "
                           href="/item/1145"
                           target="_blank" title="معرفی و آشنایی Wireframe"></a>

                        <a class="video not-visited "
                           href="/item/1146"
                           target="_blank" title="آشنایی با وایرفریم ، انواع آن و ابزارهای مورد نیاز"></a>

                        <a class="video not-visited "
                           href="/item/1147"
                           target="_blank" title="گردش کاربر (Userflow)"></a>

                        <a class="video visited " href="/item/1148"
                           target="_blank" title="پروژه طراحی Userflow"></a>

                        <a class="video not-visited "
                           href="/item/1149"
                           target="_blank" title="طراحی وایرفریم در Adobe XD ، Figma و Sketch"></a>

                        <a class="video not-visited "
                           href="/item/1150"
                           target="_blank" title="پروژه طراحی Wireframe"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="نحوه ایده پردازی ، شروع طراحی و ارائه طرح"></a>

                        <a class="video completed "
                           href="/item/1216"
                           target="_blank" title="شروع ایده پردازی و ابزارهای مورد نیاز"></a>

                        <a class="video visited " href="/item/1217"
                           target="_blank" title="معرفی منابع برای ایده پردازی"></a>

                        <a class="video not-visited "
                           href="/item/1218"
                           target="_blank" title="جستجو و بررسی محصولات مشابه"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="طراحی پروژه های عملی رابط کاربری با Figma"></a>

                        <a class="video not-visited "
                           href="/item/1281"
                           target="_blank" title="طراحی اپلیکیشن فروشگاه آنلاین در Figma - بخش اول"></a>

                        <a class="video completed "
                           href="/item/1282"
                           target="_blank" title="طراحی اپلیکیشن فروشگاه آنلاین در Figma - بخش دوم"></a>

                        <a class="video not-visited "
                           href="/item/1283"
                           target="_blank" title="طراحی پنل مدیریت در Figma - بخش اول"></a>

                        <a class="video completed "
                           href="/item/1284"
                           target="_blank" title="طراحی پنل مدیریت در Figma - بخش  دوم"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="طراحی پروژه های عملی رابط کاربری با Adobe XD"></a>

                        <a class="video not-visited "
                           href="/item/1285"
                           target="_blank" title="طراحی وب سایت 7Learn در Adobe XD - بخش اول"></a>

                        <a class="video not-visited "
                           href="/item/1286"
                           target="_blank" title="طراحی وب سایت 7Learn در Adobe XD - بخش دوم"></a>

                        <a class="video not-visited "
                           href="/item/1287"
                           target="_blank" title="طراحی وب سایت فروشگاه آنلاین در Adobe XD - بخش اول"></a>

                        <a class="video not-visited "
                           href="/item/1288"
                           target="_blank" title="طراحی وب سایت فروشگاه آنلاین در Adobe XD - بخش دوم"></a>

                        <a class="video completed "
                           href="/item/1289"
                           target="_blank" title="طراحی وب سایت فروشگاه آنلاین در Adobe XD - بخش سوم"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="تعامل با تیم های برنامه نویسی"></a>

                        <a class="video not-visited "
                           href="/item/1375"
                           target="_blank" title="تعامل و ارتباط با برنامه نویس - قسمت اول"></a>

                        <a class="video started  current si-play"
                           href="/item/1376" target="_blank"
                           title="تعامل و ارتباط با برنامه نویس - قسمت دوم"></a>

                        <a class="video not-visited "
                           href="/item/1377"
                           target="_blank" title="تعامل از طریق Zeplin"></a>

                        <a class="video not-visited "
                           href="/item/1378"
                           target="_blank" title="تعامل از طریق Figma"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="پروتوتایپ و پیشنمایش محصول (Prototyping &amp; Interactivity)"></a>

                        <a class="video completed "
                           href="/item/1445"
                           target="_blank" title="آشنایی با پروتوتایپ و انواع آن - قسمت اول"></a>

                        <a class="video completed "
                           href="/item/1446"
                           target="_blank" title="آشنایی با پروتوتایپ و انواع آن - قسمت دوم"></a>

                        <a class="video completed "
                           href="/item/1447"
                           target="_blank" title="آشنایی با پروتوتایپ و انواع آن - قسمت سوم"></a>

                        <a class="video completed "
                           href="/item/1448"
                           target="_blank" title="پروتوتایپ در Figma - قسمت اول"></a>

                        <a class="video not-visited "
                           href="/item/1449"
                           target="_blank" title="پروتوتایپ در Figma - قسمت دوم"></a>

                        <a class="video not-visited "
                           href="/item/1450"
                           target="_blank" title="پروتوتایپ در Figma - قسمت سوم"></a>

                        <a class="video not-visited "
                           href="/item/1451"
                           target="_blank" title="پروتوتایپ در Adobe XD - قسمت اول"></a>

                        <a class="video not-visited "
                           href="/item/1452"
                           target="_blank" title="پروتوتایپ در Adobe XD - قسمت دوم"></a>

                        <a class="video not-visited "
                           href="/item/1453"
                           target="_blank" title="پروتوتایپ در Adobe XD - قسمت سوم"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="بوت کمپ عملی طراحی رابط کاربری (۳۰ پروژه در ۹۰ روز)"></a>

                        <a class="video completed "
                           href="/item/1541"
                           target="_blank" title="نکات بسیار مهم برای شروع بوت کمپ طراحی رابط کاربری"></a>

                    </div>
                    <div class="row">
                        <div class="col-12 d-inline-flex justify-content-between">
                            <button class="dropdown right bottom course-tableau help">
                                <i class="si-question"></i>
                                راهنما
                                <span class="menu">
                                    <span>
                                        <span class="chapter item"></span>
                                        سرفصل
                                    </span>
                                    <span>
                                        <span class="item"></span>
                                        دیده نشده
                                    </span>
                                    <span>
                                        <span class="started item"></span>
                                        پخش شده
                                    </span>
                                    <span>
                                        <span class="completed item"></span>
                                        تکمیل شده
                                    </span>
                                </span>
                            </button>
                            <a href="#" class="btn-primary">
                                <i class="icon si-play"></i>
                                ادامه دوره
                            </a>
                        </div>
                    </div>
                </div>
                <div class="tab-content d-none">
                    <div class="list lg inline border-0">
                        <a href="#">
                            <i class="icon si-play-circle-r"></i>
                            <span>آشنایی با اصول و مبانی طراحی</span>
                            <span class="info">
                                    <span>
                                        <i class="icon <?= FAKER('course_icon') ?>"
                                           style="color:<?= COLOR_MAKER() ?>"></i>
                                    </span>
                                    <span>۴۶۳ جلسه</span>
                                </span>
                        </a>
                        <a href="#">
                            <i class="icon si-play-circle-r"></i>
                            <span>چیدمان و طرح بندی</span>
                            <span class="info">
                                    <span>
                                        <i class="icon <?= FAKER('course_icon') ?>"
                                           style="color:<?= COLOR_MAKER() ?>"></i>
                                    </span>
                                    <span>۴۶۳ جلسه</span>
                                </span>
                        </a>
                        <a href="#">
                            <i class="icon si-play-circle-r"></i>
                            <span>سلسله مراتب بصری</span>
                            <span class="info">
                                    <span>
                                        <i class="icon <?= FAKER('course_icon') ?>"
                                           style="color:<?= COLOR_MAKER() ?>"></i>
                                    </span>
                                    <span>۴۶۳ جلسه</span>
                                </span>
                        </a>
                        <a href="#">
                            <i class="icon si-play-circle-r"></i>
                            <span>انواع رنگ ها ، پالت رنگی و تضاد رنگ هاانواع رنگ ها ، پالت رنگی و تضاد رنگ ها</span>
                            <span class="info">
                                    <span>
                                        <i class="icon <?= FAKER('course_icon') ?>"
                                           style="color:<?= COLOR_MAKER() ?>"></i>
                                    </span>
                                    <span>۴۶۳ جلسه</span>
                                </span>
                        </a>
                        <a href="#">
                            <i class="icon si-play-circle-r"></i>
                            <span>تایپوگرافی</span>
                            <span class="info">
                                    <span>
                                        <i class="icon <?= FAKER('course_icon') ?>"
                                           style="color:<?= COLOR_MAKER() ?>"></i>
                                    </span>
                                    <span>۴۶۳ جلسه</span>
                                </span>
                        </a>
                    </div>
                </div>
            </section>
            <section class="d-none">
                <div class="header card-info p-0">
                    <div class="item active">
                        <div class="text">
                            <span class="title">کاربران و لیدها</span>
                        </div>
                    </div>
                </div>
                <div class="padding-x">
                    <div class="col-12 pb-5">
                        <div class="row justify-content-end">
                            <div class="col-md-2 col-sm-4 col-6">
                                <select class="sm" name="">
                                    <option value="">روزانه</option>
                                    <option value="">ماهانه</option>
                                    <option value="">سالانه</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div id="statistics_of_users_and_leads"></div>
                    </div>
                </div>
            </section>
            <section class="d-none">
                <div class="header card-info p-0">
                    <div class="item active">
                        <div class="text">
                            <span class="title">کاربران و لیدها</span>
                        </div>
                    </div>
                </div>
                <div class="padding-x">
                    <div class="col-12 pb-5">
                        <div class="row justify-content-end">
                            <div class="col-md-2 col-sm-4 col-6">
                                <select class="sm" name="">
                                    <option value="">روزانه</option>
                                    <option value="">ماهانه</option>
                                    <option value="">سالانه</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div id="statistics_of_users_and_leads_b"></div>
                    </div>
                </div>
            </section>
            <section>
                <div class="header card-info p-0">
                    <div class="item active">
                        <div class="text">
                            <span class="title">پیگیری‌های crm</span>
                        </div>
                    </div>
                </div>
                <div class="padding-x">
                    <div class="col-12 pb-5">
                        <div class="row justify-content-end">
                            <div class="col-md-2 col-sm-4 col-6">
                                <select class="sm" name="">
                                    <option value="">روزانه</option>
                                    <option value="">ماهانه</option>
                                    <option value="">سالانه</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div id="crm_follow_up_statistics"></div>
                    </div>
                </div>
            </section>
            <section>
                <div class="header card-info p-0">
                    <div class="item active">
                        <div class="text">
                            <span class="title">کاربران و لیدها</span>
                        </div>
                    </div>
                </div>
                <div class="padding-x">
                    <div class="col-12 pb-5">
                        <div class="row justify-content-end">
                            <div class="col-md-2 col-sm-4 col-6">
                                <select class="sm" name="">
                                    <option value="">روزانه</option>
                                    <option value="">ماهانه</option>
                                    <option value="">سالانه</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div id="statistics_of_users_and_leads_d"></div>
                    </div>
                </div>
            </section>
            <section data-jsc="tabs">
                <div class="header card-info p-0">
                    <a class="item active">
                        <div class="text">
                            <span class="title">ثبت نام سیستم آموزشی ویدیویی</span>
                        </div>
                    </a>
                    <a class="item">
                        <div class="text">
                            <span class="title">ثبت نام سیستم آموزشی هاروارد</span>
                        </div>
                    </a>
                </div>
                <div class="padding tab-content active">
                    <div class="col-12 pb-5">
                        <div class="row justify-content-end">
                            <div class="col-md-2 col-sm-4 col-6">
                                <select class="sm" name="">
                                    <option value="">روزانه</option>
                                    <option value="">ماهانه</option>
                                    <option value="">سالانه</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div id="system_registration_statistics"></div>
                    </div>
                </div>
                <div class="padding tab-content">
                    <div class="col-12 pb-5">
                        <div class="row justify-content-end">
                            <div class="col-md-2 col-sm-4 col-6">
                                <select class="sm" name="">
                                    <option value="">روزانه</option>
                                    <option value="">ماهانه</option>
                                    <option value="">سالانه</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div id="system_registration_statistics_harvard"></div>
                    </div>
                </div>
            </section>
            <section>
                <div class="header card-info p-0">
                    <div class="item active">
                        <div class="text">
                            <span class="title">گردش مالی</span>
                        </div>
                    </div>
                </div>
                <div class="padding-x">
                    <div class="col-12 pb-5">
                        <div class="row justify-content-end">
                            <div class="col-md-2 col-sm-4 col-6">
                                <select class="sm" name="">
                                    <option value="">روزانه</option>
                                    <option value="">ماهانه</option>
                                    <option value="">سالانه</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div id="turnover"></div>
                    </div>
                </div>
            </section>
            <section>
                <div class="header card-info p-0">
                    <div class="item active">
                        <div class="text">
                            <span class="title">زمان خرید مشتری</span>
                        </div>
                    </div>
                </div>
                <div class="padding-x">
                    <div class="col-12 pb-5">
                        <div class="row justify-content-end">
                            <div class="col-md-2 col-sm-4 col-6">
                                <select class="sm" name="">
                                    <option value="">روزانه</option>
                                    <option value="">ماهانه</option>
                                    <option value="">سالانه</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div id="customer_purchase_time"></div>
                    </div>
                </div>
            </section>
            <section>
                <div class="header card-info p-0">
                    <div class="item active">
                        <div class="text">
                            <span class="title">تاپیک‌های پشتیبانی</span>
                        </div>
                    </div>
                </div>
                <div class="padding-x">
                    <div class="col-12 pb-5">
                        <div class="row justify-content-end">
                            <div class="col-md-2 col-sm-4 col-6">
                                <select class="sm" name="">
                                    <option value="">روزانه</option>
                                    <option value="">ماهانه</option>
                                    <option value="">سالانه</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div id="support_thread_statistics"></div>
                    </div>
                </div>
            </section>
            <section class="transparent">
                <div class="card-info grid row row-fix mb-2 mb-sm-0 align-items-stretch">
                    <div class="col-xl-3 col-6">
                        <div class="item lg active"
                             style="--color-active: var(--primary)">
                            <i class="icon si-video-queue"></i>
                            <div class="text">
                                <span class="title"><?= PERSIAN_NUMBER(rand(1, 6)) . ' دوره' ?></span>
                                <span class="subtitle d-none d-md-flex">ثبت نام شده</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-6">
                        <div class="item lg active"
                             style="--color-active: var(--warning)">
                            <i class="icon si-comment-2-question"></i>
                            <div class="text">
                                <span class="title"><?= PERSIAN_NUMBER(rand(1, 6)) . ' سوال' ?></span>
                                <span class="subtitle d-none d-md-flex">پرسیده شده</span>
                            </div>
                            <div class="overlay">فعالیت بیشتر شما در بخش پرسش و پاسخ و تعامل بیشتر
                                با منتور ها و دانشجویان دوره، به روند یادگیری شما کمک ویژه می کند.
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-6">
                        <a href="#" class="item lg active"
                           style="--color-active: var(--success)">
                            <i class="icon si-comment-2-text"></i>
                            <div class="text">
                                <span class="title"><?= PERSIAN_NUMBER(rand(1, 6)) . ' نظر' ?></span>
                                <span class="subtitle d-none d-md-flex">مطرح‌شده</span>
                            </div>
                            <div class="overlay">حتما بعد از مشاهده جلسات دوره نظر خودتون رو در مورد اون جلسه با بقیه
                                به اشتراک بگذارید
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-6">
                        <div class="item lg active"
                             style="--color-active: var(--danger)">
                            <i class="icon si-heart"></i>
                            <div class="text">
                                <span class="title"><?= PERSIAN_NUMBER(rand(1, 5000)) . ' روز' ?></span>
                                <span class="subtitle d-none d-md-flex">همراهی با ما</span>
                            </div>
                            <div class="overlay">۳۴۱۶ روز پیش شما به جمع ما پیوستید، از همراهی تون متشکریم
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="transparent">
                <div class="row align-items-stretch">
                    <div class="col-xxl-4 col-sm-6">
                        <section class="h-100 gap-0">
                            <div class="header p-0 card-info border-0 position-relative">
                                <div class="item">
                                    <div class="text">
                                        <span class="title">دوره اقتصاد کلان</span>
                                    </div>
                                </div>
                            </div>
                            <div class="content padding-x">
                                <div class="row justify-content-between align-items-center">
                                    <div class="col-6">
                                        <a href="#" class="btn-primary sm w-100">ادامه دوره</a>
                                    </div>
                                    <div class="col-6">
                                        <a href="#" class="btn sm w-100">سرفصل‌ها</a>
                                    </div>
                                </div>
                            </div>
                            <div class="padding-x padding-bottom">
                                <section class="bg-secondary-85 no-header">
                                    <div class="content padding-x bg-secondary-85">
                                        <span class="title text-white padding-bottom">میزان پیشرفت من</span>
                                        <div class="progress lg">
                                            <span style="width: 57%">۵۷٪</span>
                                        </div>
                                    </div>
                                    <div class="content padding-x pt-0 bg-secondary-85">
                                        <span class="title text-white padding-bottom">میانگین پیشرفت دانش‌پذیران</span>
                                        <div class="progress lg">
                                            <span style="width: 78%" class="bg-success">۷۸٪</span>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </section>
                    </div>
                    <div class="col-xxl-4 col-sm-6">
                        <section class="h-100 gap-0">
                            <div class="header p-0 card-info border-0 position-relative">
                                <div class="item">
                                    <div class="text">
                                        <span class="title">دوره استراتژی  کسب و کار</span>
                                    </div>
                                </div>
                            </div>
                            <div class="content padding-x">
                                <div class="row justify-content-between align-items-center">
                                    <div class="col-6">
                                        <a href="#" class="btn-primary sm w-100">ادامه دوره</a>
                                    </div>
                                    <div class="col-6">
                                        <a href="#" class="btn sm w-100">سرفصل‌ها</a>
                                    </div>
                                </div>
                            </div>
                            <div class="padding-x padding-bottom">
                                <section class="bg-secondary-85 no-header">
                                    <div class="content padding-x bg-secondary-85">
                                        <span class="title text-white padding-bottom">میزان پیشرفت من</span>
                                        <div class="progress lg">
                                            <span style="width: 57%">۵۷٪</span>
                                        </div>
                                    </div>
                                    <div class="content padding-x pt-0 bg-secondary-85">
                                        <span class="title text-white padding-bottom">میانگین پیشرفت دانش‌پذیران</span>
                                        <div class="progress lg">
                                            <span style="width: 78%" class="bg-success">۷۸٪</span>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </section>
                    </div>
                    <div class="col-xxl-4 col-sm-6">
                        <section class="h-100 gap-0">
                            <div class="header p-0 card-info border-0 position-relative">
                                <div class="item">
                                    <div class="text">
                                        <span class="title">دوره دیجیتال مارکتینگ</span>
                                    </div>
                                </div>
                            </div>
                            <div class="content padding-x">
                                <div class="row justify-content-between align-items-center">
                                    <div class="col-6">
                                        <a href="#" class="btn-primary sm w-100">ادامه دوره</a>
                                    </div>
                                    <div class="col-6">
                                        <a href="#" class="btn sm w-100">سرفصل‌ها</a>
                                    </div>
                                </div>
                            </div>
                            <div class="padding-x padding-bottom">
                                <section class="bg-secondary-85 no-header">
                                    <div class="content padding-x bg-secondary-85">
                                        <span class="title text-white padding-bottom">میزان پیشرفت من</span>
                                        <div class="progress lg">
                                            <span style="width: 57%">۵۷٪</span>
                                        </div>
                                    </div>
                                    <div class="content padding-x pt-0 bg-secondary-85">
                                        <span class="title text-white padding-bottom">میانگین پیشرفت دانش‌پذیران</span>
                                        <div class="progress lg">
                                            <span style="width: 78%" class="bg-success">۷۸٪</span>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </section>
                    </div>
                </div>
            </section>
            <div class="card-add-section justify-content-center py-5" data-jsc="modal#modal-add-section">
                <i class="si-plus-r"></i>
                <span class="title">افزودن</span>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    <div class="modal sm" id="modal-add-section">
        <div class="card">
            <div class="header">
                <i class="si-plus-square"></i>
                افزودن بخش
            </div>
            <div class="content p-0 gap-0">
                <div class="list-row">
                    <div class="content">
                        <div class="scrollable">
                            <i class="icon xs si-arrows-move-2-r hoverable"></i>
                            <span class="title md">فعالیت کاربر</span>
                        </div>
                        <input type="checkbox" class="switch cursor-pointer" checked>
                    </div>
                </div>
                <div class="list-row">
                    <div class="content">
                        <div class="scrollable">
                            <i class="icon xs si-arrows-move-2-r hoverable"></i>
                            <span class="title md">کلی</span>
                        </div>
                        <input type="checkbox" class="switch cursor-pointer" checked>
                    </div>
                </div>
                <div class="list-row">
                    <div class="content">
                        <div class="scrollable">
                            <i class="icon xs si-arrows-move-2-r hoverable"></i>
                            <span class="title md">آخرین مشاهدات کاربر</span>
                        </div>
                        <input type="checkbox" class="switch cursor-pointer" checked>
                    </div>
                </div>
                <div class="list-row">
                    <div class="content">
                        <div class="scrollable">
                            <i class="icon xs si-arrows-move-2-r hoverable"></i>
                            <span class="title md">پیگیری‌های crm</span>
                        </div>
                        <input type="checkbox" class="switch cursor-pointer" checked>
                    </div>
                </div>
                <div class="list-row">
                    <div class="content">
                        <div class="scrollable">
                            <i class="icon xs si-arrows-move-2-r hoverable"></i>
                            <span class="title md">کاربران و لیدها</span>
                        </div>
                        <input type="checkbox" class="switch cursor-pointer" checked>
                    </div>
                </div>
                <div class="list-row">
                    <div class="content">
                        <div class="scrollable">
                            <i class="icon xs si-arrows-move-2-r hoverable"></i>
                            <span class="title md">ثبت نام سیستم آموزشی</span>
                        </div>
                        <input type="checkbox" class="switch cursor-pointer" checked>
                    </div>
                </div>
                <div class="list-row">
                    <div class="content">
                        <div class="scrollable">
                            <i class="icon xs si-arrows-move-2-r hoverable"></i>
                            <span class="title md">گردش مالی</span>
                        </div>
                        <input type="checkbox" class="switch cursor-pointer">
                    </div>
                </div>
                <div class="list-row">
                    <div class="content">
                        <div class="scrollable">
                            <i class="icon xs si-arrows-move-2-r hoverable"></i>
                            <span class="title md">زمان خرید مشتری</span>
                        </div>
                        <input type="checkbox" class="switch cursor-pointer">
                    </div>
                </div>
                <div class="list-row">
                    <div class="content">
                        <div class="scrollable">
                            <i class="icon xs si-arrows-move-2-r hoverable"></i>
                            <span class="title md">وضعیت پشتیبانی</span>
                        </div>
                        <input type="checkbox" class="switch cursor-pointer">
                    </div>
                </div>
                <div class="list-row">
                    <div class="content">
                        <div class="scrollable">
                            <i class="icon xs si-arrows-move-2-r hoverable"></i>
                            <span class="title md">فروش تجمیعی</span>
                        </div>
                        <input type="checkbox" class="switch cursor-pointer">
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('footer')
    @include('Script::date-picker')
    @include('Script::apexcharts')
    <script>
        var statistics_of_users_and_leads_options = {
            series: [{
                name: 'کاربر',
                color: "#269ffb",
                data: [
                    @for($i=0;$i<=11;$i++)
                        {{ rand(1,200).', ' }}
                        @endfor
                ]
            }, {
                name: 'لید',
                color: "#26e7a5",
                data: [
                    @for($i=0;$i<=11;$i++)
                        {{ rand(1,200).', ' }}
                        @endfor
                ]
            }],
            chart: {
                type: 'bar',
                height: 350,
                fontFamily: 'iransansx-fanum',
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '55%',
                    endingShape: 'rounded'
                },
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            xaxis: {
                categories: ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'],
            },
            yaxis: {
                show: true,
                showAlways: true,
                showForNullSeries: true,
                labels: {
                    show: true,
                    align: 'right',
                    offsetX: -20,
                    offsetY: 2,
                    rotate: 0,
                },
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shade: "light",
                    type: "vertical",
                    shadeIntensity: 0,
                    opacityFrom: 1,
                    opacityTo: 0.2,
                    stops: [0, 100]
                }
            },
            tooltip: {
                y: [
                    {
                        formatter: function (val) {
                            return ": "+ val + " نفر"
                        }
                    }
                    ,
                    {
                        formatter: function (val) {
                            return ": "+ val
                        }
                    }
                ]
            },
            legend: {
                show: true,
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '14px',
                markers: {
                    width: 12,
                    height: 12,
                    strokeWidth: 0,
                    strokeColor: '#fff',
                    fillColors: undefined,
                    radius: 12,
                    offsetX: 8,
                    offsetY: 0
                },
                itemMargin: {
                    horizontal: 16,
                    vertical: 20
                },
                onItemClick: {
                    toggleDataSeries: true
                },
                onItemHover: {
                    highlightDataSeries: true
                },
            }
        };
        var statistics_of_users_and_leads = new ApexCharts(document.querySelector("#statistics_of_users_and_leads"), statistics_of_users_and_leads_options);
        statistics_of_users_and_leads.render();

        var statistics_of_users_and_leads_b_options = {
            series: [
                {
                    name: 'کاربر',
                    color: "#269ffb",
                    data: [
                            @for($i=0;$i<=11;$i++)
                                <?php
                                $y = rand(100,1000);
                                ?>
                        {
                            x: 'فروردین',
                            y: {{ $y }},
                            goals: [
                                {
                                    name: 'لید',
                                    value: {{ rand(100,400) }},
                                    strokeHeight: 8,
                                    strokeColor: '#ff4560'
                                }
                            ]
                        },
                        @endfor
                    ]
                }
            ],
            chart: {
                height: 350,
                type: 'bar',
                fontFamily: 'iransansx-fanum',
            },
            plotOptions: {
                bar: {
                    columnWidth: '60%'
                }
            },
            dataLabels: {
                enabled: false
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'dark',
                    gradientFromColors: [ '#269ffb'],
                    gradientToColors: [ '#26e7a5'],
                    shadeIntensity: 1,
                    type: 'vertical',
                    opacityFrom: 1,
                    opacityTo: 1,
                    stops: [0, 100, 100, 100]
                },
            },
            yaxis: {
                show: true,
                showAlways: true,
                showForNullSeries: true,
                labels: {
                    show: true,
                    align: 'right',
                    offsetX: -20,
                    offsetY: 2,
                    rotate: 0,
                },
            },
            legend: {
                show: true,
                showForSingleSeries: true,
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '14px',
                customLegendItems: ['کاربران', 'لید'],
                markers: {
                    fillColors: ['#269ffb', '#ff6077'],
                    width: 12,
                    height: 12,
                    strokeWidth: 0,
                    strokeColor: '#fff',
                    radius: 12,
                    offsetX: 8,
                    offsetY: 0
                },
                itemMargin: {
                    horizontal: 16,
                    vertical: 20
                },
                onItemClick: {
                    toggleDataSeries: true
                },
                onItemHover: {
                    highlightDataSeries: true
                },
            }
        };
        var statistics_of_users_and_leads_b = new ApexCharts(document.querySelector("#statistics_of_users_and_leads_b"), statistics_of_users_and_leads_b_options);
        statistics_of_users_and_leads_b.render();

        var crm_follow_up_statistics_options = {

            series: [{
                name: 'کاربران',
                color: "#269ffb",
                data: generateDayWiseTimeSeries(new Date("2019-01-01").getTime(), 12, {
                    min: 0,
                    max: {{ rand(1,200) }}
                })
            }, {
                name: 'لیدها',
                color: "#26e7a5",
                data: generateDayWiseTimeSeries(new Date("2019-01-01").getTime(), 12, {
                    min: 0,
                    max: {{ rand(1,200) }}
                })
            }],
            chart: {
                locales: [fa_local],
                defaultLocale: 'fa',
                height: 350,
                type: 'area',
                fontFamily: 'iransansx-fanum',
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'smooth'
            },
            xaxis: {
                type: 'datetime',
                min: new Date('2019-01-01').getTime(),
                labels: {
                    datetimeFormatter: {
                        year: 'yyyy',
                        month: 'MMM \'yy',
                        day: 'dd MMM',
                        hour: 'HH:mm'
                    }
                }
            },
            yaxis: {
                show: true,
                showAlways: true,
                showForNullSeries: true,
                labels: {
                    show: true,
                    align: 'right',
                    offsetX: -20,
                    offsetY: 2,
                    rotate: 0,
                },
            },
            legend: {
                show: true,
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '14px',
                markers: {
                    width: 12,
                    height: 12,
                    strokeWidth: 0,
                    strokeColor: '#fff',
                    fillColors: undefined,
                    radius: 12,
                    offsetX: 8,
                    offsetY: 0
                },
                itemMargin: {
                    horizontal: 16,
                    vertical: 20
                },
                onItemClick: {
                    toggleDataSeries: true
                },
                onItemHover: {
                    highlightDataSeries: true
                },
            }
        };
        var crm_follow_up_statistics = new ApexCharts(document.querySelector("#crm_follow_up_statistics"), crm_follow_up_statistics_options);
        crm_follow_up_statistics.render();

        var statistics_of_users_and_leads_d_options = {
            series: [
                {
                    name: "کاربران",
                    color: "#269ffb",
                    data: generateDayWiseTimeSeries(new Date("2019-01-01").getTime(), 14, {
                        min: 0,
                        max: {{ rand(1,200) }}
                    })
                },
                {
                    name: "لیدها",
                    color: "#26e7a5",
                    data: generateDayWiseTimeSeries(new Date("2019-01-01").getTime(), 14, {
                        min: 0,
                        max: {{ rand(1,200) }}
                    })
                }
            ],
            chart: {
                locales: [fa_local],
                defaultLocale: 'fa',
                height: 350,
                type: 'line',
                fontFamily: 'iransansx-fanum',
            },
            dataLabels: {
                enabled: true,
            },
            stroke: {
                curve: 'smooth'
            },
            xaxis: {
                type: 'datetime',
                min: new Date('2019-01-01').getTime(),
                labels: {
                    datetimeFormatter: {
                        year: 'yyyy',
                        month: 'MMM \'yy',
                        day: 'dd MMM',
                        hour: 'HH:mm'
                    }
                }
            },
            yaxis: {
                show: true,
                showAlways: true,
                showForNullSeries: true,
                labels: {
                    show: true,
                    align: 'right',
                    offsetX: -20,
                    offsetY: 2,
                    rotate: 0,
                },
            },
            legend: {
                show: true,
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '14px',
                markers: {
                    width: 12,
                    height: 12,
                    strokeWidth: 0,
                    strokeColor: '#fff',
                    fillColors: undefined,
                    radius: 12,
                    offsetX: 8,
                    offsetY: 0
                },
                itemMargin: {
                    horizontal: 16,
                    vertical: 20
                },
                onItemClick: {
                    toggleDataSeries: true
                },
                onItemHover: {
                    highlightDataSeries: true
                },
            }
        };
        var statistics_of_users_and_leads_d = new ApexCharts(document.querySelector("#statistics_of_users_and_leads_d"), statistics_of_users_and_leads_d_options);
        statistics_of_users_and_leads_d.render();

        var system_registration_statistics_options = {
            series: [{
                name: 'فروش',
                color: "#269ffb",
                type: 'column',
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(50,200) }}
                })
            }, {
                name: 'ثبت نام',
                color: "#FEB019",
                type: 'line',
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(10,70) }}
                })
            }],
            chart: {
                locales: [fa_local],
                defaultLocale: 'fa',
                height: 350,
                type: 'line',
                fontFamily: 'iransansx-fanum',
            },
            stroke: {
                width: [0, 4],
                // curve: 'smooth'
            },
            dataLabels: {
                enabled: true,
                enabledOnSeries: [1]
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'dark',
                    gradientFromColors: ['#269ffb'],
                    gradientToColors: ['#26e7a5'],
                    shadeIntensity: 1,
                    type: 'vertical',
                    opacityFrom: 1,
                    opacityTo: 1,
                    stops: [0, 100, 100, 100]
                },
            },
            xaxis: {
                type: 'datetime',
                min: new Date('2023-05-31').getTime(),
                labels: {
                    datetimeFormatter: {
                        year: 'yyyy',
                        month: 'MMM \'yy',
                        day: 'dd MMM',
                        hour: 'HH:mm'
                    }
                }
            },
            yaxis: [
                {
                    show: true,
                    showAlways: true,
                    showForNullSeries: true,
                    labels: {
                        show: true,
                        align: 'right',
                        offsetX: -20,
                        offsetY: 2,
                        rotate: 0,
                    },
                },
                {
                    show: true,
                    showAlways: true,
                    showForNullSeries: true,
                    labels: {
                        show: true,
                        align: 'left',
                        offsetX: -20,
                        offsetY: 2,
                        rotate: 0,
                    },
                    opposite: true,
                }
            ],
            tooltip: {
                y: [
                    {
                        formatter: function (val) {
                            return ": "+ val + " میلیون"
                        }
                    }
                    ,
                    {
                        formatter: function (val) {
                            return ": "+ val + " نفر"
                        }
                    }
                ]
            },
            legend: {
                show: true,
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '14px',
                markers: {
                    width: 12,
                    height: 12,
                    strokeWidth: 0,
                    strokeColor: '#fff',
                    fillColors: undefined,
                    radius: 12,
                    offsetX: 8,
                    offsetY: 0
                },
                itemMargin: {
                    horizontal: 16,
                    vertical: 20
                },
                onItemClick: {
                    toggleDataSeries: true
                },
                onItemHover: {
                    highlightDataSeries: true
                },
            }
        };
        var system_registration_statistics = new ApexCharts(document.querySelector("#system_registration_statistics"), system_registration_statistics_options);
        system_registration_statistics.render();

        var system_registration_statistics_harvard_options = {
            series: [{
                name: 'فروش',
                color: "#269ffb",
                type: 'column',
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(50,200) }}
                })
            }, {
                name: 'ثبت نام',
                color: "#FEB019",
                type: 'line',
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(50,200) }}
                })
            }],
            chart: {
                locales: [fa_local],
                defaultLocale: 'fa',
                height: 350,
                type: 'line',
                fontFamily: 'iransansx-fanum',
            },
            stroke: {
                width: [0, 4],
                curve: 'smooth'
            },
            dataLabels: {
                enabled: true,
                enabledOnSeries: [1]
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'dark',
                    gradientFromColors: ['#269ffb'],
                    gradientToColors: ['#26e7a5'],
                    shadeIntensity: 1,
                    type: 'vertical',
                    opacityFrom: 1,
                    opacityTo: 1,
                    stops: [0, 100, 100, 100]
                },
            },
            xaxis: {
                type: 'datetime',
                min: new Date('2023-05-31').getTime(),
                labels: {
                    datetimeFormatter: {
                        year: 'yyyy',
                        month: 'MMM \'yy',
                        day: 'dd MMM',
                        hour: 'HH:mm'
                    }
                }
            },
            yaxis: [
                {
                    show: true,
                    showAlways: true,
                    showForNullSeries: true,
                    labels: {
                        show: true,
                        align: 'right',
                        offsetX: -20,
                        offsetY: 2,
                        rotate: 0,
                    },
                },
                {
                    show: true,
                    showAlways: true,
                    showForNullSeries: true,
                    labels: {
                        show: true,
                        align: 'left',
                        offsetX: -20,
                        offsetY: 2,
                        rotate: 0,
                    },
                    opposite: true,
                }
            ],
            tooltip: {
                y: [
                    {
                        formatter: function (val) {
                            return ": "+ val + " میلیون"
                        }
                    }
                    ,
                    {
                        formatter: function (val) {
                            return ": "+ val + " نفر"
                        }
                    }
                ]
            },
            legend: {
                show: true,
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '14px',
                markers: {
                    width: 12,
                    height: 12,
                    strokeWidth: 0,
                    strokeColor: '#fff',
                    fillColors: undefined,
                    radius: 12,
                    offsetX: 8,
                    offsetY: 0
                },
                itemMargin: {
                    horizontal: 16,
                    vertical: 20
                },
                onItemClick: {
                    toggleDataSeries: true
                },
                onItemHover: {
                    highlightDataSeries: true
                },
            }
        };
        var system_registration_statistics_harvard = new ApexCharts(document.querySelector("#system_registration_statistics_harvard"), system_registration_statistics_harvard_options);
        system_registration_statistics_harvard.render();

        var turnover_options = {
            series: [{
                name: 'درآمد',
                color: "#26e7a5",
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(0,200) }}
                })
            }, {
                name: 'هزینه',
                color: "#FF4560",
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(0,200) }}
                })
            }],
            chart: {
                locales: [fa_local],
                defaultLocale: 'fa',
                type: 'bar',
                height: 350,
                fontFamily: 'iransansx-fanum',
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '55%',
                    endingShape: 'rounded'
                },
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            xaxis: {
                type: 'datetime',
                min: new Date('2023-05-31').getTime(),
                labels: {
                    datetimeFormatter: {
                        year: 'yyyy',
                        month: 'MMM \'yy',
                        day: 'dd MMM',
                        hour: 'HH:mm'
                    }
                }
            },
            yaxis: {
                show: true,
                showAlways: true,
                showForNullSeries: true,
                labels: {
                    show: true,
                    align: 'right',
                    offsetX: -20,
                    offsetY: 2,
                    rotate: 0,
                },
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shade: "light",
                    type: "vertical",
                    shadeIntensity: 0,
                    opacityFrom: 1,
                    opacityTo: 0.2,
                    stops: [0, 100]
                }
            },
            tooltip: {
                y: [
                    {
                        formatter: function (val) {
                            return ": "+ val + " میلیون"
                        }
                    }
                    ,
                    {
                        formatter: function (val) {
                            return ": "+ val + " میلیون"
                        }
                    }
                ]
            },
            legend: {
                show: true,
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '14px',
                markers: {
                    width: 12,
                    height: 12,
                    strokeWidth: 0,
                    strokeColor: '#fff',
                    fillColors: undefined,
                    radius: 12,
                    offsetX: 8,
                    offsetY: 0
                },
                itemMargin: {
                    horizontal: 16,
                    vertical: 20
                },
                onItemClick: {
                    toggleDataSeries: true
                },
                onItemHover: {
                    highlightDataSeries: true
                },
            }
        };
        var turnover = new ApexCharts(document.querySelector("#turnover"), turnover_options);
        turnover.render();

        var customer_purchase_time_options = {
            chart: {
                locales: [fa_local],
                defaultLocale: 'fa',
                fontFamily: 'iransansx-fanum',
                type: 'scatter',
                height: 550,
                zoom: {
                    enabled: false,
                    type: "xy"
                },
                toolbar: {
                    show: false
                }
            },
            series: [
                {
                    name: 'دوره آموزشی ویدیویی',
                    color: "#269ffb",
                    data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                        min: 0,
                        max: {{ rand(0,24) }}
                    })
                },
                {
                    name: 'دوره آموزشی هاروارد',
                    color: "#26e7a5",
                    data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                        min: 0,
                        max: {{ rand(0,24) }}
                    })
                },
                {
                    name: 'محصول فروشگاهی',
                    color: "#FEB019",
                    data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                        min: 0,
                        max: {{ rand(0,24) }}
                    })
                },
            ],
            xaxis: {
                type: 'datetime',
                min: new Date('2023-05-31').getTime(),
                labels: {
                    datetimeFormatter: {
                        year: 'yyyy',
                        month: 'MMM \'yy',
                        day: 'dd MMM',
                        hour: 'HH:mm'
                    }
                }
            },
            yaxis: {
                show: true,
                showAlways: true,
                showForNullSeries: true,
                tickAmount: 24,
                min: 0,
                max: 24,
                labels: {
                    show: true,
                    align: 'center',
                    offsetX: -14,
                    offsetY: 2,
                    rotate: 0,
                },
            },
            grid: {
                xaxis: {
                    lines: {
                        show: true
                    }
                },
                yaxis: {
                    lines: {
                        show: true,
                    },
                },
            },
            legend: {
                show: true,
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '14px',
                markers: {
                    width: 12,
                    height: 12,
                    strokeWidth: 0,
                    strokeColor: '#fff',
                    fillColors: undefined,
                    radius: 12,
                    offsetX: 8,
                    offsetY: 0
                },
                itemMargin: {
                    horizontal: 16,
                    vertical: 14
                },
                onItemClick: {
                    toggleDataSeries: true
                },
                onItemHover: {
                    highlightDataSeries: true
                },
            },
            markers: {
                size: 6,
                strokeColors: '#fff',
                strokeWidth: 2,
                strokeOpacity: 0.9,
                strokeDashArray: 0,
                fillOpacity: 1,
                shape: "circle",
                radius: 3,
                showNullDataPoints: true,
                hover: {
                    size: 15
                }
            }
        };
        var customer_purchase_time = new ApexCharts(document.querySelector("#customer_purchase_time"), customer_purchase_time_options);
        customer_purchase_time.render();

        var support_thread_statistics_options = {
            series: [{
                name: 'تاپیک',
                color: "#269ffb",
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(0,100) }}
                })
            }, {
                name: 'کامنت',
                color: "#26e7a5",
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(0,200) }}
                })
            }, {
                name: 'لایک',
                color: "#ff6077",
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(0,400) }}
                })
            }],
            chart: {
                locales: [fa_local],
                defaultLocale: 'fa',
                fontFamily: 'iransansx-fanum',
                type: 'bar',
                height: 350
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '55%',
                    endingShape: 'rounded'
                },
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            fill: {
                opacity: 1
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return "" + val
                    }
                }
            },
            xaxis: {
                type: 'datetime',
                min: new Date('2023-05-31').getTime(),
                labels: {
                    datetimeFormatter: {
                        year: 'yyyy',
                        month: 'MMM \'yy',
                        day: 'dd MMM',
                        hour: 'HH:mm'
                    }
                }
            },
            yaxis: {
                show: true,
                showAlways: true,
                showForNullSeries: true,
            },
            legend: {
                show: true,
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '14px',
                markers: {
                    width: 12,
                    height: 12,
                    strokeWidth: 0,
                    strokeColor: '#fff',
                    fillColors: undefined,
                    radius: 12,
                    offsetX: 8,
                    offsetY: 0
                },
                itemMargin: {
                    horizontal: 16,
                    vertical: 14
                },
                onItemClick: {
                    toggleDataSeries: true
                },
                onItemHover: {
                    highlightDataSeries: true
                },
            },
        };
        var support_thread_statistics = new ApexCharts(document.querySelector("#support_thread_statistics"), support_thread_statistics_options);
        support_thread_statistics.render();

        var aggregate_sales_statistics_options = {
            series: [{
                name: 'فروشگاه',
                color: '#008ffb',
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(10,100) }}
                })
            }, {
                name: 'دوره‌ آموزشی ویدیویی',
                color: '#00e396',
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(10,100) }}
                })
            }, {
                name: 'دوره‌ آموزشی هاروارد',
                color: '#feb019',
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(10,100) }}
                })
            }],
            chart: {
                locales: [fa_local],
                defaultLocale: 'fa',
                fontFamily: 'iransansx-fanum',
                type: 'bar',
                height: 350,
                stacked: true,
                toolbar: {
                    show: true
                },
                zoom: {
                    enabled: true
                }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    dataLabels: {
                        total: {
                            enabled: true,
                            offsetX: 0,
                            offsetY: -10,
                            style: {
                                fontSize: '13px',
                                fontWeight: 900,
                                marginBottom: '20px',
                            }
                        }
                    }
                },
            },
            xaxis: {
                type: 'datetime',
                min: new Date('2023-05-31').getTime(),
                labels: {
                    datetimeFormatter: {
                        year: 'yyyy',
                        month: 'MMM \'yy',
                        day: 'dd MMM',
                        hour: 'HH:mm'
                    }
                }
            },

            legend: {
                show: true,
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '14px',
                markers: {
                    width: 12,
                    height: 12,
                    strokeWidth: 0,
                    strokeColor: '#fff',
                    fillColors: undefined,
                    radius: 12,
                    offsetX: 8,
                    offsetY: 0
                },
                itemMargin: {
                    horizontal: 16,
                    vertical: 14
                },
                onItemClick: {
                    toggleDataSeries: true
                },
                onItemHover: {
                    highlightDataSeries: true
                },
            },
        };
        var aggregate_sales_statistics = new ApexCharts(document.querySelector("#aggregate_sales_statistics"), aggregate_sales_statistics_options);
        aggregate_sales_statistics.render();

    </script>
@endsection
