@extends('app.default.layout.base')
@section('title', 'کارهای من')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row align-items-start">
                @include('app.default.components.general.search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2','input_class' => ''])
                <div class="col-2 d-flex d-xl-none">
                    <button class="btn-circle sm si-filter-2 filter-btn"></button>
                </div>
                <div class="col-xl-9 col-lg-8 col-sm-9 d-none d-xl-inline filter-content">
                    <div class="row align-items-center">
                        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4">
                            <a href="#" class="btn-success sm w-100">
                                <i class="si-plus-r icon"></i>
                                <span class="d-lg-none d-xl-inline-flex">تسک</span> جدید
                            </a>
                        </div>
                        <div class="col-xl-2 col-md-4 col-sm-4 col-6">
                            <a href="#" class="btn sm w-100">تسک‌های امروز</a>
                        </div>
                        <div class="col-xl-2 col-md-4 col-sm-4 col-6">
                            <a href="#" class="btn sm w-100">
                                <i class="si-link-2-r icon"></i>
                                لینک ساز
                            </a>
                        </div>
                        <div class="col-xl-3 col-md-4 col-12 me-auto ltr">
                            <a href="#" class="btn-circle sm si-chart-bar"></a>
                            <a href="#" class="btn-circle sm si-chart-line"></a>
                            <a href="#" class="btn-circle sm si-arrow-swap-r"></a>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="list-separator sm responsive">
                        <span><?= PERSIAN_NUMBER(rand(100, 10000)) . ' تسک' ?></span>
                        <span><?= PERSIAN_NUMBER(rand(100, 1000)) . ' تسک موفق' ?></span>
                        <span><?= PERSIAN_NUMBER(rand(1000, 10000)) . ' میلیون تومان مبلغ فروش' ?></span>
                        <span><?= PERSIAN_NUMBER(rand(10, 100)) . '٪' . ' نرخ تبدیل' ?></span>
                        <span><?= PERSIAN_NUMBER(rand(1000, 10000)) . ' میلیون تومان میانگین قیمت فروش' ?></span>
                    </div>
                </div>
            </div>
            <div class="content">
                <div class="list-row active">
                    <div class="content">
                        <div class="scrollable">
                            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                                 alt="{{ FAKER('full_name') }}">
                            <div class="list-col">
                                <span class="title text-primary"><?= FAKER('task_type') ?></span>
                                <small class="subtitle"><?= FAKER('course') ?></small>
                            </div>
                            <div class="separator"></div>
                            <div class="list-col">
                                <span class="title"><i
                                        class="si-check-circle text-primary"></i><?= FAKER('full_name') ?></span>
                                <small class="subtitle"><?= FAKER('email') ?></small>
                                <a href="tell:<?=FAKER('mobile') ?>" class="subtitle"><?= FAKER('mobile') ?></a>
                            </div>
                            <div class="list-col lg">
                                <span class="title">سبد رها شده <span class="badge-primary sm">الویت متوسط</span></span>
                                <small
                                    class="subtitle"><?= 'سبد خرید نقدی با مبلغ ' . FAKER('price') . ' تومان' ?></small>
                            </div>
                        </div>
                        <div class="list-col d-none d-lg-flex">
                            <small class="subtitle">پیگیری بعدی</small>
                            <span class="title text-danger">یک هفته عقب افتاده</span>
                        </div>
                        <span class="title d-none d-md-flex" title="آخرین پیگیری: ۳ هفته پیش">سرنخ</span>
                        <a href="" class="row-icon btn-circle sm si-user-arrow-right"></a>
                        <a href="" class="row-icon active btn-circle sm si-credit-card">
                            <span class="badge xs">۱۲</span>
                        </a>
                        <a href="" class="row-icon btn-circle sm si-edit-3"></a>
                        <a href="" class="row-icon btn-circle sm si-phone">
                            <span class="badge xs">۱۲</span>
                        </a>
                    </div>
                    <div class="footer active">
                        <div class="card-inline table-responsive">
                            <table class="text-center">
                                <caption>
                                    <div class="caption">
                                        لیست خرید های کاربر
                                        <span class="badge-success me-auto">
                                        <?= FAKER('price') ?>
                                        تومان
                                    </span>
                                        <span class="badge-primary">
                                        <?= rand(1, 4) ?>
                                        خرید
                                    </span>
                                    </div>
                                </caption>
                                <thead>
                                <tr>
                                    <th class="text-end">عنوان دوره</th>
                                    <th>پیشرفت</th>
                                    <th>نوع ثبت نام</th>
                                    <th>تاریخ ثبت نام</th>
                                    <th>تاریخ انقضا</th>
                                    <th>تعهد پرداخت</th>
                                    <th class="text-start">پرداختی</th>
                                </tr>
                                </thead>
                                <tbody class="border-0">
                                <?php $rand_number = rand(1, 4) ?>
                                <?php for ($i = 1;
                                           $i <= $rand_number;
                                           $i++): ?>
                                <tr>
                                    <td class="text-end"><?= FAKER('course') ?></td>
                                    <td><?= '%' . PERSIAN_NUMBER(rand(1, 100)) ?></td>
                                    <td>نقدی</td>
                                    <td><?= FAKER('date') ?></td>
                                    <td>-</td>
                                    <td class="fw-700"><?= FAKER('price') ?></td>
                                    <td class="text-start fw-700"><?= FAKER('price') ?></td>
                                </tr>
                                <?php endfor; ?>
                                <tr class="text-success">
                                    <td colspan="5" class="text-end fw-700"> مجموع برای <?= $rand_number ?> دوره</td>
                                    <td class="fw-700"><?= FAKER('price') ?></td>
                                    <td class="fw-700 text-start"><?= FAKER('price') ?></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="footer active">
                        <div class="card-inline">
                            <div class="row justify-content-around align-items-start">
                                <div class="col-xl-5 col-md-6">
                                    <div class="row">
                                        <div class="col-12">
                                            <span class="card-title">ویرایش تسک :</span>
                                        </div>
                                        <div class="col-sm-6 col-md-12">
                                            <div class="input-group">
                                                <label>مسئول:</label>
                                                <select name="owner">
                                                    <option value="101635">علی تحقیقی</option>
                                                    <option value="84018">سیدعلیرضا جعفری</option>
                                                    <option value="72793" selected="">امیر صالحی</option>
                                                    <option value="89844">آرش فروغی</option>
                                                    <option value="106634">فرزان</option>
                                                    <option value="76535">فائقه نامور</option>
                                                    <option value="84483">حدیث پناهی</option>
                                                    <option value="98914">حامد نعیمایی</option>
                                                    <option value="66212">حمیدرضا مالمیر</option>
                                                    <option value="87235">حسین رمضان پور</option>
                                                    <option value="2710">کیوان علی محمدی</option>
                                                    <option value="5510">لقمان آوند</option>
                                                    <option value="49225">مجید زادگی</option>
                                                    <option value="105756">ملیکه احقاقی</option>
                                                    <option value="106340">مسیح امید</option>
                                                    <option value="100427">مسعود آقایی</option>
                                                    <option value="58869">مسعود کاویانی</option>
                                                    <option value="6184">مهرداد دادخواه</option>
                                                    <option value="12988">مهرداد سامی</option>
                                                    <option value="103128">مهرسا شرع الاسلام</option>
                                                    <option value="105866">مهدی کریمی</option>
                                                    <option value="23500">میلاد بسحاق</option>
                                                    <option value="40674">میلاد میرزایی</option>
                                                    <option value="81863">محمد گازری</option>
                                                    <option value="99500">محمد هوشدار</option>
                                                    <option value="99492">محمد نوروزی</option>
                                                    <option value="71370">محسن موحد</option>
                                                    <option value="85994">Mohsen Zamani</option>
                                                    <option value="63902">مجتبی سوری</option>
                                                    <option value="100153">محمدرضا بحری</option>
                                                    <option value="76570">نازنین کریمی مقدم</option>
                                                    <option value="106955">محمدرضا نظیف</option>
                                                    <option value="99027">نیایش ملکی</option>
                                                    <option value="99644">پورشاد شاددل</option>
                                                    <option value="72475">پوریا محمدرضایی</option>
                                                    <option value="74120">ریحانه یزدانی</option>
                                                    <option value="94734">سیدمحمدجواد تقوی</option>
                                                    <option value="98911">سعید جنتی</option>
                                                    <option value="44716">سعید شاهینی</option>
                                                    <option value="107171">سینا تهرانی</option>
                                                    <option value="105754">سالار سیدی</option>
                                                    <option value="82452">سپهر نامدار</option>
                                                    <option value="98915">محمدرضا میرزایی</option>
                                                    <option value="85686">سیمین فیاض بخش</option>
                                                    <option value="105296">سروش کاویانی</option>
                                                    <option value="105894">طاده الکسانی</option>
                                                    <option value="6917">وحید صالحی</option>
                                                    <option value="21">زهرا قرائت</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-12">
                                            <div class="input-group">
                                                <label>پیگیری بعدی:</label>
                                                <input type="text" class="datepicker ltr" name="next_action_date"
                                                       value="2022-09-04 12:33:04">
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-12">
                                            <div class="input-group">
                                                <label>اولویت: </label>
                                                <select name="priority">
                                                    <option value="0">اورژانسی و فوری</option>
                                                    <option value="1">اولویت بالا</option>
                                                    <option value="2" selected="">اولویت متوسط</option>
                                                    <option value="3">اولویت پایین</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-12">
                                            <div class="input-group">
                                                <label>نام کاربر</label>
                                                <input type="text" name="fullname" value="امیر صالحی"
                                                       placeholder="نام کامل کاربر">
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-12">
                                            <div class="input-group">
                                                <label>شماره موبایل</label>
                                                <input type="text" class="ltr" name="mobile" value="09392126508"
                                                       placeholder="موبایل کاربر (ضروری)">
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-12">
                                            <div class="input-group">
                                                <label>ایمیل کاربر</label>
                                                <input type="text" class="ltr" name="email"
                                                       value="isamirsalehi@gmail.com" placeholder="ایمیل کاربر">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="input textarea">
                                                <textarea name="description" rows="2">سبد خرید نقدی با مبلغ ۳.۷ میلیون تومان </textarea>
                                                <label class="d-inline">توضیحات تماس و پیگیری کاربر را با دقت و کامل
                                                    بنویسید</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <button class="btn-primary w-100">ثبت</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-5 col-md-6 mt-3 mt-sm-5 mt-md-0">
                                    <div class="row">
                                        <div class="col-12">
                                            <span class="card-title">ساخت اکانت کاربری:</span>
                                        </div>
                                        <div class="col-sm-6 col-md-12">
                                            <div class="input-group">
                                                <label>نام کاربر</label>
                                                <input type="text" name="fullname" value="امیر صالحی"
                                                       placeholder="نام کامل کاربر">
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-12">
                                            <div class="input-group">
                                                <label>شماره موبایل</label>
                                                <input type="text" class="ltr" name="mobile" value="09392126508"
                                                       placeholder="موبایل کاربر (ضروری)">
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-12">
                                            <div class="input-group">
                                                <label>ایمیل کاربر</label>
                                                <input type="text" class="ltr" name="email"
                                                       value="isamirsalehi@gmail.com" placeholder="ایمیل کاربر">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label>
                                                <input type="checkbox" name="" value="">
                                                با ایشان برای ساخت اکانت کاربری هماهنگ کردم
                                            </label>
                                        </div>
                                        <div class="col-12">
                                            <label>
                                                <input type="checkbox" name="mobile-verified" value="1">
                                                شماره موبایل تایید شده هست
                                            </label>
                                        </div>
                                        <div class="col-12">
                                            <label>
                                                <input type="checkbox" name="send-infos" value="1">
                                                نام کاربری و رمز برایشان پیامک شود؟
                                            </label>
                                        </div>
                                        <div class="col-12">
                                            <button class="btn-primary w-100">ثبت</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="footer active">
                        <div class="card-inline">
                            <div class="row">
                                <div class="col-xl-8">
                                    <div class="row">
                                        <div class="col-12">
                                            <span class="card-text">هنوز مذاکره ای برای این تسک انجام نشده</span>
                                        </div>
                                        <div class="col-12 d-inline">
                                            <label class="ms-5">کانال پیگیری:</label>
                                            <label class="ms-3" style="color:#333333"><input type="radio"
                                                                                             name="actionType" value="1"
                                                                                             checked=""> تلفنی</label>
                                            <label class="ms-3" style="color:#08b147"><input type="radio"
                                                                                             name="actionType"
                                                                                             value="5"> واتساپ</label>
                                            <label class="ms-3" style="color:#555"><input type="radio" name="actionType"
                                                                                          value="8"> سایت</label>
                                            <label class="ms-3" style="color:#7e15cb"
                                                   title="جلسه حضوری یا آنلاین"><input type="radio" name="actionType"
                                                                                       value="3"> جلسه</label>
                                            <label class="ms-3" style="color:#e40c73"><input type="radio"
                                                                                             name="actionType"
                                                                                             value="4">
                                                اینستاگرام</label>
                                            <label style="color:#0ca2e4"><input type="radio" name="actionType"
                                                                                value="6"> تلگرام</label>
                                        </div>
                                        <div class="col-12">
                                            <textarea name="result" rows="2"
                                                      placeholder="توضیحات تماس و پیگیری کاربر را با دقت و کامل بنویسید"></textarea>
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group">
                                                <label>فعال سازی پلن خصوصی <span class="d-none d-sm-inline">متخصص طراحی وب</span></label>
                                                <select name="private_plan">
                                                    <option value="0">خیر</option>
                                                    <option value="55">اقساطی (۷ قسط): ۳.۷ میلیون تومان</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="input-group">
                                                <label>تبدیل به </label>
                                                <select name="workflow">
                                                    <option value="1">نوع تسک</option>
                                                    <option value="1">تسک فروش</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="input-group">
                                                <label>تغیر دوره </label>
                                                <select name="product_id">
                                                    <option value="1">متخصص فلاتر</option>
                                                    <option value="2">الگوهای طراحی حرفه ای</option>
                                                    <option value="3">متخصص PHP</option>
                                                    <option value="4">متخصص وردپرس</option>
                                                    <option value="5">جاوا اسکریپت خالص</option>
                                                    <option value="6">متخصص NodeJS</option>
                                                    <option value="7">متخصص React</option>
                                                    <option value="8">آموزش React Native</option>
                                                    <option value="9">آموزش الکترون جی اس مقدماتی</option>
                                                    <option value="10">پروژه پیام رسان</option>
                                                    <option value="11">پروژه فروشگاه اینترنتی</option>
                                                    <option value="12">متخصص اندروید</option>
                                                    <option value="13" selected="">متخصص طراحی وب</option>
                                                    <option value="14">متخصص UI</option>
                                                    <option value="15">متخصص پایتون توسعه وب</option>
                                                    <option value="16">متخصص علم داده</option>
                                                    <option value="17">متخصص لاراول</option>
                                                    <option value="18">لاراول کاربردی</option>
                                                    <option value="19">متخصص طراحی محصول</option>
                                                    <option value="20">متخصص توسعه بازی</option>
                                                    <option value="21">الفبای برنامه نویسی</option>
                                                    <option value="22">کانال VIP متخصصین سون لرن</option>
                                                    <option value="23">متخصص انگیولار</option>
                                                    <option value="24">متخصص جاوا</option>
                                                    <option value="25">الگوهای طراحی حرفه ای</option>
                                                    <option value="26">متخصص ASP.NET</option>
                                                    <option value="27">آموزش فرایندهای دورن سازمانی</option>
                                                    <option value="28">متخصص VueJS</option>
                                                    <option value="29">متخصص مهندسی داده و بیگ دیتا</option>
                                                    <option value="30">فیلترنویسی، سیگنال یابی و معاملات الگوریتمی در
                                                        بورس
                                                    </option>
                                                    <option value="31">آموزش GraphQL</option>
                                                    <option value="32">متخصص تست نویسی با طعم معماری نرم افزار</option>
                                                    <option value="33">آمار کاربردی</option>
                                                    <option value="34">آموزش PWA</option>
                                                    <option value="35">دوره آبجکت های زیبا</option>
                                                    <option value="36">دوره Refactoring</option>
                                                    <option value="37">متخصص لینوکس</option>
                                                    <option value="38">ماشین لرنینگ</option>
                                                    <option value="39">دوره متخصص TypeScript</option>
                                                    <option value="41">وبینار مسیر یادگیری جاوا</option>
                                                    <option value="42">آشنایی با بازاریابی محتوا</option>
                                                    <option value="43">برنامه نویسی کودک و نوجوان</option>
                                                    <option value="44">متخصص اسکرام</option>
                                                    <option value="45">آموزش برنامه نویسی کودکان</option>
                                                    <option value="46">متخصص وردپرس 1401</option>
                                                    <option value="47">متخصص Golang</option>
                                                    <option value="48">متخصص DEVOPS</option>
                                                    <option value="49">مالیات برای کسب و کارهای آنلاین</option>
                                                    <option value="50">مهارت های یادگیری هوشمندانه</option>
                                                    <option value="51"> رزومه نویسی حرفه ای</option>
                                                    <option value="52">وبینار آموزش داکر برای استفاده در محیط توسعه
                                                        لوکال
                                                    </option>
                                                    <option value="53">وبینار آشنايى با تحقيقات بازار و اهميت آن
                                                    </option>
                                                    <option value="54">وبینار تفسیرپذیری مدل های ماشین لرنینگ</option>
                                                    <option value="55">متخصص بک اند جاوااسکریپت</option>
                                                    <option value="56">وبینار ارتباط بین DevOps و Agile</option>
                                                    <option value="57">وبینار آشنایی با مسیر یادگیری ماشین لرنینگ
                                                    </option>
                                                    <option value="58">پایتون مقدماتی</option>
                                                    <option value="59">وبینار آشنایی با رهبری تکنولوژی</option>
                                                    <option value="60">وبینار آشنایی با مسیر یادگیری ASP.NET</option>
                                                    <option value="61">وبینار آشنایی با مسیر شغلی مدیریت محصول</option>
                                                    <option value="62">airflow introductory</option>
                                                    <option value="63">مهارت‌های نرم</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="input-group">
                                                <label>ارجاع به </label>
                                                <select name="refer_to">
                                                    <option value="101635">علی تحقیقی</option>
                                                    <option value="84018">سیدعلیرضا جعفری</option>
                                                    <option value="72793" selected="">امیر صالحی</option>
                                                    <option value="89844">آرش فروغی</option>
                                                    <option value="106634">فرزان</option>
                                                    <option value="76535">فائقه نامور</option>
                                                    <option value="84483">حدیث پناهی</option>
                                                    <option value="98914">حامد نعیمایی</option>
                                                    <option value="66212">حمیدرضا مالمیر</option>
                                                    <option value="87235">حسین رمضان پور</option>
                                                    <option value="2710">کیوان علی محمدی</option>
                                                    <option value="5510">لقمان آوند</option>
                                                    <option value="49225">مجید زادگی</option>
                                                    <option value="105756">ملیکه احقاقی</option>
                                                    <option value="106340">مسیح امید</option>
                                                    <option value="100427">مسعود آقایی</option>
                                                    <option value="58869">مسعود کاویانی</option>
                                                    <option value="6184">مهرداد دادخواه</option>
                                                    <option value="12988">مهرداد سامی</option>
                                                    <option value="103128">مهرسا شرع الاسلام</option>
                                                    <option value="105866">مهدی کریمی</option>
                                                    <option value="23500">میلاد بسحاق</option>
                                                    <option value="40674">میلاد میرزایی</option>
                                                    <option value="81863">محمد گازری</option>
                                                    <option value="99500">محمد هوشدار</option>
                                                    <option value="99492">محمد نوروزی</option>
                                                    <option value="71370">محسن موحد</option>
                                                    <option value="85994">Mohsen Zamani</option>
                                                    <option value="63902">مجتبی سوری</option>
                                                    <option value="100153">محمدرضا بحری</option>
                                                    <option value="76570">نازنین کریمی مقدم</option>
                                                    <option value="106955">محمدرضا نظیف</option>
                                                    <option value="99027">نیایش ملکی</option>
                                                    <option value="99644">پورشاد شاددل</option>
                                                    <option value="72475">پوریا محمدرضایی</option>
                                                    <option value="74120">ریحانه یزدانی</option>
                                                    <option value="94734">سیدمحمدجواد تقوی</option>
                                                    <option value="98911">سعید جنتی</option>
                                                    <option value="44716">سعید شاهینی</option>
                                                    <option value="107171">سینا تهرانی</option>
                                                    <option value="105754">سالار سیدی</option>
                                                    <option value="82452">سپهر نامدار</option>
                                                    <option value="98915">محمدرضا میرزایی</option>
                                                    <option value="85686">سیمین فیاض بخش</option>
                                                    <option value="105296">سروش کاویانی</option>
                                                    <option value="105894">طاده الکسانی</option>
                                                    <option value="6917">وحید صالحی</option>
                                                    <option value="21">زهرا قرائت</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="input-group">
                                                <label>اولویت: </label>
                                                <select name="priority">
                                                    <option value="0">اورژانسی و فوری</option>
                                                    <option value="1">اولویت بالا</option>
                                                    <option value="2" selected="">اولویت متوسط</option>
                                                    <option value="3">اولویت پایین</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-9 d-flex">
                                            <label class="ms-5">نیاز به پیگیری مجدد دارد؟</label>
                                            <label class="ms-3"><input type="radio" name="need_tracking" value="1"> بله</label>
                                            <label><input type="radio" name="need_tracking" value="0"> خیر</label>
                                        </div>
                                        <div class="col-sm-3">
                                            <button type="submit" class="btn-primary w-100">ثبت</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-inline flex-row-reverse align-items-center">
                            <button class="btn-secondary" type="submit">حذف تسک</button>
                            <label>
                                <input type="checkbox" name="check">
                                تایید حذف تسک
                            </label>
                        </div>
                    </div>
                </div>
                @for($i=1;$i<=4;$i++)
                    @include('app.default.module.bpm.tasks.partials._task-item')
                @endfor
            </div>
        </section>
    </div>
@endsection
@section('modal')
    @include('app.default.module.bpm.tasks.partials._modal-add-task')
@endsection
@section('footer')
    @include('app.default.scripts.date-picker')
    @include('app.default.scripts.magic-suggest')
    <script>
        $('.select-js-new-task-modal-course').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
