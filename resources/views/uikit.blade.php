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
                            <label class="fw-600">می‌توانید کلاس <span class="text-primary">ajax-response</span> را به
                                toast پاس بدهید تا response های ajax خود را بصورت toast نمایش دهید</label>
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
                               data-ajax='{"route": "{{ route('uikit.response') }}","_token":"{{ csrf_token() }}"}'>Run</a>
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
                                        <input type="hidden" name="entity_type" value="persona">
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
                                                وضعیت فعال / غیرفعال باشد
                                            </label>
                                        </div>
                                        <div class="col-sm-4">
                                            <button type="submit" class="btn-primary w-100">ایجاد پرسونا
                                                <i class="si-arrow-left-r"></i>
                                            </button>
                                        </div>
                                        <div class="col-12">
                                            <div class="ajax-response"></div>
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
                                <div class="col-12">
                                    <div class="ajax-response"></div>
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

            </section>
        </div>
    </div>
@endsection
@section('footer')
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
@endsection
