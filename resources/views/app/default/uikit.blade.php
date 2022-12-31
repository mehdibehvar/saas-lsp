<!doctype html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>گزارشات</title>
    <link rel="stylesheet" href="{{ asset('app/default/css/style.css') }}">
    <style>
        .upload-progress {
            width: 100%;
            position: absolute;
            height: 46px;
            background-color: #fff;
        }

        .upload-progress .progress-percent {
            position: absolute;
            width: 100%;
            height: 46px;
            text-align: center;
            line-height: 46px;
            z-index: 9;
        }

        .upload-progress .progress {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 46px;
        }

        [data-jsc=gallery] .screen.spinner-center {
            background-color: rgba(0, 0, 0, 0.75);
        }

        [data-jsc=gallery] .screen.spinner-center img {
            opacity: .3;
        }

        [data-jsc=gallery] .screen.spinner-center::before {
            left: 50%;
            width: 50px;
            height: 50px;
            margin-left: -25px;
        }

        @media (max-width: 991.98px) {
            .dash-content section > .header .search-box-parent.item .search-box.start {
                top: 0;
            }
        }
    </style>
</head>

<body class="dash-base sidebar-expanded">
<div class="dash-stickybar">
    <div class="sidebar-toggle-box">
        <i class="btn-circle sidebar-toggle si-menu-r"
           onclick="toggleClass(this, 'body', 'sidebar-expanded')"></i>
    </div>
    <a href="" class="item">
        <i class="icon si-clipboard-text-r"></i>
    </a>
    <a href="" class="item">
        <i class="icon si-box-r"></i>
    </a>
    <a href="" class="item">
        <i class="icon si-play-slowmotion-r"></i>
    </a>
    <a href="" class="item">
        <i class="icon si-comments-2-r"></i>
    </a>
    <a href="" class="item">
        <i class="icon si-rocket-r"></i>
    </a>
    <a href="" class="item">
        <i class="icon si-video-queue-r"></i>
    </a>
    <a href="" class="item mt-auto">
        <i class="icon si-plus-r"></i>
    </a>
</div>
<div class="dash-screen">
    <div class="dash-navbar">
        <i class="btn-circle sidebar-toggle si-menu-r d-flex d-md-none"></i>
        <div class="btn transparent dropdown right" data-jsc="dropdown">
            داشبوردهای من
            <i class="si-chevron-down-r"></i>
            <div class="menu">
                <a href="http://7learn.localhost/dashboard/subscriber">
                    داشبورد کاربر
                </a>
                <a href="http://7learn.localhost/dashboard/administrator">
                    داشبورد مدیریت
                </a>
                <a href="http://7learn.localhost/dashboard/marketing_manager">
                    داشبورد مارکتینگ
                </a>
                <a href="http://7learn.localhost/dashboard/teacher">
                    داشبورد مدرس
                </a>
                <a href="http://7learn.localhost/dashboard/mentor">
                    داشبورد منتور
                </a>
            </div>
        </div>
        <a href="" class="navbar-brand me-auto ms-4"></a>
        <div data-jsc="dropdown" class="btn-circle dropdown left me-auto me-md-0">
            <i class="si-bell-r top-pos-2 position-relative"></i>
            <div class="menu">
                <a href="">
                    دوره‌های من
                </a>
                <a href="">
                    مدیریت
                </a>
                <a href="">
                    مشتریان
                </a>
                <div class="separator"></div>
                <a href="">
                    آموزش
                </a>
            </div>
        </div>
        <div data-jsc="dropdown" class="btn-circle dropdown user left">
            <img src="http://7learn.localhost/app/default/img/demo/avatar/6.png" alt="" class="avatar">
            <div class="menu lg">
                <a href="http://7learn.localhost/app/me/profile" class="header">
                    <img class="avatar xxl d-none d-md-flex"
                         src="http://7learn.localhost/app/default/img/demo/avatar/6.png" alt="">
                    <div class="text pe-1 p-md-0">
                        <div class="title truncate pt-2">

                        </div>
                        <div class="subtitle truncate"></div>
                    </div>
                </a>
                <div class="separator"></div>
                <a href="http://7learn.localhost/dashboard/subscriber">
                    <i class="icon si-dashboard"></i>
                    داشبورد
                </a>
                <a href="http://7learn.localhost/app/bpm/task/list">
                    <i class="icon si-chart-bar"></i>
                    وظایف من
                </a>
                <a href="http://7learn.localhost/app/me/enrollment/list">
                    <i class="icon si-video-queue"></i>
                    دوره‌های من
                </a>
                <a href="http://7learn.localhost/support/topic/list">
                    <i class="icon si-comment-text"></i>
                    پشتیبانی
                </a>
                <a href="">
                    <i class="icon si-invoice"></i>
                    فاکتورهای مالی
                </a>
                <a href="http://7learn.localhost/app/me/income/list">
                    <i class="icon si-chart-column"></i>
                    درآمدهای من
                </a>
                <a href="http://7learn.localhost/app/core/auth/logout" class="text-danger">
                    <i class="icon si-sign-out text-danger"></i>
                    خروج از سایت
                </a>
            </div>
        </div>
    </div>
    <div class="dash-sidebar accordions">
        <div class="header">
            <i class="btn-circle sidebar-toggle si-menu-r"></i>
            <a href="" class="navbar-brand"></a>
        </div>

        <div class="accordion"><!-- expanded -->
            <div class="label">داشبورد (هسته)</div>
            <a href="http://7learn.localhost/app/core/user/list"><i class="icon si-user-r"></i>
                <span class="text">کاربران</span>
            </a>
            <a href="http://7learn.localhost/app/core/role/list"><i class="icon si-shield-r"></i>
                <span class="text">نقش ها</span>
            </a>
            <a href="http://7learn.localhost/app/core/term/list?type=category"><i class="icon si-share-r"></i>
                <span class="text">دسته بندی ها</span>
            </a>
            <a href="http://7learn.localhost/app/core/term/list?type=tag"><i class="icon si-tag-2-r"></i>
                <span class="text">برچسب ها</span>
            </a>
            <a href="http://7learn.localhost/app/core/file-manager/list"><i class="icon si-folder-r"></i>
                <span class="text">فایل منیجر</span>
            </a>
            <a href="http://7learn.localhost/app/core/event/list"><i class="icon si-webcam-r"></i>
                <span class="text">جلسات (رویدادها)</span>
            </a>
            <a href="http://7learn.localhost/app/core/persona/list"><i class="icon si-user-square-r"></i>
                <span class="text">پرسونا</span>
            </a>
            <a href="http://7learn.localhost/app/core/action-log/list"><i class="icon si-monitor-r"></i>
                <span class="text">اکشن لاگ</span>
            </a>
            <a href="http://7learn.localhost/app/core/link-shorter/list"><i class="icon si-link-2-r"></i>
                <span class="text">لینک شورتنر</span>
            </a>
            <a href="http://7learn.localhost/app/core/work-calendar/list"><i
                    class="icon si-calendar-dates-r"></i>
                <span class="text">تقویم کاری</span>
            </a>
            <a href="http://7learn.localhost/app/core/reports"><i class="icon si-file-agreement-r"></i>
                <span class="text">گزارشات</span>
            </a>
            <a href="http://7learn.localhost/app/core/setting"><i class="icon si-gear-2-r"></i>
                <span class="text">تنظیمات</span>
            </a>
        </div>
        <div class="accordion"><!-- expanded -->
            <div class="label">وبلاگ</div>
            <a href="http://7learn.localhost/app/cms/post/list"><i class="icon si-chart-bar-r"></i>
                <span class="text">مقالات</span>
            </a>
            <a href="http://7learn.localhost/app/cms/post/list?type=page"><i class="icon  si-note-text-r"></i>
                <span class="text">برگه ها</span>
            </a>
            <a href="http://7learn.localhost/app/cms/post/list?type=calendar"><i
                    class="icon si-calendar-note-r"></i>
                <span class="text">تقویم محتوا</span>
            </a>
            <a href="http://7learn.localhost/app/core/comment/list?et=post"><i
                    class="icon si-comment-text-r"></i>
                <span class="text">نظرات</span>
            </a>
            <a href="http://7learn.localhost/app/cms/reports"><i class="icon si-file-agreement-r"></i>
                <span class="text">گزارشات</span>
            </a>
            <a href="http://7learn.localhost/app/cms/setting"><i class="icon si-gear-2-r"></i>
                <span class="text">تنظیمات</span>
            </a>
        </div>
        <div class="accordion"><!-- expanded -->
            <div class="label">آموزش</div>
            <a href="http://7learn.localhost/lms/product/list"><i class="icon si-video-queue-r"></i>
                <span class="text">محصولات</span>
            </a>
            <a href="http://7learn.localhost/lms/enrollment/list"><i class="icon si-users-r"></i>
                <span class="text">دانشجویان</span>
            </a>
            <a href="http://7learn.localhost/lms/kata/list"><i class="icon "></i>
                <span class="text">تمرینات</span>
            </a>
            <a href="http://7learn.localhost/lms/quiz/list"><i class="icon "></i>
                <span class="text">آزمون ها</span>
            </a>
            <a href="http://7learn.localhost/lms/teacher/list"><i class="icon si-users-r"></i>
                <span class="text">مدرسین</span>
            </a>
            <a href="http://7learn.localhost/lms/mentor/list"><i class="icon "></i>
                <span class="text">منتورها</span>
            </a>
            <a href="http://7learn.localhost/lms/qc/list"><i class="icon "></i>
                <span class="text">کنترل کیفیت</span>
            </a>
            <a href="http://7learn.localhost/lms/review/list"><i class="icon "></i>
                <span class="text">ریویوها</span>
            </a>
            <a href="http://7learn.localhost/lms/document/list"><i class="icon "></i>
                <span class="text">مدارک</span>
            </a>
            <a href="http://7learn.localhost/lms/reports"><i class="icon si-file-agreement-r"></i>
                <span class="text">گزارشات</span>
            </a>
            <a href="http://7learn.localhost/lms/setting"><i class="icon si-gear-2-r"></i>
                <span class="text">تنظیمات</span>
            </a>
        </div>
        <div class="accordion"><!-- expanded -->
            <div class="label">پشتیبانی</div>
            <a href="http://7learn.localhost/support/topic/list"><i class="icon "></i>
                <span class="text">تاپیک ها</span>
            </a>
            <a href="http://7learn.localhost/support/reports"><i class="icon si-file-agreement-r"></i>
                <span class="text">گزارشات</span>
            </a>
            <a href="http://7learn.localhost/support/setting"><i class="icon si-gear-2-r"></i>
                <span class="text">تنظیمات</span>
            </a>
        </div>
        <div class="accordion"><!-- expanded -->
            <div class="label">مارکتینگ</div>
            <a href="http://7learn.localhost/marketing/coupon/list"><i class="icon "></i>
                <span class="text">کد تخفیف</span>
            </a>
            <a href="http://7learn.localhost/marketing/campaign/list"><i class="icon "></i>
                <span class="text">کمپین ها</span>
            </a>
            <a href="http://7learn.localhost/marketing/page-builder/list"><i class="icon "></i>
                <span class="text">پیج بیلدر</span>
            </a>
            <a href="http://7learn.localhost/marketing/banner/list"><i class="icon "></i>
                <span class="text">مدیریت بنرها</span>
            </a>
            <a href="http://7learn.localhost/marketing/customer-club/list"><i class="icon "></i>
                <span class="text">باشگاه مشتریان</span>
            </a>
            <a href="http://7learn.localhost/marketing/automation/list"><i class="icon "></i>
                <span class="text">اتومیشن</span>
            </a>
            <a href=""><i class="icon "></i>
                <span class="text">لینک پرداخت مستقیم</span>
            </a>
            <a href="http://7learn.localhost/app/cms/post/list"><i class="icon "></i>
                <span class="text">قلاب ها</span>
            </a>
            <a href="http://7learn.localhost/marketing/message-sender/list"><i class="icon "></i>
                <span class="text">اطلاع رسانی</span>
            </a>
            <a href="http://7learn.localhost/marketing/reports"><i class="icon si-file-agreement-r"></i>
                <span class="text">گزارشات</span>
            </a>
            <a href="http://7learn.localhost/marketing/setting"><i class="icon si-gear-2-r"></i>
                <span class="text">تنظیمات</span>
            </a>
        </div>
        <div class="accordion"><!-- expanded -->
            <div class="label">سفارش‌ها</div>
            <a href="http://7learn.localhost/salesflow/basket/list"><i class="icon "></i>
                <span class="text">سبدهای خرید</span>
            </a>
            <a href="http://7learn.localhost/salesflow/cart/list"><i class="icon "></i>
                <span class="text">سفارشات</span>
            </a>
            <a href="http://7learn.localhost/salesflow/payment/list"><i class="icon "></i>
                <span class="text">پراداخت ها</span>
            </a>
            <a href="http://7learn.localhost/salesflow/reports"><i class="icon si-file-agreement-r"></i>
                <span class="text">گزارشات</span>
            </a>
            <a href="http://7learn.localhost/salesflow/setting"><i class="icon si-gear-2-r"></i>
                <span class="text">تنظیمات</span>
            </a>
        </div>
        <div class="accordion"><!-- expanded -->
            <div class="label">مالی و حسابداری</div>
            <a href="http://7learn.localhost/accounting/staff-salaries/list"><i class="icon "></i>
                <span class="text">حقوق کارکنان</span>
            </a>
            <a href="http://7learn.localhost/accounting/transaction/list"><i class="icon "></i>
                <span class="text">لیست تراکنش ها</span>
            </a>
            <a href="http://7learn.localhost/accounting/reports"><i class="icon si-file-agreement-r"></i>
                <span class="text">گزارشات</span>
            </a>
            <a href="http://7learn.localhost/accounting/setting"><i class="icon si-gear-2-r"></i>
                <span class="text">تنظیمات</span>
            </a>
        </div>
        <div class="accordion"><!-- expanded -->
            <div class="label">پایگاه دانش سازمان</div>
            <a href="http://7learn.localhost/app/okb"><i class="icon "></i>
                <span class="text">پایگاه دانش</span>
            </a>
            <a href="http://7learn.localhost/app/okb/reports"><i class="icon si-file-agreement-r"></i>
                <span class="text">گزارشات</span>
            </a>
            <a href="http://7learn.localhost/app/okb/setting"><i class="icon si-gear-2-r"></i>
                <span class="text">تنظیمات</span>
            </a>
        </div>
        <div class="accordion"><!-- expanded -->
            <div class="label">منابع انسانی</div>
            <a href="http://7learn.localhost/hr/organizational-chart/list"><i class="icon "></i>
                <span class="text">چارت سازمانی</span>
            </a>
            <a href="http://7learn.localhost/hr/staff/list"><i class="icon "></i>
                <span class="text">کارکنان</span>
            </a>
            <a href="http://7learn.localhost/hr/recruitment/list"><i class="icon "></i>
                <span class="text">پایگاه استخدامی</span>
            </a>
            <a href="http://7learn.localhost/hr/siba/list"><i class="icon "></i>
                <span class="text">سیبا</span>
            </a>
            <a href="http://7learn.localhost/hr/reports"><i class="icon si-file-agreement-r"></i>
                <span class="text">گزارشات</span>
            </a>
            <a href="http://7learn.localhost/hr/setting"><i class="icon si-gear-2-r"></i>
                <span class="text">تنظیمات</span>
            </a>
        </div>
        <div class="accordion"><!-- expanded -->
            <div class="label">فرایندها</div>
            <a href="http://7learn.localhost/app/bpm/task/list"><i class="icon si-clipboard-text-r"></i>
                <span class="text">کارهای من</span>
            </a>
            <a href="http://7learn.localhost/app/bpm/workflow/list"><i class="icon si-activity-r"></i>
                <span class="text">فرایندها</span>
            </a>
            <a href="http://7learn.localhost/app/bpm/reports"><i class="icon si-file-agreement-r"></i>
                <span class="text">گزارشات</span>
            </a>
            <a href="http://7learn.localhost/app/bpm/setting"><i class="icon si-gear-2-r"></i>
                <span class="text">تنظیمات</span>
            </a>
        </div>
        <div class="accordion"><!-- expanded -->
            <div class="label">گیمیفیکیشن</div>
            <a href="http://7learn.localhost/gamification/coin/list"><i class="icon "></i>
                <span class="text">سکه‌ها</span>
            </a>
            <a href="http://7learn.localhost/gamification/point/list"><i class="icon "></i>
                <span class="text">نکته‌ها</span>
            </a>
            <a href="http://7learn.localhost/gamification/badge/list"><i class="icon "></i>
                <span class="text">نشان‌ها</span>
            </a>
            <a href="http://7learn.localhost/gamification/reports"><i class="icon si-file-agreement-r"></i>
                <span class="text">گزارشات</span>
            </a>
            <a href="http://7learn.localhost/gamification/setting"><i class="icon si-gear-2-r"></i>
                <span class="text">تنظیمات</span>
            </a>
        </div>
    </div>
    <div class="dash-content p-stable pt-5">
        <div class="container">
            <section class="parent">

                <!-- Filter Box -->
                <section class="no-header">
                    <div class="content padding-x">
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
                    </div>
                </section>

                <!-- Ajax Request -->
                <section class="no-header">
                    <div class="content padding-x">
                        <div class="ltr d-flex align-items-center">
                            <span class="d-inline-block">Ajax request</span>
                            <!-- action: [replace, refresh]-->
                            <a href="#" class="btn btn-primary sm ms-auto" data-jsc="ajax-request"
                               data-ajax='{"action": "replace", "selector": "#request-content", "route": "hResponse.php"}'>Run</a>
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
                            <input type="hidden" name="_token"
                                   value="MTLIdUNHks2rajOq7lOdfodJC4OIM9gibIoJV0lN"> <input type="hidden"
                                                                                            name="backurl"
                                                                                            value="http://7learn.localhost/app/core/persona/list">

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
                            <form action="" method="get">
                                <input type="hidden" name="s" value="">
                                <div class="input-group sm search-box start">
                                    <button type="button" class="close-btn btn sm si-cross-r"></button>
                                    <input class="sm" type="text" name="s" placeholder="جستجو کنید..."
                                           value="">
                                    <button class="search-btn sm si-search-r"></button>
                                </div>
                            </form>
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
                                    <label class="btn w-100 position-relative" for="file">
                                        <i class="si-paperclip-r"></i> پیوست
                                        <input type="file" name="file" id="file" class="d-none">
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

                <!-- Modals: OK > just add data-jsc=modal#targetSelector -->
                <section class="no-header">
                    <div class="content padding-x flex-row">
                        <button class="btn-outline-primary ms-2" data-jsc="modal#modal2">یه مدال خوشگلو باز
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

                <!-- ListRowFooter: OK > just add data-jsc=footer#targetSelector -->
                <section class="no-header">
                    <div class="content padding-x">
                        <div class="list-row ">
                            <div class="content">
                                <div class="scrollable">
                                    <img class="avatar lg" src="{{ asset('app/default/img/demo/avatar/4.png') }}" alt="محسن موحد">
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
                                    <img class="avatar lg" src="{{ asset('app/default/img/demo/avatar/8.png') }}" alt="محسن موحد">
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

                <!-- Gallery -->
                <section class="no-header mb-5" style="width: 800px;" data-jsc="gallery">
                    <div class="content padding-x">
                        <div class="cf-media-gallery">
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
            </section>
        </div>
    </div>
</div>
<script src="{{ asset('app/default/js/jquery.min.js') }}"></script>
<script src="{{ asset('app/default/js/jss.js') }}"></script>

<script src="{{ asset('app/default/js/plugins/just-validate/just-validate.min.js') }}"></script>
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
</body>
</html>
