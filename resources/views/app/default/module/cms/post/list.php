<?php include_once '../../../layout/header.php' ?>
<body class="dash-base sidebar-expanded">
<?php include_once '../../../layout/quickbar.php' ?>
<div class="dash-screen">
    <?php include_once '../../../layout/navbar-dashboard.php'; ?>
    <?php include_once '../../../layout/sidebar.php'; ?>
    <div class="dash-content p-stable">
        <section class="parent">
            <section class="transparent">
                <div class="card-info grid row row-fix mb-2 mb-sm-0">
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
                                <span class="subtitle d-none d-md-flex">با سون لرن</span>
                            </div>
                            <div class="overlay">۳۴۱۶ روز پیش شما به جمع سون لرنی ها پیوستید، از همراهی تون متشکریم
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section>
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

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/814"
                           target="_blank" title="آشنایی با اصول و مبانی طراحی"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/815"
                           target="_blank" title="چیدمان و طرح بندی (Layout)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/816"
                           target="_blank" title="سلسله مراتب بصری (Visual Hierarchy)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/817"
                           target="_blank"
                           title="انواع رنگ ها ، پالت رنگی و تضاد رنگ ها (Color Palette &amp; Contrast)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/818"
                           target="_blank" title="تایپوگرافی (Typography)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/819"
                           target="_blank" title="فاصله گذاری (Spacing)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/820"
                           target="_blank" title="نویز بصری (Visual Noise)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/821"
                           target="_blank" title="ترکیب بندی (Composition)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/822"
                           target="_blank" title="راهنمای طراحی (Design Guide)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/823"
                           target="_blank" title="الگوهای طراحی (Design Patterns)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/824"
                           target="_blank" title="ثبات در طراحی (Design Consistency)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/825"
                           target="_blank" title="آیکونوگرافی (Iconography)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/826"
                           target="_blank" title="سبک های طراحی (Design Trends)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/827"
                           target="_blank" title="گردش کار در طراحی (Design Workflow)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/828"
                           target="_blank" title="طراحی واکنش گرا و اصول آن (Responsive Design)"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="کاربرد تجربه کاربری در طراحی رابط کاربری"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/863"
                           target="_blank" title="آشنایی با کاربرد تجربه کاربری در طراحی رابط کاربری"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/864"
                           target="_blank" title="تفاوت طراحی رابط کاربری (UI) و طراحی تجربه کاربری (UX)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/865"
                           target="_blank" title="اشتباهات رایج در طراحی و Best Practice ها"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/866"
                           target="_blank" title="تجربه کاربری در وب و موبایل"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/867"
                           target="_blank"
                           title="قوانین روانشناسی در تجربه کاربری (UX Psychology Principles)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/868"
                           target="_blank" title="قوانین تجربه کاربری - گشتالت (UX Principles Gestalt)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/869"
                           target="_blank" title="تفکر طراحی (Design Thinking)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/870"
                           target="_blank" title="الگوهای اسکن محتوا در صفحه (Scanning Patterns)"></a>


                        <a class="chapter not-visited" onclick="return false" title="آموزش نرم افزار Figma"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1031"
                           target="_blank" title="معرفی و آشنایی با Figma"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1032"
                           target="_blank" title="آشنایی با محیط Figma"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1033"
                           target="_blank" title="صفحات ، آرتبوردها و لایه ها"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1034"
                           target="_blank" title="آشنایی با نوار ابزار (Toolbar)"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1035"
                           target="_blank" title="اشکال و تغییرات روی آنها (Shapes)"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1036"
                           target="_blank" title="ترکیب اشکال (Boolean Operations)"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1037"
                           target="_blank" title="متون و استایل ها آنها (Text &amp; Text Styles)"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1038"
                           target="_blank" title="استایل ها (Styling)"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1039"
                           target="_blank" title="ماسک کردن (Mask)"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1040"
                           target="_blank" title="کامپوننت ها (Components)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1041"
                           target="_blank" title="طراحی بر اساس Grid و Layout"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1042"
                           target="_blank" title="پلاگین ها و معرفی آنها (Plugins)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1043"
                           target="_blank" title="خروجی گرفتن (Exporting)"></a>

                        <a class="video visited " href="https://dev.7learn.com/app/product/ui-expert/item/1044"
                           target="_blank" title="چیدمان خودکار ۱ (Auto Layout)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1045"
                           target="_blank" title="طراحی همزمان و ارسال نظر (Multiplayer &amp; Commenting)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1046"
                           target="_blank" title="آشنایی با Library و استفاده تیمی از کامپوننت ها"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1047"
                           target="_blank" title="کلیدهای میانبر"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="آموزش نرم افزار Adobe XD"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/955"
                           target="_blank" title="معرفی و آشنایی با Adobe XD"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/956"
                           target="_blank" title="آشنایی با نوار منو بالا (Menu bar)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/957"
                           target="_blank" title="آشنایی با نوار ابزار (Toolbar)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/958"
                           target="_blank" title="آرتبوردها و لایه ها"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/959"
                           target="_blank" title="چیدمان و مرتب سازی (Align)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/960"
                           target="_blank" title="اشکال و تغییرات روی آنها (Shapes)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/961"
                           target="_blank" title="ترکیب اشکال (Boolean Operations)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/962"
                           target="_blank" title="متون و استایل ها آنها (Text &amp; Text Styles)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/963"
                           target="_blank" title="استایل ها (Styling)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/964"
                           target="_blank" title="ماسک کردن (Mask)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/965"
                           target="_blank" title="کامپوننت ها ، Character Style ها و تب Assets"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/966"
                           target="_blank" title="گریدبندی بر اساس Layout و Square"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/967"
                           target="_blank" title="پلاگین ها و معرفی آنها (Plugins)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/968"
                           target="_blank" title="خروجی گرفتن (Exporting)"></a>

                        <a class="video completed " href="https://dev.7learn.com/app/product/ui-expert/item/969"
                           target="_blank" title="کلیدهای میانبر"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="آموزش نرم افزار Sketch"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/894"
                           target="_blank" title="آشنایی با نرم افزار Sketch"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/895"
                           target="_blank" title="آشنایی با ظاهر و امکانات Sketch"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/896"
                           target="_blank" title="صفحات ، آرتبوردها و لایه ها"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/897"
                           target="_blank" title="نوار ابزار (Toolbar) - بخش اول"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/898"
                           target="_blank" title="نوار ابزار (Toolbar) - بخش دوم"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/899"
                           target="_blank" title="ترکیب اشکال (Boolean Operations)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/900"
                           target="_blank" title="اشکال و تغییرات روی آنها (Shapes)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/901"
                           target="_blank" title="متون و استایل ها آنها (Text &amp; Text Styles)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/902"
                           target="_blank" title="تصاویر (Images)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/903"
                           target="_blank" title="ترازبندی لایه ها (Layers Alignment)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/904"
                           target="_blank" title="ماسک کردن (Mask)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/905"
                           target="_blank" title="طراحی بر اساس Grid و Layout"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/906"
                           target="_blank" title="سیمبل ها (Symbols)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/907"
                           target="_blank" title="نصب پلاگین و معرفی آنها (Plugins)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/908"
                           target="_blank" title="خروجی گرفتن (Exporting)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/909"
                           target="_blank" title="عناصر پویا (Smart Layout)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/910"
                           target="_blank" title="ساخت Library و استفاده در پروژه ها"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/911"
                           target="_blank" title="کلیدهای میانبر و ساخت آنها"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="عناصر در طراحی رابط کاربری"></a>

                        <a class="video visited " href="https://dev.7learn.com/app/product/ui-expert/item/1086"
                           target="_blank" title="آشنایی با عناصر رابط کاربری"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1087"
                           target="_blank" title="دکمه ها (Buttons)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1088"
                           target="_blank" title="فیلدهای متنی (Text Fields)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1089"
                           target="_blank" title="لیست های بازشو (Dropdown Lists)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1090"
                           target="_blank" title="لیست ها (Lists)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1091"
                           target="_blank" title="کنترل های اسلایدری (Slider Controls)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1092"
                           target="_blank" title="جعبه های راهنما (Tooltip)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1093"
                           target="_blank" title="کنترل های انتخابی (Selection Controls)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1094"
                           target="_blank" title="لیبل ها (Labels)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1095"
                           target="_blank" title="چیپ ها (Chips)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1096"
                           target="_blank" title="کارت ها (Cards)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1097"
                           target="_blank" title="جعبه های دیالوگ (Dialogs)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1098"
                           target="_blank" title="تقسیم کننده ها (Dividers)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1099"
                           target="_blank" title="تب ها (Tabs)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1100"
                           target="_blank" title="منو ها (Menus)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1101"
                           target="_blank" title="نمودارها (Charts)"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1102"
                           target="_blank" title="استپرها (Steppers)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1103"
                           target="_blank" title="نوبار پایین (Bottom Navigation)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1104"
                           target="_blank" title="جدول ها (Tables)"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="طراحی وایرفریم (Wireframing)"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1145"
                           target="_blank" title="معرفی و آشنایی Wireframe"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1146"
                           target="_blank" title="آشنایی با وایرفریم ، انواع آن و ابزارهای مورد نیاز"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1147"
                           target="_blank" title="گردش کاربر (Userflow)"></a>

                        <a class="video visited " href="https://dev.7learn.com/app/product/ui-expert/item/1148"
                           target="_blank" title="پروژه طراحی Userflow"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1149"
                           target="_blank" title="طراحی وایرفریم در Adobe XD ، Figma و Sketch"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1150"
                           target="_blank" title="پروژه طراحی Wireframe"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="نحوه ایده پردازی ، شروع طراحی و ارائه طرح"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1216"
                           target="_blank" title="شروع ایده پردازی و ابزارهای مورد نیاز"></a>

                        <a class="video visited " href="https://dev.7learn.com/app/product/ui-expert/item/1217"
                           target="_blank" title="معرفی منابع برای ایده پردازی"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1218"
                           target="_blank" title="جستجو و بررسی محصولات مشابه"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="طراحی پروژه های عملی رابط کاربری با Figma"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1281"
                           target="_blank" title="طراحی اپلیکیشن فروشگاه آنلاین در Figma - بخش اول"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1282"
                           target="_blank" title="طراحی اپلیکیشن فروشگاه آنلاین در Figma - بخش دوم"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1283"
                           target="_blank" title="طراحی پنل مدیریت در Figma - بخش اول"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1284"
                           target="_blank" title="طراحی پنل مدیریت در Figma - بخش  دوم"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="طراحی پروژه های عملی رابط کاربری با Adobe XD"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1285"
                           target="_blank" title="طراحی وب سایت 7Learn در Adobe XD - بخش اول"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1286"
                           target="_blank" title="طراحی وب سایت 7Learn در Adobe XD - بخش دوم"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1287"
                           target="_blank" title="طراحی وب سایت فروشگاه آنلاین در Adobe XD - بخش اول"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1288"
                           target="_blank" title="طراحی وب سایت فروشگاه آنلاین در Adobe XD - بخش دوم"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1289"
                           target="_blank" title="طراحی وب سایت فروشگاه آنلاین در Adobe XD - بخش سوم"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="تعامل با تیم های برنامه نویسی"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1375"
                           target="_blank" title="تعامل و ارتباط با برنامه نویس - قسمت اول"></a>

                        <a class="video started  current si-play"
                           href="https://dev.7learn.com/app/product/ui-expert/item/1376" target="_blank"
                           title="تعامل و ارتباط با برنامه نویس - قسمت دوم"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1377"
                           target="_blank" title="تعامل از طریق Zeplin"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1378"
                           target="_blank" title="تعامل از طریق Figma"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="پروتوتایپ و پیشنمایش محصول (Prototyping &amp; Interactivity)"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1445"
                           target="_blank" title="آشنایی با پروتوتایپ و انواع آن - قسمت اول"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1446"
                           target="_blank" title="آشنایی با پروتوتایپ و انواع آن - قسمت دوم"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1447"
                           target="_blank" title="آشنایی با پروتوتایپ و انواع آن - قسمت سوم"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1448"
                           target="_blank" title="پروتوتایپ در Figma - قسمت اول"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1449"
                           target="_blank" title="پروتوتایپ در Figma - قسمت دوم"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1450"
                           target="_blank" title="پروتوتایپ در Figma - قسمت سوم"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1451"
                           target="_blank" title="پروتوتایپ در Adobe XD - قسمت اول"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1452"
                           target="_blank" title="پروتوتایپ در Adobe XD - قسمت دوم"></a>

                        <a class="video not-visited "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1453"
                           target="_blank" title="پروتوتایپ در Adobe XD - قسمت سوم"></a>


                        <a class="chapter not-visited" onclick="return false"
                           title="بوت کمپ عملی طراحی رابط کاربری (۳۰ پروژه در ۹۰ روز)"></a>

                        <a class="video completed "
                           href="https://dev.7learn.com/app/product/ui-expert/item/1541"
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
            <section>
                <div class="header card-info p-0">
                    <a class="item active">
                        <i class="icon si-comments"></i>
                        <div class="text">
                            <span class="title">وضعیت تاپیک های شما</span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-shopping-bag"></i>
                        <div class="text">
                            <span class="title">فروش دوره‌ها</span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-chart-line"></i>
                        <div class="text">
                            <span class="title">فروش کلی</span>
                        </div>
                    </a>
                </div>
                <div class="content padding pt-0">
                    <div class="row">
                        <div class="col-12 pb-5">
                            <div class="row">
                                <div class="col-xl-2 col-md-3 col-sm-4">
                                    <select name="" id="" class="select-js-sm-full">
                                        <?php for($i=1;$i<=4;$i++): ?>
                                            <option value=""><?=FAKER('course') ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-xl-4 col-md-5 col-sm-8">
                                    <label class="btn sm">
                                        <input type="radio" name="" value="">
                                        روزانه
                                    </label>
                                    <label class="btn sm">
                                        <input type="radio" name="" value="">
                                        ماهانه
                                    </label>
                                    <label class="btn sm">
                                        <input type="radio" name="" value="">
                                        سالانه
                                    </label>
                                </div>
                                <div class="col-md-2 col-sm-4 col-6">
                                    <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                                </div>
                                <div class="col-md-2 col-sm-4 col-6">
                                    <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                                </div>
                                <div class="col-md-2 col-sm-4 me-auto">
                                    <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 pb-5">
                            <canvas id="myChart"></canvas>
                        </div>
                        <div class="col-12">
                            <canvas id="myChart2" style="height: 400px"></canvas>
                        </div>
                        <div class="col-12">
                            <canvas id="myChart3" style="height: 400px"></canvas>
                        </div>
                    </div>
                </div>
            </section>
        </section>
    </div>
</div>
<?php include_once '../../../layout/footer.php'; ?>
<?php include_once '../../../scripts/magic-suggest.php'; ?>
<?php include_once '../../../scripts/date-picker.php'; ?>
<?php include_once '../../../scripts/chartjs.php'; ?>
</body>
</html>
