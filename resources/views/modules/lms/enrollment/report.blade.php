@extends('layouts.base')
@section('title', 'گزارش عملکرد دانشجو')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [' گزارش عملکرد دانشجو  میلاد بسحاق'])
    @endcomponent
@endsection
@section('breadcrumb')
    <span class="t-title px-2">گزارش عملکرد میلاد بسحاق در مشاهده دوره متخصص طراحی رابط کاربری</span>
@endsection
@section('content')
    <div class="dash-content">
        <section class="parent">
            <section class="transparent">
                <div class="card-info grid row row-fix mb-2 mb-sm-0">
                    <div class="col-xl-3 col-6">
                        <div class="item active" style="--color-active: var(--primary)">
                            <i class="icon md si-video-queue"></i>
                            <div class="text">
                                <span class="title">٪۳۷ پیشرفت</span>
                                <span class="subtitle d-none d-md-flex">۳۵ از ۱۴۹ جلسه</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-6">
                        <div class="item active" style="--color-active: var(--warning)">
                            <i class="icon md si-emotion-smile"></i>
                            <div class="text">
                                <span class="title">۳.۷ رضایتمندی</span>
                                <span class="subtitle d-none d-md-flex">۲۵ ثبت فیدبک</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-6">
                        <div class="item active" style="--color-active: var(--success)">
                            <i class="icon md si-comments"></i>
                            <div class="text">
                                <span class="title">تعامل</span>
                                <span class="subtitle d-none d-md-flex">۲۴ تاپیک و ۱۲ رپلای</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-6">
                        <div class="item active" style="--color-active: var(--danger)">
                            <i class="icon md si-shopping-bag"></i>
                            <div class="text">
                                <span class="title">خرید در ۲۴ آذر ۱۴۰۲</span>
                                <span class="subtitle d-none d-md-flex">۱۳۴۶ روز با سون لرن</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section data-jsc="tabs">
                <div class="header card-info p-0">
                    <a class="tab-item item active">
                        <i class="icon si-activity"></i>
                        <div class="text">
                            <span class="title">نمودار زمانی</span>
                        </div>
                    </a>
                    <a class="tab-item item">
                        <i class="icon si-playlist-play"></i>
                        <div class="text">
                            <span class="title">وضعیت مشاهده</span>
                        </div>
                    </a>
                </div>
                <div class="tab-content active padding pt-0">
                    <div id="chart_activity"></div>
                    <div class="list-row mt-4">
                        <div class="content bg-danger-7 py-4">
                            <span class="status bg-danger"></span>
                            <i class="icon si-alert-circle text-danger"></i>
                            <span class="title fw-700">
                                جلسات دوره بصورت نامنظم مشاهده و پیگیری می‌شود. میانگین فاصله زمانی بین مشاهده جلسات ۲ هفته می‌باشد که زمان زیادی است.
                            </span>
                        </div>
                    </div>
                    <div class="list-row mt-2">
                        <div class="content bg-success-7 py-4">
                            <span class="status bg-success"></span>
                            <i class="icon si-check-circle text-success"></i>
                            <span class="title fw-700">
                                دانشجو با سرعت و زمان مناسبی درحال مشاهده دوره است.
                            </span>
                        </div>
                    </div>
                </div>
                <div class="tab-content padding pt-0">
                    <div class="row row align-items-center flex-sm-row flex-column-reverse">
                        <div class="col-lg-9 col-sm-8 truncate">
                                        <span class="t-title lg d-inline">
                                            تابلوی دوره متخصص اندروید                                        </span>
                            <span class="badge-secondary-light me-2">۷۳ جلسه</span>
                        </div>
                        <div class="col-lg-3 col-sm-4 mb-2 mb-sm-0">
                            <div class="progress lg">
                                <span style="width: 50%">۵۰٪</span>
                            </div>
                        </div>
                    </div>
                    <div class="course-tableau mt-3 mt-lg-5">
                        <a class="chapter not-visited" onclick="return false" title="اصول و مبانی طراحی"></a>

                        <a class="video completed " href="/item/814" target="_blank" title="آشنایی با اصول و مبانی طراحی"></a>

                        <a class="video completed " href="/item/815" target="_blank" title="چیدمان و طرح بندی (Layout)"></a>

                        <a class="video completed " href="/item/816" target="_blank" title="سلسله مراتب بصری (Visual Hierarchy)"></a>

                        <a class="video completed " href="/item/817" target="_blank" title="انواع رنگ ها ، پالت رنگی و تضاد رنگ ها (Color Palette &amp; Contrast)"></a>

                        <a class="video completed " href="/item/818" target="_blank" title="تایپوگرافی (Typography)"></a>

                        <a class="video completed " href="/item/819" target="_blank" title="فاصله گذاری (Spacing)"></a>

                        <a class="video completed " href="/item/820" target="_blank" title="نویز بصری (Visual Noise)"></a>

                        <a class="video completed " href="/item/821" target="_blank" title="ترکیب بندی (Composition)"></a>

                        <a class="video completed " href="/item/822" target="_blank" title="راهنمای طراحی (Design Guide)"></a>

                        <a class="video completed " href="/item/823" target="_blank" title="الگوهای طراحی (Design Patterns)"></a>

                        <a class="video completed " href="/item/824" target="_blank" title="ثبات در طراحی (Design Consistency)"></a>

                        <a class="video completed " href="/item/825" target="_blank" title="آیکونوگرافی (Iconography)"></a>

                        <a class="video completed " href="/item/826" target="_blank" title="سبک های طراحی (Design Trends)"></a>

                        <a class="video completed " href="/item/827" target="_blank" title="گردش کار در طراحی (Design Workflow)"></a>

                        <a class="video completed " href="/item/828" target="_blank" title="طراحی واکنش گرا و اصول آن (Responsive Design)"></a>


                        <a class="chapter not-visited" onclick="return false" title="کاربرد تجربه کاربری در طراحی رابط کاربری"></a>

                        <a class="video completed " href="/item/863" target="_blank" title="آشنایی با کاربرد تجربه کاربری در طراحی رابط کاربری"></a>

                        <a class="video completed " href="/item/864" target="_blank" title="تفاوت طراحی رابط کاربری (UI) و طراحی تجربه کاربری (UX)"></a>

                        <a class="video completed " href="/item/865" target="_blank" title="اشتباهات رایج در طراحی و Best Practice ها"></a>

                        <a class="video not-visited " href="/item/866" target="_blank" title="تجربه کاربری در وب و موبایل"></a>

                        <a class="video not-visited " href="/item/867" target="_blank" title="قوانین روانشناسی در تجربه کاربری (UX Psychology Principles)"></a>

                        <a class="video not-visited " href="/item/868" target="_blank" title="قوانین تجربه کاربری - گشتالت (UX Principles Gestalt)"></a>

                        <a class="video not-visited " href="/item/869" target="_blank" title="تفکر طراحی (Design Thinking)"></a>

                        <a class="video not-visited " href="/item/870" target="_blank" title="الگوهای اسکن محتوا در صفحه (Scanning Patterns)"></a>


                        <a class="chapter not-visited" onclick="return false" title="آموزش نرم افزار Figma"></a>

                        <a class="video completed " href="/item/1031" target="_blank" title="معرفی و آشنایی با Figma"></a>

                        <a class="video completed " href="/item/1032" target="_blank" title="آشنایی با محیط Figma"></a>

                        <a class="video completed " href="/item/1033" target="_blank" title="صفحات ، آرتبوردها و لایه ها"></a>

                        <a class="video completed " href="/item/1034" target="_blank" title="آشنایی با نوار ابزار (Toolbar)"></a>

                        <a class="video completed " href="/item/1035" target="_blank" title="اشکال و تغییرات روی آنها (Shapes)"></a>

                        <a class="video completed " href="/item/1036" target="_blank" title="ترکیب اشکال (Boolean Operations)"></a>

                        <a class="video completed " href="/item/1037" target="_blank" title="متون و استایل ها آنها (Text &amp; Text Styles)"></a>

                        <a class="video completed " href="/item/1038" target="_blank" title="استایل ها (Styling)"></a>

                        <a class="video completed " href="/item/1039" target="_blank" title="ماسک کردن (Mask)"></a>

                        <a class="video completed " href="/item/1040" target="_blank" title="کامپوننت ها (Components)"></a>

                        <a class="video not-visited " href="/item/1041" target="_blank" title="طراحی بر اساس Grid و Layout"></a>

                        <a class="video not-visited " href="/item/1042" target="_blank" title="پلاگین ها و معرفی آنها (Plugins)"></a>

                        <a class="video not-visited " href="/item/1043" target="_blank" title="خروجی گرفتن (Exporting)"></a>

                        <a class="video visited " href="/item/1044" target="_blank" title="چیدمان خودکار ۱ (Auto Layout)"></a>

                        <a class="video not-visited " href="/item/1045" target="_blank" title="طراحی همزمان و ارسال نظر (Multiplayer &amp; Commenting)"></a>

                        <a class="video not-visited " href="/item/1046" target="_blank" title="آشنایی با Library و استفاده تیمی از کامپوننت ها"></a>

                        <a class="video not-visited " href="/item/1047" target="_blank" title="کلیدهای میانبر"></a>


                        <a class="chapter not-visited" onclick="return false" title="آموزش نرم افزار Adobe XD"></a>

                        <a class="video completed " href="/item/955" target="_blank" title="معرفی و آشنایی با Adobe XD"></a>

                        <a class="video completed " href="/item/956" target="_blank" title="آشنایی با نوار منو بالا (Menu bar)"></a>

                        <a class="video completed " href="/item/957" target="_blank" title="آشنایی با نوار ابزار (Toolbar)"></a>

                        <a class="video completed " href="/item/958" target="_blank" title="آرتبوردها و لایه ها"></a>

                        <a class="video completed " href="/item/959" target="_blank" title="چیدمان و مرتب سازی (Align)"></a>

                        <a class="video completed " href="/item/960" target="_blank" title="اشکال و تغییرات روی آنها (Shapes)"></a>

                        <a class="video completed " href="/item/961" target="_blank" title="ترکیب اشکال (Boolean Operations)"></a>

                        <a class="video completed " href="/item/962" target="_blank" title="متون و استایل ها آنها (Text &amp; Text Styles)"></a>

                        <a class="video completed " href="/item/963" target="_blank" title="استایل ها (Styling)"></a>

                        <a class="video completed " href="/item/964" target="_blank" title="ماسک کردن (Mask)"></a>

                        <a class="video completed " href="/item/965" target="_blank" title="کامپوننت ها ، Character Style ها و تب Assets"></a>

                        <a class="video completed " href="/item/966" target="_blank" title="گریدبندی بر اساس Layout و Square"></a>

                        <a class="video completed " href="/item/967" target="_blank" title="پلاگین ها و معرفی آنها (Plugins)"></a>

                        <a class="video completed " href="/item/968" target="_blank" title="خروجی گرفتن (Exporting)"></a>

                        <a class="video completed " href="/item/969" target="_blank" title="کلیدهای میانبر"></a>


                        <a class="chapter not-visited" onclick="return false" title="آموزش نرم افزار Sketch"></a>

                        <a class="video not-visited " href="/item/894" target="_blank" title="آشنایی با نرم افزار Sketch"></a>

                        <a class="video not-visited " href="/item/895" target="_blank" title="آشنایی با ظاهر و امکانات Sketch"></a>

                        <a class="video not-visited " href="/item/896" target="_blank" title="صفحات ، آرتبوردها و لایه ها"></a>

                        <a class="video not-visited " href="/item/897" target="_blank" title="نوار ابزار (Toolbar) - بخش اول"></a>

                        <a class="video not-visited " href="/item/898" target="_blank" title="نوار ابزار (Toolbar) - بخش دوم"></a>

                        <a class="video not-visited " href="/item/899" target="_blank" title="ترکیب اشکال (Boolean Operations)"></a>

                        <a class="video not-visited " href="/item/900" target="_blank" title="اشکال و تغییرات روی آنها (Shapes)"></a>

                        <a class="video not-visited " href="/item/901" target="_blank" title="متون و استایل ها آنها (Text &amp; Text Styles)"></a>

                        <a class="video not-visited " href="/item/902" target="_blank" title="تصاویر (Images)"></a>

                        <a class="video not-visited " href="/item/903" target="_blank" title="ترازبندی لایه ها (Layers Alignment)"></a>

                        <a class="video not-visited " href="/item/904" target="_blank" title="ماسک کردن (Mask)"></a>

                        <a class="video not-visited " href="/item/905" target="_blank" title="طراحی بر اساس Grid و Layout"></a>

                        <a class="video not-visited " href="/item/906" target="_blank" title="سیمبل ها (Symbols)"></a>

                        <a class="video not-visited " href="/item/907" target="_blank" title="نصب پلاگین و معرفی آنها (Plugins)"></a>

                        <a class="video not-visited " href="/item/908" target="_blank" title="خروجی گرفتن (Exporting)"></a>

                        <a class="video not-visited " href="/item/909" target="_blank" title="عناصر پویا (Smart Layout)"></a>

                        <a class="video not-visited " href="/item/910" target="_blank" title="ساخت Library و استفاده در پروژه ها"></a>

                        <a class="video not-visited " href="/item/911" target="_blank" title="کلیدهای میانبر و ساخت آنها"></a>


                        <a class="chapter not-visited" onclick="return false" title="عناصر در طراحی رابط کاربری"></a>

                        <a class="video visited " href="/item/1086" target="_blank" title="آشنایی با عناصر رابط کاربری"></a>

                        <a class="video not-visited " href="/item/1087" target="_blank" title="دکمه ها (Buttons)"></a>

                        <a class="video not-visited " href="/item/1088" target="_blank" title="فیلدهای متنی (Text Fields)"></a>

                        <a class="video not-visited " href="/item/1089" target="_blank" title="لیست های بازشو (Dropdown Lists)"></a>

                        <a class="video not-visited " href="/item/1090" target="_blank" title="لیست ها (Lists)"></a>

                        <a class="video not-visited " href="/item/1091" target="_blank" title="کنترل های اسلایدری (Slider Controls)"></a>

                        <a class="video not-visited " href="/item/1092" target="_blank" title="جعبه های راهنما (Tooltip)"></a>

                        <a class="video not-visited " href="/item/1093" target="_blank" title="کنترل های انتخابی (Selection Controls)"></a>

                        <a class="video not-visited " href="/item/1094" target="_blank" title="لیبل ها (Labels)"></a>

                        <a class="video not-visited " href="/item/1095" target="_blank" title="چیپ ها (Chips)"></a>

                        <a class="video not-visited " href="/item/1096" target="_blank" title="کارت ها (Cards)"></a>

                        <a class="video not-visited " href="/item/1097" target="_blank" title="جعبه های دیالوگ (Dialogs)"></a>

                        <a class="video not-visited " href="/item/1098" target="_blank" title="تقسیم کننده ها (Dividers)"></a>

                        <a class="video not-visited " href="/item/1099" target="_blank" title="تب ها (Tabs)"></a>

                        <a class="video not-visited " href="/item/1100" target="_blank" title="منو ها (Menus)"></a>

                        <a class="video not-visited " href="/item/1101" target="_blank" title="نمودارها (Charts)"></a>

                        <a class="video completed " href="/item/1102" target="_blank" title="استپرها (Steppers)"></a>

                        <a class="video not-visited " href="/item/1103" target="_blank" title="نوبار پایین (Bottom Navigation)"></a>

                        <a class="video not-visited " href="/item/1104" target="_blank" title="جدول ها (Tables)"></a>


                        <a class="chapter not-visited" onclick="return false" title="طراحی وایرفریم (Wireframing)"></a>

                        <a class="video not-visited " href="/item/1145" target="_blank" title="معرفی و آشنایی Wireframe"></a>

                        <a class="video not-visited " href="/item/1146" target="_blank" title="آشنایی با وایرفریم ، انواع آن و ابزارهای مورد نیاز"></a>

                        <a class="video not-visited " href="/item/1147" target="_blank" title="گردش کاربر (Userflow)"></a>

                        <a class="video visited " href="/item/1148" target="_blank" title="پروژه طراحی Userflow"></a>

                        <a class="video not-visited " href="/item/1149" target="_blank" title="طراحی وایرفریم در Adobe XD ، Figma و Sketch"></a>

                        <a class="video not-visited " href="/item/1150" target="_blank" title="پروژه طراحی Wireframe"></a>


                        <a class="chapter not-visited" onclick="return false" title="نحوه ایده پردازی ، شروع طراحی و ارائه طرح"></a>

                        <a class="video completed " href="/item/1216" target="_blank" title="شروع ایده پردازی و ابزارهای مورد نیاز"></a>

                        <a class="video visited " href="/item/1217" target="_blank" title="معرفی منابع برای ایده پردازی"></a>

                        <a class="video not-visited " href="/item/1218" target="_blank" title="جستجو و بررسی محصولات مشابه"></a>


                        <a class="chapter not-visited" onclick="return false" title="طراحی پروژه های عملی رابط کاربری با Figma"></a>

                        <a class="video not-visited " href="/item/1281" target="_blank" title="طراحی اپلیکیشن فروشگاه آنلاین در Figma - بخش اول"></a>

                        <a class="video completed " href="/item/1282" target="_blank" title="طراحی اپلیکیشن فروشگاه آنلاین در Figma - بخش دوم"></a>

                        <a class="video not-visited " href="/item/1283" target="_blank" title="طراحی پنل مدیریت در Figma - بخش اول"></a>

                        <a class="video completed " href="/item/1284" target="_blank" title="طراحی پنل مدیریت در Figma - بخش  دوم"></a>


                        <a class="chapter not-visited" onclick="return false" title="طراحی پروژه های عملی رابط کاربری با Adobe XD"></a>

                        <a class="video not-visited " href="/item/1285" target="_blank" title="طراحی وب سایت 7Learn در Adobe XD - بخش اول"></a>

                        <a class="video not-visited " href="/item/1286" target="_blank" title="طراحی وب سایت 7Learn در Adobe XD - بخش دوم"></a>

                        <a class="video not-visited " href="/item/1287" target="_blank" title="طراحی وب سایت فروشگاه آنلاین در Adobe XD - بخش اول"></a>

                        <a class="video not-visited " href="/item/1288" target="_blank" title="طراحی وب سایت فروشگاه آنلاین در Adobe XD - بخش دوم"></a>

                        <a class="video completed " href="/item/1289" target="_blank" title="طراحی وب سایت فروشگاه آنلاین در Adobe XD - بخش سوم"></a>


                        <a class="chapter not-visited" onclick="return false" title="تعامل با تیم های برنامه نویسی"></a>

                        <a class="video not-visited " href="/item/1375" target="_blank" title="تعامل و ارتباط با برنامه نویس - قسمت اول"></a>

                        <a class="video started  current si-play" href="/item/1376" target="_blank" title="تعامل و ارتباط با برنامه نویس - قسمت دوم"></a>

                        <a class="video not-visited " href="/item/1377" target="_blank" title="تعامل از طریق Zeplin"></a>

                        <a class="video not-visited " href="/item/1378" target="_blank" title="تعامل از طریق Figma"></a>


                        <a class="chapter not-visited" onclick="return false" title="پروتوتایپ و پیشنمایش محصول (Prototyping &amp; Interactivity)"></a>

                        <a class="video completed " href="/item/1445" target="_blank" title="آشنایی با پروتوتایپ و انواع آن - قسمت اول"></a>

                        <a class="video completed " href="/item/1446" target="_blank" title="آشنایی با پروتوتایپ و انواع آن - قسمت دوم"></a>

                        <a class="video completed " href="/item/1447" target="_blank" title="آشنایی با پروتوتایپ و انواع آن - قسمت سوم"></a>

                        <a class="video completed " href="/item/1448" target="_blank" title="پروتوتایپ در Figma - قسمت اول"></a>

                        <a class="video not-visited " href="/item/1449" target="_blank" title="پروتوتایپ در Figma - قسمت دوم"></a>

                        <a class="video not-visited " href="/item/1450" target="_blank" title="پروتوتایپ در Figma - قسمت سوم"></a>

                        <a class="video not-visited " href="/item/1451" target="_blank" title="پروتوتایپ در Adobe XD - قسمت اول"></a>

                        <a class="video not-visited " href="/item/1452" target="_blank" title="پروتوتایپ در Adobe XD - قسمت دوم"></a>

                        <a class="video not-visited " href="/item/1453" target="_blank" title="پروتوتایپ در Adobe XD - قسمت سوم"></a>


                        <a class="chapter not-visited" onclick="return false" title="بوت کمپ عملی طراحی رابط کاربری (۳۰ پروژه در ۹۰ روز)"></a>

                        <a class="video completed " href="/item/1541" target="_blank" title="نکات بسیار مهم برای شروع بوت کمپ طراحی رابط کاربری"></a>

                    </div>
                </div>
            </section>
            <section data-jsc="tabs">
                <div class="header card-info p-0">
                    <a class="tab-item item active">
                        <i class="icon si-video-queue"></i>
                        <div class="text">
                            <span class="title">آخرین مشاهدات</span>
                        </div>
                    </a>
                    <a class="tab-item item">
                        <i class="icon si-comment-2-question"></i>
                        <div class="text">
                            <span class="title">سوالات</span>
                        </div>
                    </a>
                    <a class="tab-item item">
                        <i class="icon si-comment-2-text"></i>
                        <div class="text">
                            <span class="title">نظرات</span>
                        </div>
                    </a>
                </div>
                <div class="tab-content active">
                    <div class="list lg inline b-0 padding-x pb-3">
                        <a href="#">
                            <i class="icon si-play-circle-r"></i>
                            <span>آشنایی با اصول و مبانی طراحی</span>
                        </a>
                        <a href="#">
                            <i class="icon si-play-circle-r"></i>
                            <span>چیدمان و طرح بندی</span>
                        </a>
                        <a href="#">
                            <i class="icon si-play-circle-r"></i>
                            <span>سلسله مراتب بصری</span>
                        </a>
                        <a href="#">
                            <i class="icon si-play-circle-r"></i>
                            <span>انواع رنگ ها ، پالت رنگی و تضاد رنگ هاانواع رنگ ها ، پالت رنگی و تضاد رنگ ها</span>
                        </a>
                        <a href="#">
                            <i class="icon si-play-circle-r"></i>
                            <span>تایپوگرافی</span>
                        </a>
                    </div>
                </div>
                <div class="tab-content padding-y">
                    <a href="#" class="list-row">
                        <div class="content">

                            <div class="scrollable">
                                <div class="info">
                                    <span class="title">0</span>
                                    <span class="subtitle">پاسخ</span>
                                </div>
                                <div class="list-col full">
                                    <span class="title md">چگونه خط به خط کدها را تست کنم تا به ایراد برسم؟</span>
                                    <small class="subtitle">
                                        <img class="avatar sm d-none d-sm-inline" title="هاني روحانی" src="{{ asset('img/demo/avatar/10.png') }}">
                                        هاني روحانی
                                    </small>
                                </div>
                            </div>
                            <span class="subtitle d-none d-lg-flex">بدون پاسخ</span>
                            <div class="list-col ltr md-fit">
            <span class="badge-danger-light w-md-100 w-fit">
                <i class="si-folder py-2 py-md-0"></i>
                <span class="d-none d-md-inline">بسته شده</span>
            </span>
                            </div>
                        </div>
                    </a>
                    <a href="#" class="list-row">
                        <div class="content">

                            <div class="scrollable">
                                <div class="info">
                                    <span class="title">0</span>
                                    <span class="subtitle">پاسخ</span>
                                </div>
                                <div class="list-col full">
                                    <span class="title md">ناموفق بودن در پیاده سازی</span>
                                    <small class="subtitle">
                                        <img class="avatar sm d-none d-sm-inline" title="هاني روحانی" src="{{ asset('img/demo/avatar/10.png') }}">
                                        هاني روحانی
                                    </small>
                                </div>
                            </div>
                            <span class="subtitle d-none d-lg-flex">بدون پاسخ</span>
                            <div class="list-col ltr md-fit">
            <span class="badge-warning-light w-md-100 w-fit">
                <i class="si-timer py-2 py-md-0"></i>
                <span class="d-none d-md-inline">پاسخ سوال کننده</span>
            </span>
                            </div>
                        </div>
                    </a>
                    <a href="#" class="list-row">
                        <div class="content">

                            <div class="scrollable">
                                <div class="info">
                                    <span class="title">0</span>
                                    <span class="subtitle">پاسخ</span>
                                </div>
                                <div class="list-col full">
                                    <span class="title md">نکته اموزشی - خلاصه درس نصب وردپرس در لوکال  و ایجاد دیتابیس قبل از نصب</span>
                                    <small class="subtitle">
                                        <img class="avatar sm d-none d-sm-inline" title="هاني روحانی" src="{{ asset('img/demo/avatar/10.png') }}">
                                        هاني روحانی
                                    </small>
                                </div>
                            </div>
                            <span class="subtitle d-none d-lg-flex">بدون پاسخ</span>
                            <div class="list-col ltr md-fit">
            <span class="badge-success-light w-md-100 w-fit">
                <i class="si-check-circle py-2 py-md-0"></i>
                <span class="d-none d-md-inline">حل شده</span>
            </span>
                            </div>
                        </div>
                    </a>
                    <a href="#" class="list-row">
                        <div class="content">

                            <div class="scrollable">
                                <div class="info">
                                    <span class="title">0</span>
                                    <span class="subtitle">پاسخ</span>
                                </div>
                                <div class="list-col full">
                                    <span class="title md">فرق فانگشن با متغییر چیست؟</span>
                                    <small class="subtitle">
                                        <img class="avatar sm d-none d-sm-inline" title="هاني روحانی" src="{{ asset('img/demo/avatar/10.png') }}">
                                        هاني روحانی
                                    </small>
                                </div>
                            </div>
                            <span class="subtitle d-none d-lg-flex">بدون پاسخ</span>
                            <div class="list-col ltr md-fit">
            <span class="badge-danger-light w-md-100 w-fit">
                <i class="si-folder py-2 py-md-0"></i>
                <span class="d-none d-md-inline">بسته شده</span>
            </span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="tab-content padding-bottom">
                    <div class="list-row head">
                        <div class="content align-items-center">
                            <div class="list-col md">
                                <span class="title">نویسنده</span>
                            </div>
                            <i class="avatar lg icon si-comment-text op-0 d-none d-sm-flex"></i>
                            <div class="list-col flex-grow-1">
                                <span class="title">دیدگاه</span>
                            </div>
                        </div>
                    </div>
                    <div class="list-row type-text comment approved">
                        <div class="content flex-wrap">
                            <img class="avatar lg position-sm-absolute start-pos-8" src="https://s.gravatar.com/avatar/0911e38df54cc8ffcfd129e17963e7ef?d=mm">
                            <div class="list-col md">
                                <span class="title">لقمان آوند <small class="microtitle pe-1">(۳۱ اردیبهشت ۱۴۰۲)</small></span>
                                <a href="#" class="subtitle text-primary-dark">avand.loghman@gmail.com</a>
                            </div>
                            <div class="list-col flex-grow-1 pe-4 me-2 pe-sm-0 me-sm-0">
                                <a href="#" class="subtitle text-primary-dark truncate d-block"><i class="si-chart-bar text-primary-dark ps-2 top-pos-3 position-relative"></i>تدریس، می‌خواهد مدیر دبستان بشود! غرض‌شان این بود.
                                </a>
                                <p class="subtitle">بود. در سالون میزها را چیده بودیم البته از معلمی، هم اُقم نشسته بود. سیگاری آتش زدم و آخر سر هم به خودش نگفته.</p>
                            </div>
                        </div>
                    </div>
                    <div class="list-row type-text comment approved bg-warning-5 ">
                        <div class="content flex-wrap">
                            <span class="status bg-warning"></span>
                            <img class="avatar lg position-sm-absolute start-pos-8" src="https://s.gravatar.com/avatar/0911e38df54cc8ffcfd129e17963e7ef?d=mm">
                            <div class="list-col md">
                                <span class="title">لقمان آوند <small class="microtitle pe-1">(۳۱ اردیبهشت ۱۴۰۲)</small></span>
                                <a href="#" class="subtitle text-primary-dark">avand.loghman@gmail.com</a>
                            </div>
                            <div class="list-col flex-grow-1 pe-4 me-2 pe-sm-0 me-sm-0">
                                <a href="#" class="subtitle text-primary-dark truncate d-block"><i class="si-chart-bar text-primary-dark ps-2 top-pos-3 position-relative"></i>ناظم به پسرش درس خصوصی می‌داد قول مساعد گرفته بود..
                                </a>
                                <p class="subtitle">باهم کنار آمده بودند. و قرار و فردا یک گزارش مفصل به امضای مدیر مدرسه بودم و فرستادش بالا. کاغذش را با این قضیه.</p>
                            </div>
                        </div>
                    </div>
                    <div class="list-row type-text comment approved">
                        <div class="content flex-wrap">
                            <img class="avatar lg position-sm-absolute start-pos-8" src="https://s.gravatar.com/avatar/0911e38df54cc8ffcfd129e17963e7ef?d=mm">
                            <div class="list-col md">
                                <span class="title">لقمان آوند <small class="microtitle pe-1">(۳۱ اردیبهشت ۱۴۰۲)</small></span>
                                <a href="#" class="subtitle text-primary-dark">avand.loghman@gmail.com</a>
                            </div>
                            <div class="list-col flex-grow-1 pe-4 me-2 pe-sm-0 me-sm-0">
                                <a href="#" class="subtitle text-primary-dark truncate d-block"><i class="si-chart-bar text-primary-dark ps-2 top-pos-3 position-relative"></i>از دور علم افراشته‌ی هیکل معلم کلاس چهار خیلی گنده بود. دو تای یک.
                                </a>
                                <p class="subtitle">ندارد این قدر بود که این گوشه‌ی از زندگی را طبق دستور عکاس‌باشی فلان خانه‌ی بندری ببینم. اما حالا یک مرد اتو.</p>
                            </div>
                        </div>
                    </div>
                    <div class="list-row type-text comment approved">
                        <div class="content flex-wrap">
                            <img class="avatar lg position-sm-absolute start-pos-8" src="https://s.gravatar.com/avatar/0911e38df54cc8ffcfd129e17963e7ef?d=mm">
                            <div class="list-col md">
                                <span class="title">لقمان آوند <small class="microtitle pe-1">(۳۱ اردیبهشت ۱۴۰۲)</small></span>
                                <a href="#" class="subtitle text-primary-dark">avand.loghman@gmail.com</a>
                            </div>
                            <div class="list-col flex-grow-1 pe-4 me-2 pe-sm-0 me-sm-0">
                                <a href="#" class="subtitle text-primary-dark truncate d-block"><i class="si-chart-bar text-primary-dark ps-2 top-pos-3 position-relative"></i>با صدای بلند، جوری که در ماند. یعنی ساکت ماند. آب سرد، عرق بیدمشک، سیگار.
                                </a>
                                <p class="subtitle">جونی کندم آقا تا آن‌ها را روی میز گذاشتم و آمدم توی ایوان. در بزرگ آهنی مدرسه بیرون می‌رفت و فراش جدید آمد تو..</p>
                            </div>
                        </div>
                    </div>
                    <div class="list-row type-text comment approved  bg-warning-5 ">
                        <div class="content flex-wrap">
                            <span class="status bg-warning"></span>
                            <img class="avatar lg position-sm-absolute start-pos-8" src="https://s.gravatar.com/avatar/0911e38df54cc8ffcfd129e17963e7ef?d=mm">
                            <div class="list-col md">
                                <span class="title">لقمان آوند <small class="microtitle pe-1">(۳۱ اردیبهشت ۱۴۰۲)</small></span>
                                <a href="#" class="subtitle text-primary-dark">avand.loghman@gmail.com</a>
                            </div>
                            <div class="list-col flex-grow-1 pe-4 me-2 pe-sm-0 me-sm-0">
                                <a href="#" class="subtitle text-primary-dark truncate d-block"><i class="si-chart-bar text-primary-dark ps-2 top-pos-3 position-relative"></i>با صدای بلند، جوری که در ماند. یعنی ساکت ماند. آب سرد، عرق بیدمشک، سیگار.
                                </a>
                                <p class="subtitle">که صدای سوز و بریز بچه‌ها به پیشبازم آمد. تند کردم. پنج تا شاگرد. دیگر حسابی مدیر مدرسه هم پهلوی خودش باشد..</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item">
                        <i class="icon si-route"></i>
                        <div class="text">
                            <span class="title">پیگیری‌های تیم فروش و پشتیبانی</span>
                        </div>
                    </div>
                </div>
                <div class="content pt-2">
                    <div class="list-row">
                        <div class="content">
                            <div class="scrollable">
                                <img class="avatar lg" src="{{ asset('img/demo/avatar').'/'.FAKER('avatar') }}"
                                     alt="{{ FAKER('full_name') }}">
                                <div class="list-col">
                                    <span class="title text-primary">{{ FAKER('full_name') }}</span>
                                    <small class="subtitle"><?= FAKER('course') ?></small>
                                </div>
                                <div class="separator"></div>
                                <div class="list-col">
                                <span class="title"><i
                                        class="si-check-circle text-primary"></i>{{ FAKER('full_name') }}</span>
                                    <small class="subtitle">{{ FAKER('email') }}</small>
                                    <a href="tell:{{ FAKER('mobile') }}" class="subtitle">{{ FAKER('mobile') }}</a>
                                </div>
                                <div class="list-col lg">
                                    <span class="title">سبد رها شده <span
                                            class="badge-primary sm">{{ 'مهم' }}</span></span>
                                    <small
                                        class="subtitle">{{ 'سبد خرید نقدی با مبلغ ' . FAKER('price') . ' تومان'}}</small>
                                </div>
                            </div>
                            <div class="list-col">
                                <small class="subtitle justify-content-end">پیگیری بعدی</small>
                                <span class="title text-danger justify-content-end">{{ FAKER('date') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </section>
    </div>
@endsection
@section('modals')
@endsection
@section('footer')
    @include('Script::apexcharts')
    <script>
        $(document).ready(function ($) {
            var chart_activity_opdtions = {
                // title: {
                //     text: 'بازه زمانی گزارش از تاریخ ثبت‌نام دانشجو می‌باشد',
                //     align: 'center',
                //     margin: 10,
                //     offsetX: 0,
                //     offsetY: 0,
                //     floating: false,
                //     style: {
                //         fontSize:  '14px',
                //         fontWeight:  'bold',
                //         fontFamily:  undefined,
                //         color:  '#263238'
                //     },
                // },
                colors: ["#2679d5", "#d9b42d", "#05e293", "#a492e0", "#ff5971"],
                chart: {
                    fontFamily: 'var(--base-font-family)',
                    type: 'scatter',
                    height: 350,
                    zoom: {
                        enabled: false,
                        type: "xy"
                    },
                    toolbar: {
                        show: false
                    }
                },
                series: [
                    { name: 'صبح', data: [7, 8, 10, 7, 6,7, 8, 10, 7, 6, 7, 6] },
                    { name: 'ظهر', data: [12,13,16,12,15,12,13,16,12,15,12,15,] },
                    { name: 'عصر', data: [17,19,16,16,19,17,19,16,16,19,17,19 ] },
                    { name: 'شب', data: [20,22,21,23,21,20,22,21,23,21,23,21] },
                    { name: 'نیمه شب', data: [ 1,4,2,5,3,1,4,2,5,3,4,4] },
                ],
                xaxis: {
                    type: "category",
                    categories: [
                        "فروردین",
                        "اردیبهشت",
                        "خرداد",
                        "تیر",
                        "مرداد",
                        "شهریور",
                        "مهر",
                        "آبان",
                        "آذر",
                        "دی",
                        "بهمن",
                        "اسفند"
                    ],
                    tickAmount: 12,
                    tickPlacement: 'between'
                },
                yaxis: {
                    show: true,
                    showAlways: true,
                    showForNullSeries: true,
                    labels: {
                        show: true,
                        align: 'right',
                        offsetX: -14,
                        offsetY: 2,
                        rotate: 0,
                    },
                },
                tooltip: {
                    enabled: true,
                    shared: true,
                    followCursor: false,
                    intersect: false,
                    inverseOrder: false,
                    style: {
                        fontSize: '12px',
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
                }
            };
            var chart_actidvity = new ApexCharts(document.querySelector("#chart_dactivity"), chart_activity_opdtions);
            chart_actidvity.render();


            var chart_activity_options = {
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
                        name: 'صبح',
                        color: "#269ffb",
                        data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                            min: 0,
                            max: {{ rand(0,24) }}
                        })
                    },
                    {
                        name: 'ظهر',
                        color: "#FEB019",
                        data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                            min: 0,
                            max: {{ rand(0,24) }}
                        })
                    },
                    {
                        name: 'عصر',
                        color: "#26e7a5",
                        data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                            min: 0,
                            max: {{ rand(0,24) }}
                        })
                    },
                    {
                        name: 'شب',
                        color: "#a492e0",
                        data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                            min: 0,
                            max: {{ rand(0,24) }}
                        })
                    },
                    {
                        name: 'نیمه شب',
                        color: "#ff5971",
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
            var chart_activity = new ApexCharts(document.querySelector("#chart_activity"), chart_activity_options);
            chart_activity.render();
        });
    </script>
@endsection
