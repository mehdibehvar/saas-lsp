@extends('layouts.base')
@section('title', 'JS Kit')
@section('header')
@endsection
@section('content')
    <div class="dash-content p-stable">
        <div class="container">
            <section class="parent">

                <!-- Filter Box -->
                <section class="no-header">
                    <div class="content padding-x">
                        <p class="mb-3"><span class="fw-600">استاندارد بخش فیلتر ها (رسپانسیو بررسی شود)</span></p>
                        <div class="row row-fix-m pb-2 pb-sm-4">
                            <div class="col-12 d-flex d-md-none me-auto ltr">
                                <button class="btn-circle sm si-filter-2 filter-btn"
                                        onclick="toggleClass(this, '.filter-content', 'd-none')"></button>
                            </div>
                            <div class="col-xxl-2 col-lg-3 col-md-3 col-sm-3 col-6 d-md-flex filter-content d-none">
                                <select class="sm">
                                    <option value="all">همهٔ موارد رسانه‌ای</option>
                                    <option value="image">تصویرها</option>
                                    <option value="audio">صوت</option>
                                    <option value="video">ویدئو</option>
                                    <option value="">مستندات</option>
                                    <option value="">صفحه‌های گسترده</option>
                                    <option value="">بایگانی‌ها</option>
                                    <option value="unattached">پیوست‌نشده</option>
                                    <option value="mine">رسانه‌های من</option>
                                </select>
                            </div>
                            <div class="col-xxl-2 col-lg-2 col-md-2 col-sm-3 col-6 d-md-flex filter-content d-none">
                                <select class="sm">
                                    <option value="all">همهٔ تاریخ‌ها</option>
                                    <option value="0">ژوئن 2022</option>
                                    <option value="1">می 2022</option>
                                </select>
                            </div>
                            <div class="col-xxl-2 col-lg-3 col-md-3 col-sm-3 col-6 d-md-flex filter-content d-none">
                                <select class="sm" name="action">
                                    <option value="-1">کارهای دسته‌جمعی</option>
                                    <option value="delete">حذف برای همیشه</option>
                                </select>
                            </div>
                            <div class="col-xxl-1 col-lg-2 col-md-2 col-sm-3 col-6 d-md-flex filter-content d-none">
                                <button class="w-100 sm btn-outline-danger">صافی</button>
                            </div>
                            <div class="col-lg-4 me-auto d-none d-xxl-flex">
                                <div class="pagination">
                                    <span>۱۵۶ مورد</span>
                                    <a href="#" class="si-chevrons-right-r"></a>
                                    <a href="#" class="si-chevron-right-r"></a>
                                    <input type="text" value="۵">
                                    <span>از ۸</span>
                                    <a href="#" class="si-chevron-left-r"></a>
                                    <a href="#" class="si-chevrons-left-r"></a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <p class="d-flex align-items-center">
                                <span class="fw-600">استاندارد انتخاب همه checkbox ها</span>
                                <label class="btn btn-outline-secondary sm me-auto">
                                    <input type="checkbox" data-jsc="checked-all">
                                    <span class="fs-14">انتخاب همه</span>
                                </label>
                            </p>
                            <div class="col-6 col-lg-3 col-sm-4">
                                <div class="card-checked">
                                    <p class="text">دانشجویان</p>
                                    <input class="hide" type="checkbox" name="transfer_conditions[roles][]"
                                           value="user">
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 col-sm-4">
                                <div class="card-checked">
                                    <p class="text">مدرسین</p>
                                    <input class="hide" type="checkbox" name="transfer_conditions[roles][]"
                                           value="teacher">
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 col-sm-4">
                                <div class="card-checked">
                                    <p class="text">مشاورین</p>
                                    <input class="hide" type="checkbox" name="transfer_conditions[roles][]"
                                           value="mentor">
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- video overlay -->
                <section>
                    <div class="header position-relative">
                        <span class="title">Video Overlay</span>
                    </div>
                    <div class="content padding-x">
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="video-rating show">
                                    <video class="video-js" controls preload="auto">
                                        <source
                                            src="https://up.7learn.com/expertvid/php-intro.mp4"
                                            type="video/mp4"/>
                                        <p class="vjs-no-js">
                                            جاوا‌اسکریپت غیرفعال می‌باشد
                                        </p>
                                    </video>
                                    <form class="overlay">
                                        <span class="title">نظرت در مورد این جلسه چی بود؟</span>
                                        <div class="rates">
                                            <input type="radio" name="rate" value="5" data-tooltip="عالی بود" data-placeholder="چه نکته ای یادگرفتی که می تونی با بقیه به اشتراک بذاری؟">
                                            <input type="radio" name="rate" value="4" data-tooltip="خوب بود" data-placeholder="یه نکته کوچیک که از این جلسه یاد گرفتی به اشتراک بذار">
                                            <input type="radio" name="rate" value="3" data-tooltip="نسبتا خوب بود" data-placeholder="نظرت رو در مورد این جلسه برامون بنویس ...">
                                            <input type="radio" name="rate" value="2" data-tooltip="بد بود" data-placeholder="چه مواردی در این جلسه خوب نبود که باعث شد خیلی نظرت رو جلب نکنه؟">
                                            <input type="radio" name="rate" value="1" data-tooltip="خیلی بد بود" data-placeholder="دقیقا چه چیزی در این جلسه بد بود؟ به ما بگو که برای رفعش اقدام کنیم">
                                        </div>
                                        <textarea class="d-none sm" name="comment_content"></textarea>
                                        <button class="btn-outline-white sm btn-submit d-none">
                                            ارسال و رفتن به جلسه بعد
                                            <i class="si-arrow-left-r"></i>
                                        </button>
                                    </form>
                                    <i class="close si-cross-r" data-tooltip="بستن"></i>
                                </div>
                            </div>
                        </div>

                        @push('scripts')
                            @include('Script::video-js')
                        @endpush
                    </div>
                </section>

                <!-- Toast -->
                <section>
                    <div class="header position-relative">
                        <span class="title">Toast</span>
                    </div>
                    <div class="content padding-x">
                        <div class="row mb-3">
                            <div class="col-lg-2">
                                <button class="btn-success w-100 ltr"
                                        onclick="$('.toast-success').toggleClass('active')">toast success (click)
                                </button>
                                <span class="toast-top success toast-success">
                                    <i class="si-check-r"></i>
                                    با موفقیت ذخیره شد
                                </span>
                            </div>
                            <div class="col-lg-2">
                                <button class="btn-danger w-100 ltr" onclick="$('.toast-danger').toggleClass('active')">
                                    toast danger (click)
                                </button>
                                <span class="toast-top danger toast-danger">
                                    <i class="si-alert-circle-r"></i>
                                    خطا در پردازش
                                </span>
                            </div>
                            <div class="col-lg-2">
                                <button class="btn-success w-100 ltr"
                                        onclick="$('.toast-top.lg').toggleClass('active')">toast lg (click)
                                </button>
                                <span class="toast-top success lg">
                                    <i class="si-alert-circle-r"></i>
                                    خطا در پردازش
                                </span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-lg-2">
                                <button class="btn-primary w-100 ltr" onclick="$('#toast-top').toggleClass('active')">
                                    .toast-top
                                </button>
                                <span class="toast-top danger" id="toast-top">
                                    <i class="si-alert-circle-r"></i>
                                    خطا در پردازش
                                </span>
                            </div>
                            <div class="col-lg-2">
                                <button class="btn-primary w-100 ltr"
                                        onclick="$('.toast-top-right').toggleClass('active')">.toast-top-right
                                </button>
                                <span class="toast-top-right danger">
                                    <i class="si-alert-circle-r"></i>
                                    خطا در پردازش
                                </span>
                            </div>
                            <div class="col-lg-2">
                                <button class="btn-primary w-100 ltr"
                                        onclick="$('.toast-top-left').toggleClass('active')">.toast-top-left
                                </button>
                                <span class="toast-top-left danger">
                                    <i class="si-alert-circle-r"></i>
                                    خطا در پردازش
                                </span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-lg-2">
                                <button class="btn-primary w-100 ltr"
                                        onclick="$('.toast-bottom').toggleClass('active')">.toast-bottom
                                </button>
                                <span class="toast-bottom danger">
                                    <i class="si-alert-circle-r"></i>
                                    خطا در پردازش
                                </span>
                            </div>
                            <div class="col-lg-2">
                                <button class="btn-primary w-100 ltr"
                                        onclick="$('.toast-bottom-right').toggleClass('active')">.toast-bottom-right
                                </button>
                                <span class="toast-bottom-right danger">
                                    <i class="si-alert-circle-r"></i>
                                    خطا در پردازش
                                </span>
                            </div>
                            <div class="col-lg-2">
                                <button class="btn-primary w-100 ltr"
                                        onclick="$('.toast-bottom-left').toggleClass('active')">.toast-bottom-left
                                </button>
                                <span class="toast-bottom-left danger">
                                    <i class="si-alert-circle-r"></i>
                                    خطا در پردازش
                                </span>
                            </div>
                        </div>
                        <div class="row">
                            <label class="fw-600 mt-4">برای نمایش toast باید کلاس <span
                                    class="text-primary">active</span> را پاس دهید</label>
                            <label class="fw-600">با استفاده از کلاس <span class="text-primary">lg</span> می‌توانید سایز
                                toast را بزرگتر کنید</label>
                            <label class="fw-600">برای تولید toast با زمینه دلخواه، کافیست از کلاس‌های سری <span
                                    class="text-primary">bg</span> استفاده کنید یا رنگ background را بصورت <span
                                    class="text-primary">inline</span> وارد کنید</label>
                            <label class="fw-600">دقت داشته باشید برای افزودن toast به درخواست های ajax نیازی به اضافه کردن تگی به فرم ندارید.</label>
                        </div>
                    </div>
                </section>

                <!-- Inline edit -->
                <section>
                    <div class="header p-0 card-info sticky-header">
                        <div class="item">
                            <div class="text">
                                <span class="title">Inline Edit</span>
                            </div>
                        </div>
                    </div>
                    <div class="content-box replay">
                        <div class="header">
                            <span class="title t-title md">آنان که خاک را به نظر کیمیا کنند، آیا شود که گوشه چشمی به ما کنند؟</span>
                            <div class="actions">
                                <a href="#" data-jsc="edit" class="btn-circle sm si-edit-3-r"></a>
                            </div>
                        </div>
                        <div class="content">
                            آنان که خاک را به نظر کیمیا کنند، آیا شود که گوشه چشمی به ما کنند؟ آنان که خاک را به نظر
                            کیمیا کنند، آیا شود که گوشه چشمی به ما کنند؟ آنان که خاک را به نظر کیمیا کنند، آیا شود که
                            گوشه چشمی به ما کنند؟ آنان که خاک را به نظر کیمیا کنند، آیا شود که گوشه چشمی به ما کنند؟
                            آنان که خاک را به نظر کیمیا کنند، آیا شود که گوشه چشمی به ما کنند؟
                        </div>
                    </div>
                    <div class="edit-box px-4 pt-2 pb-4 d-none">
                        <div class="d-flex mb-3">
                            <div class="me-auto">
                                <a href="#" data-jsc="close-edit" class="btn-circle sm si-cross-r"></a>
                            </div>
                        </div>
                        <form method="post" class="w-100">
                            <div class="row">
                                <div class="col-12">
                                    <div class="input not_empty">
                                        <input type="text" name="title"
                                               value="آنان که خاک را به نظر کیمیا کنند، آیا شود که گوشه چشمی به ما کنند؟">
                                        <label>عنوان</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <textarea name="content" id="content" rows="4">آنان که خاک را به نظر کیمیا کنند، آیا شود که گوشه چشمی به ما کنند؟ آنان که خاک را به نظر کیمیا کنند، آیا شود که گوشه چشمی به ما کنند؟ آنان که خاک را به نظر کیمیا کنند، آیا شود که گوشه چشمی به ما کنند؟ آنان که خاک را به نظر کیمیا کنند، آیا شود که گوشه چشمی به ما کنند؟ آنان که خاک را به نظر کیمیا کنند، آیا شود که گوشه چشمی به ما کنند؟</textarea>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-sm btn-primary">ذخیره</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </section>

                <!-- Ajax Request -->
                <section class="no-header">
                    <div class="content padding-x">
                        <div class="ltr d-flex align-items-center">
                            <span class="d-inline-block">Ajax request</span>
                            <!-- action: [replace, refresh]-->
                            <a href="#" class="btn btn-primary sm ms-auto" data-jsc="ajax-request"
                               data-after-success="replace" data-target="#request-content"
                               data-ajax='{"route": "{{ route('uikit.response') }}"}'>Run</a>
                        </div>
                        <div id="request-content">
                            <div class="screen-alert">
                                <i class="si-plug-slash-r icon"></i>
                                <h1 class="title">۴۰۴</h1>
                                <p class="text">صفحه مورد نظر یافت نشد</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Collapse Box -->
                <section class="collapse collapsed">
                    <div class="header pt-2">
                        <span class="title">باز شود دیده شود!!!</span>
                        <button class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                                onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></button>
                    </div>
                    <div class="content collapse-content">
                        <form class="content ajax-form" enctype="multipart/form-data" method="post"
                              data-after-success="refresh"
                              action="http://7learn.localhost/app/core/persona/9/edit"
                              novalidate="novalidate">
                            <input type="hidden" name="_token" value="MTLIdUNHks2rajOq7lOdfodJC4OIM9gibIoJV0lN">
                            <input type="hidden" name="backurl" value="http://7learn.localhost/app/core/persona/list">

                            <div class="row padding-x pt-lg-5 justify-content-center">
                                <div class="col-xl-7 col-lg-9">
                                    <div class="row mt-2 mb-3 align-items-center">
                                        <div class="col-12">
                                            <div class="input not_empty focus">
                                                <input type="text" name="name" value="Ali">
                                                <label>عنوان پرسونا</label>
                                            </div>
                                        </div>
                                        <input type="hidden" name="api_key"
                                               value="eyJ0eXBlIjoiSldUIiwiYWxnIjoiU0hBMjU2In0.eyJpZCI6bnVsbCwiZXhwIjoxNjcyMDAwMzY0fQ.HoXAARZusFhnqQ-5L7oPHXdK57zJ90fKGb3LXmq7jd4">
                                        <input type="hidden" name="entity_type" value="core_personas">
                                        <input type="hidden" name="entity_id" value="9">
                                        <div class="col-12">
                                            <div class="input-group">
                                                <label><img style="height:60%"
                                                            src="http://uploader.localhost/s/2022/12/persona9/photo-2018-12-25-02-38-44-4qs7.jpg"
                                                            alt="Ali"></label>
                                                <label class="btn primary full position-relative"
                                                       for="file-image">
                                                    <i class="si-user-circle"></i>انتخاب تصویر پروفایل <span
                                                        class="d-none d-sm-inline-flex"> پرسونا</span>
                                                    <input type="file" name="image" id="file-image"
                                                           class="d-none">
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-12 mt-xxl-4">
                                            <textarea name="description"
                                                      placeholder=" در حداکثر صد کلمه شخصیت این پرسونا را تعریف کنید">test</textarea>
                                        </div>
                                        <div class="col-sm-8">
                                            <label>
                                                <input class="switch" type="checkbox" name="is_active">
                                                وضعیت فعال
                                            </label>
                                        </div>
                                        <div class="col-sm-4">
                                            <button type="submit" class="btn-primary w-100">ایجاد پرسونا
                                                <i class="si-arrow-left-r"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </section>

                <!-- Upload & Progress -->
                <section class="">
                    <div class="header p-0 card-info sticky-header">
                        <div class="item">
                            <div class="text">
                                <span class="title">مگو و مشنو</span>
                            </div>
                        </div>
                        <div class="item py-0 me-auto search-box-parent sm">
                            @include('Component::search-box', ['parent_class' => '','input_class' => 'start'])
                        </div>
                    </div>

                    <div class="content">
                        <form method="post" action="response.php" data-jsc="ajax-form"
                              class="list-row-simple collapse collapsed pb-3"
                              data-after-success="refresh" enctype="multipart/form-data"
                              novalidate="novalidate">
                            <input type="hidden" name="api_key" value="<?= generateStorageJWTToken(1) ?>">
                            <div class="row align-items-center">
                                <div class="col-lg-5 col-md-5 col-6">
                                    <div class="input">
                                        <input type="text" name="title" value="">
                                        <label>عنوان</label>
                                    </div>
                                </div>
                                <div class="col-lg-5 col-md-5 col-6">
                                    <label class="btn w-100 position-relative">
                                        <i class="si-paperclip-r"></i> پیوست
                                        <input type="file" name="file" class="d-none">
                                    </label>
                                </div>
                                <div class="col-lg-2 col-md-2 col-6">
                                    <button class="w-100 btn-success" type="submit">شروع آپلود</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </section>

                <!-- Tabs: OK > just add data-jsc=tabs to parent -->
                <section data-jsc="tabs">
                    <div class="header card-info p-0 top-0">
                        <a class="item active">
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
                    </div>
                    <div class="tab-content active padding-x">
                        <div class="list lg inline border-0">
                            <a href="#">
                                <i class="icon si-play-circle-r"></i>
                                <span>آشنایی با اصول و مبانی طراحی</span>
                                <span class="info">
                                    <span>
                                        <i class="icon si-github" style="color:#eee742"></i>
                                    </span>
                                    <span>۴۶۳ جلسه</span>
                                </span>
                            </a>
                        </div>
                    </div>
                    <div class="tab-content padding-x">
                        <div class="list lg inline border-0">
                            <a href="#">
                                <i class="icon si-play-circle-r"></i>
                                <span>انواع رنگ ها ، پالت رنگی و تضاد رنگ هاانواع رنگ ها ، پالت رنگی و تضاد رنگ ها</span>
                                <span class="info">
                                    <span>
                                        <i class="icon si-spotify" style="color:#9926eb"></i>
                                    </span>
                                    <span>۴۶۳ جلسه</span>
                                </span>
                            </a>
                            <a href="#">
                                <i class="icon si-play-circle-r"></i>
                                <span>تایپوگرافی</span>
                                <span class="info">
                                    <span>
                                        <i class="icon si-behance" style="color:#44a657"></i>
                                    </span>
                                    <span>۴۶۳ جلسه</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </section>

                <!-- ListRowFooter: OK > just add data-jsc=footer#targetSelector -->
                <section class="no-header">
                    <div class="content padding-x">
                        <div class="list-row ">
                            <div class="content">
                                <div class="scrollable">
                                    <img class="avatar lg" src="{{ asset('app/default/img/demo/avatar/4.png') }}"
                                         alt="محسن موحد">
                                    <div class="list-col">
                                        <span class="title">حدیث پناهی</span>
                                        <small class="subtitle">k1alimohamadi@gmail.com</small>
                                    </div>
                                </div>
                                <span class="title text-success d-none d-md-flex">فعال</span>
                                <span class="row-icon btn-circle sm si-info"
                                      data-jsc="footer.footinfo"></span>
                                <span href="" class="row-icon btn-circle sm si-edit-3"
                                      data-jsc="footer.footedit"></span>
                            </div>
                            <div class="footer footinfo ">
                                <div class="card-inline">
                                    <table class="text-center">
                                        <thead>
                                        <tr>
                                            <th class="text-end">قیمت دوره</th>
                                            <th>تعهد پرداخت</th>
                                        </tr>
                                        </thead>
                                        <tbody class="border-0">
                                        <tr>
                                            <td class="text-end">۱۲۰۰,۰۰۰</td>
                                            <td>۲,۳۴۵,۰۰۰</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="footer footedit">
                                <div class="card-inline row justify-content-between align-items-start">
                                    <div class="col-xl-5 col-lg-4">
                                        <span class="card-title">نکات غیرفعالسازی اشتراک :</span>
                                        <p class="card-text"> درشرایطی که از کاربر تخلفی دیده شود و یا در
                                            پرداخت تعهداد خود کوتاهی نماید، میتوانید اشتراک ایشان
                                            رو
                                            غیرفعال نمایید. دقت کنید که در صورت غیرفعالسازی حتما توضیحات و
                                            دلیل غیرفعالسازی را ثبت نمایید.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="list-row ">
                            <div class="content">
                                <div class="scrollable">
                                    <img class="avatar lg" src="{{ asset('app/default/img/demo/avatar/8.png') }}"
                                         alt="محسن موحد">
                                    <div class="list-col">
                                        <span class="title">حدیث پناهی</span>
                                        <small class="subtitle">k1alimohamadi@gmail.com</small>
                                    </div>
                                </div>
                                <span class="title text-success d-none d-md-flex">فعال</span>
                                <span class="row-icon btn-circle sm si-info"
                                      data-jsc="footer.footinfo"></span>
                                <span href="" class="row-icon btn-circle sm si-edit-3"
                                      data-jsc="footer.footedit"></span>
                            </div>
                            <div class="footer footinfo ">
                                <div class="card-inline">
                                    <table class="text-center">
                                        <thead>
                                        <tr>
                                            <th class="text-end">قیمت دوره</th>
                                            <th>تعهد پرداخت</th>
                                        </tr>
                                        </thead>
                                        <tbody class="border-0">
                                        <tr>
                                            <td class="text-end">۱۲۰۰,۰۰۰</td>
                                            <td>۲,۳۴۵,۰۰۰</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="footer footedit">
                                <div class="card-inline row justify-content-between align-items-start">
                                    <div class="col-xl-5 col-lg-4">
                                        <span class="card-title">نکات غیرفعالسازی اشتراک :</span>
                                        <p class="card-text"> درشرایطی که از کاربر تخلفی دیده شود و یا در
                                            پرداخت تعهداد خود کوتاهی نماید، میتوانید اشتراک ایشان
                                            رو
                                            غیرفعال نمایید. دقت کنید که در صورت غیرفعالسازی حتما توضیحات و
                                            دلیل غیرفعالسازی را ثبت نمایید.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Gallery && Modals -->
                <div class="row">
                    <div class="col-lg-8 col-12">
                        <section class="no-header mb-5" data-jsc="gallery">
                            <div class="content padding-x">
                                <div class="media-gallery">
                                    <div class="screen spinner-center">
                                        <div class="control">
                                            <i class="si-arrow-right-r next"></i>
                                            <i class="si-arrow-left-r prev"></i>
                                        </div>
                                        <img src="https://s.7learn.com/uploads/2022/10/iran-income01.jpg" class=""
                                             onload="GalleryUtils.changedGalleryScreen(this)" alt="">
                                    </div>
                                    <div class="thumbnails row" style="max-height: 100px;">
                                        <div class="item active col">
                                            <img src="{{ asset('app/default/img/demo/article/1.png') }}"
                                                 data-img="https://s.7learn.com/uploads/2022/10/iran-income01.jpg"
                                                 alt="Image 1">
                                        </div>
                                        <div class="item col">
                                            <img src="{{ asset('app/default/img/demo/article/2.png') }}"
                                                 data-img="https://s.7learn.com/uploads/2022/10/iran-income02.jpg"
                                                 alt="Image 2">
                                        </div>
                                        <div class="item col">
                                            <img src="{{ asset('app/default/img/demo/article/3.png') }}"
                                                 data-img="https://s.7learn.com/uploads/2022/10/iran-income03.jpg"
                                                 alt="Image 3">
                                        </div>
                                        <div class="item col">
                                            <img src="{{ asset('app/default/img/demo/article/4.png') }}"
                                                 data-img="https://s.7learn.com/uploads/2022/10/iran-income05.jpg"
                                                 alt="Image 4">
                                        </div>
                                        <div class="item col">
                                            <img src="{{ asset('app/default/img/demo/article/5.png') }}"
                                                 data-img="https://s.7learn.com/uploads/2022/09/is-edu-necessary01.jpg"
                                                 alt="Image 5">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <div class="col-lg-4 col-12">
                        <section class="no-header">
                            <div class="content padding-x flex-row">
                                <button class="btn-outline-primary w-100 ms-2" data-jsc="modal#modal2">یه مدال خوشگلو
                                    باز
                                    کن
                                </button>
                                <form method="POST" action="/" class="modal stable md" id="modal2">
                                    <input type="hidden" name="_token"
                                           value="VCaDAa5DzDsECmTjTBP1hLGuwPdX7BY5Szg1sUMP">
                                    <div class="card">
                                        <div class="header">
                                            <i class="icon si-plus-square"></i>
                                            افزودن کاربر جدید
                                            <i class="close si-cross-r"></i>
                                        </div>
                                        <div>
                                            <div class="input">
                                                <input type="text" name="real_name">
                                                <label>نام کاربر</label>
                                            </div>
                                            <div class="input">
                                                <input type="text" name="mobile" class="ltr">
                                                <label>شماره موبایل</label>
                                            </div>
                                            <div class="input">
                                                <input type="text" name="email" class="ltr">
                                                <label>ایمیل کاربر</label>
                                            </div>
                                            <label class="mt-3">
                                                <input type="checkbox" name="got_acceptance_to_create_user's_account"
                                                       value="">
                                                با ایشان برای ساخت اکانت کاربری هماهنگ کردم
                                            </label>
                                            <label>
                                                <input type="checkbox" name="mobile_verified" value="">
                                                شماره موبایل تایید شده هست
                                            </label>
                                            <label class="mb-2">
                                                <input type="checkbox" name="send_login_info" value="">
                                                نام کاربری و رمز برایشان پیامک شود؟
                                            </label>
                                        </div>
                                        <div class="footer">
                                            <button class="btn-primary w-100 spinner-left">ایجاد کاربر جدید</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </section>
                    </div>
                </div>

                {{--Select2--}}
                <section>
                    <div class="header p-0 card-info sticky-header">
                        <div class="item w-100">
                            <div class="text">
                                <span class="title justify-content-end">Select2</span>
                            </div>
                        </div>
                    </div>
                    <div class="content">
                        <div class="row padding">
                            <div class="col-lg-9">
                                <label class="fw-600">استفاده از <span class="text-primary">select2</span></label>
                            </div>
                            <div class="col-lg-3">
                                <select name="" class="select2">
                                    @for($i=0;$i<=10;$i++)
                                        <option value="{{ $i }}">{{ FAKER('full_name') }}</option>
                                    @endfor
                                </select>
                            </div>
                            <span class="col-12">
                                <!-- HTML generated using hilite.me --><div style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span style="color: #0000CC">name=</span><span style="background-color: #fff0f0">&quot;&quot;</span> <span style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2&quot;</span><span style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span style="background-color: #fff0f0">&quot;1&quot;</span><span style="color: #007700">&gt;&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre></div>

                            </span>
                        </div>
                        <div class="row padding">
                            <div class="col-lg-9">
                                <label class="fw-600">استفاده از <span class="text-primary">select2</span> سایز <span class="text-primary">sm</span></label>
                            </div>
                            <div class="col-lg-3">
                                <select name="" class="select2-sm">
                                    @for($i=0;$i<=10;$i++)
                                        <option value="{{ $i }}">{{ FAKER('full_name') }}</option>
                                    @endfor
                                </select>
                            </div>
                            <span class="col-12">
                                <!-- HTML generated using hilite.me --><div style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span style="color: #0000CC">name=</span><span style="background-color: #fff0f0">&quot;&quot;</span> <span style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2-sm&quot;</span><span style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span style="background-color: #fff0f0">&quot;1&quot;</span><span style="color: #007700">&gt;&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre></div>

                            </span>
                        </div>
                        <div class="row padding">
                            <div class="col-lg-9 d-flex flex-column">
                                <label class="fw-600"><span class="text-primary">placeholder</span> با استفاده از <span class="text-primary">data attribute</span></label>
                                <span class="text-danger mt-2">برای استفاده از این خصوصیت حتما یک مقدار آپشن بدون value را قرار دهید</span>
                            </div>
                            <div class="col-lg-3">
                                <select name="" class="select2" data-placeholder="کاربر را انتخاب کن...">
                                    <option></option>
                                    @for($i=0;$i<=10;$i++)
                                        <option value="{{ $i }}">{{ FAKER('full_name') }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-12">
                                <!-- HTML generated using hilite.me --><div style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span style="color: #0000CC">name=</span><span style="background-color: #fff0f0">&quot;&quot;</span> <span style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2&quot;</span> <span style="color: #0000CC">data-placeholder=</span><span style="background-color: #fff0f0">&quot;کاربر را انتخاب کن...&quot;</span><span style="color: #007700">&gt;</span>
    <span style="color: #007700">&lt;option&gt;&lt;/option&gt;</span>
    <span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span style="background-color: #fff0f0">&quot;1&quot;</span><span style="color: #007700">&gt;</span>other data<span style="color: #007700">&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre></div>

                            </div>
                        </div>
                        <div class="row padding">
                            <div class="col-lg-8">
                                <label class="fw-600">استفاده از <span class="text-primary">select2</span> در <span class="text-primary">input-group</span></label>
                            </div>
                            <div class="col-lg-4">
                                <div class="input-group">
                                    <label>کاربر</label>
                                    <select name="" class="select2">
                                        @for($i=0;$i<=10;$i++)
                                            <option value="{{ $i }}">{{ FAKER('full_name') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <span class="col-12">
                                <!-- HTML generated using hilite.me --><div style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span style="color: #0000CC">name=</span><span style="background-color: #fff0f0">&quot;&quot;</span> <span style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2&quot;</span><span style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span style="background-color: #fff0f0">&quot;1&quot;</span><span style="color: #007700">&gt;&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre></div>

                            </span>
                        </div>
                        <div class="row padding">
                            <div class="col-lg-9">
                                <label class="fw-600"><span class="text-primary">غیرفعال</span> کردن select: <span class="ltr text-primary">disabled</span></label>
                            </div>
                            <div class="col-lg-3">
                                <select name="" class="select2" disabled>
                                    @for($i=0;$i<=10;$i++)
                                        <option value="{{ $i }}">{{ FAKER('full_name') }}</option>
                                    @endfor
                                </select>
                            </div>
                            <span class="col-12">
                                <!-- HTML generated using hilite.me --><div style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span style="color: #0000CC">name=</span><span style="background-color: #fff0f0">&quot;&quot;</span> <span style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2&quot;</span> <span style="color: #0000CC">disabled</span><span style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span style="background-color: #fff0f0">&quot;1&quot;</span><span style="color: #007700">&gt;&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre></div>

                            </span>
                        </div>
                        <div class="row padding">
                            <div class="col-9">
                                <label class="fw-600"><span class="text-primary">غیرفعال</span> کردن برخی از option های درون select: <span class="ltr text-primary">disabled</span></label>
                            </div>
                            <div class="col-lg-3">
                                <select name="" class="select2">
                                    @for($i=0;$i<=10;$i++)
                                        <option value="{{ $i }}" {{ $i % 2 == 0 ? 'disabled' : '' }}>{{ FAKER('full_name') }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-12">
                                <!-- HTML generated using hilite.me --><div style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span style="color: #0000CC">name=</span><span style="background-color: #fff0f0">&quot;&quot;</span> <span style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2&quot;</span><span style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span style="background-color: #fff0f0">&quot;1&quot;</span> <span style="color: #0000CC">disabled</span><span style="color: #007700">&gt;&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre></div>

                            </div>
                        </div>
                        <div class="row padding">
                            <div class="col-9">
                                <label class="fw-600">انتخاب چندگزینه‌ای: <span class="text-primary">multiple</span></label>
                            </div>
                            <div class="col-lg-3">
                                <select name="" class="select2" multiple>
                                    @for($i=0;$i<=10;$i++)
                                        <option value="{{ $i }}">{{ FAKER('full_name') }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-12">
                                <span>
                                    <!-- HTML generated using hilite.me --><div style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span style="color: #0000CC">name=</span><span style="background-color: #fff0f0">&quot;&quot;</span> <span style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2&quot;</span> <span style="color: #0000CC">multiple</span><span style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span style="background-color: #fff0f0">&quot;1&quot;</span><span style="color: #007700">&gt;&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre></div>

                                </span>
                            </div>
                        </div>
                        <div class="row padding">
                            <div class="col-9">
                                <label class="fw-600">تگ + <span class="text-primary">افزودن دیتای جدید</span> بصورت تایپ کردن</label>
                            </div>
                            <div class="col-lg-3">
                                <select name="" class="select2-tags" multiple>
                                    @for($i=0;$i<=10;$i++)
                                        <option value="{{ $i }}">{{ FAKER('full_name') }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-12">
                                <span>
                                    <!-- HTML generated using hilite.me --><div style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span style="color: #0000CC">name=</span><span style="background-color: #fff0f0">&quot;&quot;</span> <span style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2-tags&quot;</span> <span style="color: #0000CC">multiple</span><span style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span style="background-color: #fff0f0">&quot;1&quot;</span> <span style="color: #0000CC">disabled</span><span style="color: #007700">&gt;&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre></div>

                                </span>
                            </div>
                        </div>
                        <div class="row padding">
                            <div class="col-9">
                                <label class="fw-600">لود دیتا از آرایه</label>
                            </div>
                            <div class="col-lg-3">
                                <select name="" class="select2 js-example-data-array">

                                </select>
                            </div>
                            <div class="col-12">
                                <span>
                                    <!-- HTML generated using hilite.me --><div style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre style="margin: 0; line-height: 125%"><span style="color: #008800; font-weight: bold">var</span> data <span style="color: #333333">=</span> [
    {
        id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">0</span>,
        text<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;میلاد بسحاق&#39;</span>
    },
    {
        id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">1</span>,
        text<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;لقمان آوند&#39;</span>
    },
    {
        id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">2</span>,
        text<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;محمد گازری&#39;</span>,
        <span style="background-color: #fff0f0">&quot;disabled&quot;</span><span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">true</span>
    },
    {
        id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">3</span>,
        text<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;امیر صالحی&#39;</span>
    }
];
$(<span style="background-color: #fff0f0">&quot;.js-example-data-array&quot;</span>).select2({
    data<span style="color: #333333">:</span> data
});
</pre></div>

                                </span>
                            </div>
                        </div>
                        <div class="row padding">
                            <div class="col-9">
                                <label class="fw-600">لود دیتا بصورت Ajax</label>
                            </div>
                            <div class="col-lg-3">
                                <select name="" class=" js-example-data-ajax" data-placeholder="کاربر...">
                                    <option></option>
                                </select>
                            </div>
                            <div class="col-12">
                                <span>
<!-- HTML generated using hilite.me --><div style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre style="margin: 0; line-height: 125%">$(<span style="background-color: #fff0f0">&#39;.js-example-data-ajax&#39;</span>).select2({
    ajax<span style="color: #333333">:</span> {
        url<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;/api/v1/users&#39;</span>,
        dataType<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;json&#39;</span>,
        data<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span> (params) {
            <span style="color: #008800; font-weight: bold">return</span> {
                s<span style="color: #333333">:</span> params.term,
            };
        },
        processResults<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span> (data) {
            <span style="color: #008800; font-weight: bold">let</span> results <span style="color: #333333">=</span> data.data.data.map(item <span style="color: #333333">=&gt;</span> {
                <span style="color: #008800; font-weight: bold">return</span> {
                    id<span style="color: #333333">:</span> item.id,
                    text<span style="color: #333333">:</span> item.display_name,
                };
            });
            <span style="color: #008800; font-weight: bold">return</span> {
                results<span style="color: #333333">:</span> results,
            };
        }
    }
});
</pre></div>

                                </span>
                            </div>
                        </div>
                        <div class="row padding">
                            <div class="col-9">
                                <label class="fw-600">قالب اختصاصی ساده</label>
                            </div>
                            <div class="col-lg-3">
                                <select name="" class="select2_template"></select>
                            </div>
                            <div class="col-12">
                                <span>
                                    <!-- HTML generated using hilite.me --><div style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre style="margin: 0; line-height: 125%"><span style="color: #008800; font-weight: bold">var</span> data_template <span style="color: #333333">=</span> [{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">0</span>,
    text<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div&gt;میلاد بسحاق&lt;/div&gt;&#39;</span>,
    html<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div style=&quot;color:var(--primary)&quot;&gt;میلاد بسحاق&lt;/div&gt;&lt;div&gt;طراح رابط کاربری در مجموعه سون‌لرن&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;میلاد بسحاق&#39;</span>
}, {
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">1</span>,
    text<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div&gt;لقمان آوند&lt;/div&gt;&#39;</span>,
    html<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div style=&quot;color:var(--primary)&quot;&gt;لقمان آوند&lt;/div&gt;&lt;div&gt;&lt;small&gt;مدیرعامل مجموعه سون‌لرن&lt;/small&gt;&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;لقمان آوند&#39;</span>
}];

$(<span style="background-color: #fff0f0">&quot;.select2_template&quot;</span>).select2({
    data<span style="color: #333333">:</span> data_template,
    escapeMarkup<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span>(markup) {
        <span style="color: #008800; font-weight: bold">return</span> markup;
    },
    templateResult<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span>(data) {
        <span style="color: #008800; font-weight: bold">return</span> data.html;
    },
    templateSelection<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span>(data) {
        <span style="color: #008800; font-weight: bold">return</span> data.text;
    }
})
</pre></div>

                                </span>
                            </div>
                        </div>
                        <div class="row padding">
                            <div class="col-9">
                                <label class="fw-600">قالب اختصاصی برای رنگ‌ها</label>
                            </div>
                            <div class="col-lg-3">
                                <select name="" class="select2_template_color"></select>
                            </div>
                            <div class="col-12">
                                <span>
                                    <!-- HTML generated using hilite.me --><div style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre style="margin: 0; line-height: 125%"><span style="color: #008800; font-weight: bold">var</span> data_template_color <span style="color: #333333">=</span> [{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">1</span>,
    selection<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #2679d5&quot;&gt;&lt;/small&gt; آبی&lt;/div&gt;&#39;</span>,
    result<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #2679d5&quot;&gt;&lt;/small&gt; آبی&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;آبی&#39;</span>
},{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">2</span>,
    selection<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #ff5971&quot;&gt;&lt;/small&gt; قرمز&lt;/div&gt;&#39;</span>,
    result<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #ff5971&quot;&gt;&lt;/small&gt; قرمز&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;قرمز&#39;</span>
},{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">3</span>,
    selection<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #05e293&quot;&gt;&lt;/small&gt; سبز&lt;/div&gt;&#39;</span>,
    result<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #05e293&quot;&gt;&lt;/small&gt; سبز&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;سبز&#39;</span>
},{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">4</span>,
    selection<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #d9b42d&quot;&gt;&lt;/small&gt; زرد&lt;/div&gt;&#39;</span>,
    result<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #d9b42d&quot;&gt;&lt;/small&gt; زرد&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;زرد&#39;</span>
},{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">5</span>,
    selection<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #a492e0&quot;&gt;&lt;/small&gt; بنفش&lt;/div&gt;&#39;</span>,
    result<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #a492e0&quot;&gt;&lt;/small&gt; بنفش&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;بنفش&#39;</span>
},
];
$(<span style="background-color: #fff0f0">&quot;.select2_template_color&quot;</span>).select2({
    data<span style="color: #333333">:</span> data_template_color,
    escapeMarkup<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span>(markup) {
        <span style="color: #008800; font-weight: bold">return</span> markup;
    },
    templateResult<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span>(data) {
        <span style="color: #008800; font-weight: bold">return</span> data.result;
    },
    templateSelection<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span>(data) {
        <span style="color: #008800; font-weight: bold">return</span> data.selection;
    }
})
</pre></div>

                                </span>
                            </div>
                        </div>
                        <div class="row padding">
                            <div class="col-9">
                                <label class="fw-600">قالب اختصاصی برای آیکون‌ها</label>
                            </div>
                            <div class="col-lg-3">
                                <select name="" class="select2_template_icon"></select>
                            </div>
                            <div class="col-12">
                                <span>
                                    <!-- HTML generated using hilite.me --><div style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre style="margin: 0; line-height: 125%"><span style="color: #008800; font-weight: bold">var</span> data_template_icon <span style="color: #333333">=</span> [{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">1</span>,
    selection<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;i class=&quot;icon si-play-circle&quot;&gt;&lt;/i&gt; si-play-circle&lt;/div&gt;&#39;</span>,
    result<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;i class=&quot;icon si-play-circle&quot;&gt;&lt;/i&gt; si-play-circle&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;si-play-circle&#39;</span>
},{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">2</span>,
    selection<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;i class=&quot;icon si-box&quot;&gt;&lt;/i&gt; si-box&lt;/div&gt;&#39;</span>,
    result<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;i class=&quot;icon si-box&quot;&gt;&lt;/i&gt; si-box&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;si-box&#39;</span>
},{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">3</span>,
    selection<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;i class=&quot;icon si-user&quot;&gt;&lt;/i&gt; si-user&lt;/div&gt;&#39;</span>,
    result<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;i class=&quot;icon si-user&quot;&gt;&lt;/i&gt; si-user&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;si-user&#39;</span>
},
];
$(<span style="background-color: #fff0f0">&quot;.select2_template_icon&quot;</span>).select2({
    data<span style="color: #333333">:</span> data_template_icon,
    escapeMarkup<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span>(markup) {
        <span style="color: #008800; font-weight: bold">return</span> markup;
    },
    templateResult<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span>(data) {
        <span style="color: #008800; font-weight: bold">return</span> data.result;
    },
    templateSelection<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span>(data) {
        <span style="color: #008800; font-weight: bold">return</span> data.selection;
    }
})
</pre></div>

                                </span>
                            </div>
                        </div>
                        <div class="row padding">
                            <div class="col-9">
                                <label class="fw-600">قالب اختصاصی برای کاربر + آواتار با استفاده از blade</label>
                            </div>
                            <div class="col-lg-3">
                                <select name="" class="select2_template_avatar"></select>
                            </div>
                            <div class="col-12">
                                <span>
                                    <!-- HTML generated using hilite.me --><div style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre style="margin: 0; line-height: 125%"><span style="color: #888888">//View the codes of this section through the project source</span>
</pre></div>
                                </span>
                            </div>
                        </div>
                        <div class="row padding">
                            <div class="col-9">
                                <label class="fw-600">قالب اختصاصی برای کاربر + آواتار با استفاده از blade</label>
                            </div>
                            <div class="col-lg-3">
                                <select name="" class="select2_template_user_info"></select>
                            </div>
                            <div class="col-12">
                                <span>
                                    <!-- HTML generated using hilite.me --><div style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre style="margin: 0; line-height: 125%"><span style="color: #888888">//View the codes of this section through the project source</span>
</pre></div>
                                </span>
                            </div>
                        </div>
                    </div>
                </section>
                <div style="height: 400px"></div>

            </section>
        </div>
    </div>
@endsection
@section('footer')
    @include('Script::dashboard')
    @include('Script::just-validate')
    <script>
        const validation = new window.JustValidate('[data-jsc=ajax-form]');
        validation
            .addField('input[name=title]', [
                {
                    rule: 'required',
                    errorMessage: 'نام پرسونا را وارد کنید.',
                },
                {
                    rule: 'maxLength',
                    value: 250,
                    errorMessage: 'نام بسیار طولانی است.',
                },
            ])
            .addField('input[name=file]', [
                {
                    rule: 'required',
                    errorMessage: 'test',
                },
                {
                    rule: 'files',
                    value: {
                        files: {
                            types: ['image/jpeg', 'image/svg+xml', 'image/png', 'image/webp',
                                'image/gif', 'application/pdf', 'application/octet-stream', 'application/zip'],
                        },
                    },
                    errorMessage: 'فرمت فایل معتبر نمی باشد.',
                },
                {
                    rule: 'files',
                    value: {
                        files: {
                            // Bytes => 1000B == 1KB
                            maxSize: 1024 * 1000,
                            minSize: 1 * 1000,
                        },
                    },
                    errorMessage: 'اندازه فایل حداکثر می توانید 100KB باشد.',
                },
            ])
    </script>

{{--    select2 js--}}
    <script>
        $(document).ready(function () {

            //data from array
            var data = [
                {
                    id: 0,
                    text: 'میلاد بسحاق'
                },
                {
                    id: 1,
                    text: 'لقمان آوند'
                },
                {
                    id: 2,
                    text: 'محمد گازری',
                    "disabled": true
                },
                {
                    id: 3,
                    text: 'امیر صالحی'
                }
            ];
            $(".js-example-data-array").select2({
                data: data
            });

            //data from ajax
            $('.js-example-data-ajax').select2({
                ajax: {
                    url: '/api/v1/users',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.display_name,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });

            //template
            var data_template = [{
                id: 0,
                html: '<div style="color:var(--primary)">میلاد بسحاق</div><div>طراح رابط کاربری در مجموعه سون‌لرن</div>',
                text: 'میلاد بسحاق'
            }, {
                id: 1,
                html: '<div style="color:var(--primary)">لقمان آوند</div><div><small>مدیرعامل مجموعه سون‌لرن</small></div>',
                text: 'لقمان آوند'
            }];
            $(".select2_template").select2({
                data: data_template,
                escapeMarkup: function(markup) {
                    return markup;
                },
                templateResult: function(data) {
                    return data.html;
                },
                templateSelection: function(data) {
                    return data.text;
                }
            });

            //Color template
            var data_template_color = [{
                id: 1,
                selection: '<div class="select2-custom-option"><small class="color" style="background: #2679d5"></small> آبی</div>',
                result: '<div class="select2-custom-option"><small class="color" style="background: #2679d5"></small> آبی</div>',
                text: 'آبی'
            },{
                id: 2,
                selection: '<div class="select2-custom-option"><small class="color" style="background: #ff5971"></small> قرمز</div>',
                result: '<div class="select2-custom-option"><small class="color" style="background: #ff5971"></small> قرمز</div>',
                text: 'قرمز'
            },{
                id: 3,
                selection: '<div class="select2-custom-option"><small class="color" style="background: #05e293"></small> سبز</div>',
                result: '<div class="select2-custom-option"><small class="color" style="background: #05e293"></small> سبز</div>',
                text: 'سبز'
            },{
                id: 4,
                selection: '<div class="select2-custom-option"><small class="color" style="background: #d9b42d"></small> زرد</div>',
                result: '<div class="select2-custom-option"><small class="color" style="background: #d9b42d"></small> زرد</div>',
                text: 'زرد'
            },{
                id: 5,
                selection: '<div class="select2-custom-option"><small class="color" style="background: #a492e0"></small> بنفش</div>',
                result: '<div class="select2-custom-option"><small class="color" style="background: #a492e0"></small> بنفش</div>',
                text: 'بنفش'
            }];
            $(".select2_template_color").select2({
                data: data_template_color,
                escapeMarkup: function(markup) {
                    return markup;
                },
                templateResult: function(data) {
                    return data.result;
                },
                templateSelection: function(data) {
                    return data.selection;
                }
            })

            //Color template
            var data_template_icon = [{
                id: 1,
                selection: '<div class="select2-custom-option"><i class="icon si-play-circle"></i> si-play-circle</div>',
                result: '<div class="select2-custom-option"><i class="icon si-play-circle"></i> si-play-circle</div>',
                text: 'si-play-circle'
            },{
                id: 2,
                selection: '<div class="select2-custom-option"><i class="icon si-box"></i> si-box</div>',
                result: '<div class="select2-custom-option"><i class="icon si-box"></i> si-box</div>',
                text: 'si-box'
            },{
                id: 3,
                selection: '<div class="select2-custom-option"><i class="icon si-user"></i> si-user</div>',
                result: '<div class="select2-custom-option"><i class="icon si-user"></i> si-user</div>',
                text: 'si-user'
            },
            ];
            $(".select2_template_icon").select2({
                data: data_template_icon,
                escapeMarkup: function(markup) {
                    return markup;
                },
                templateResult: function(data) {
                    return data.result;
                },
                templateSelection: function(data) {
                    return data.selection;
                }
            })

            //User template
            var data_template_avatar = [
                @for($i=0;$i<=20;$i++)
                    <?php
                        $full_name = FAKER('full_name');
                        $avatar = $i+1;
                        ?>
                {
                    id: {{ $i+1 }},
                    selection: '<div class="select2-custom-option"> <img class="avatar" src="{{ asset('img/demo/avatar/'.$avatar.'.png') }}"> {{ $full_name }}</div>',
                    result: '<div class="select2-custom-option"> <img class="avatar" src="{{ asset('img/demo/avatar/'.$avatar.'.png') }}"> {{ $full_name }}</div>',
                    text: '{{ $full_name }}'
                },
                @endfor
            ];
            $(".select2_template_avatar").select2({
                data: data_template_avatar,
                escapeMarkup: function(markup) {
                    return markup;
                },
                templateResult: function(data) {
                    return data.result;
                },
                templateSelection: function(data) {
                    return data.selection;
                }
            })

            //user info template
            var data_template_user_info = [
                @for($i=0;$i<=20;$i++)
                    <?php
                        $avatar = $i+1;
                        $full_name = FAKER('full_name');
                        $mobile = FAKER('mobile');
                        $email = FAKER('email');
                        ?>
                {
                    id: {{ $i+1 }},
                    selection: '<span class="select2-custom-option"> <img class="avatar" src="{{ asset('img/demo/avatar/'.$avatar.'.png') }}"> {{ $full_name }}</span>',
                    result: '<span class="select2-custom-option"> <img class="avatar" src="{{ asset('img/demo/avatar/'.$avatar.'.png') }}"> {{ $full_name }}</span><span class="pt-2 t-subtitle ltr select2-custom-option"><i class="si-email-r icon-fix"></i>{{ $email }}</span><span class="t-subtitle ltr select2-custom-option"><i class="si-smartphone-r icon-fix"></i>{{ $mobile }}</span>',
                    text: '{{ $full_name.' - '.$mobile.' - '.$email }}'
                },
                @endfor
            ];
            $(".select2_template_user_info").select2({
                data: data_template_user_info,
                escapeMarkup: function(markup) {
                    return markup;
                },
                templateResult: function(data) {
                    return data.result;
                },
                templateSelection: function(data) {
                    return data.selection;
                }
            })
        })
    </script>
@endsection
