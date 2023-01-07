@extends('app.default.layout.base')
@section('title', 'دوره‌های من')
@section('content')
    <div class="dash-content section-enrollment-screen">
        <div class="section h-fit w-100">
            <section class="gap-0" data-jsc="tabs">
                <div class="header p-0 card-info sticky-top bg-white" id="header">
                    <div class="item tab active">
                        <i class="icon si-play d-flex d-md-none"></i>
                        <div class="text">
                            <span class="title">ویدیو</span>
                        </div>
                    </div>
                    <div class="item tab">
                        <i class="icon si-question d-flex d-md-none"></i>
                        <div class="text">
                            <span class="title">سوالات</span>
                        </div>
                    </div>
                    <div class="item tab">
                        <i class="icon si-comment-text d-flex d-md-none"></i>
                        <div class="text">
                            <span class="title">نظرات</span>
                        </div>
                    </div>
                    <div class="item tab">
                        <i class="icon si-note-text d-flex d-md-none"></i>
                        <div class="text">
                            <span class="title">یادداشت</span>
                        </div>
                    </div>
                    <svg viewBox="0 0 20 20" class="progress-circle responsive sm me-auto d-none d-sm-flex">
                        <circle cx="10" cy="10" r="8" class="bg"></circle>
                        <circle cx="10" cy="10" r="8" class="percent" style="stroke-dashoffset: -75;"></circle>
                        <text x="50%" y="61%">۵۰٪</text>
                    </svg>
                    <div class="item tab sm d-none d-sm-flex">
                        <i class="icon si-chevron-right-r"></i>
                        <div class="text">
                            <span class="subtitle">جلسه قبل</span>
                        </div>
                    </div>
                    <div class="item tab sm d-none d-sm-flex">
                        <div class="text">
                            <span class="subtitle">جلسه بعد</span>
                        </div>
                        <i class="icon si-chevron-left-r"></i>
                    </div>
                </div>
                <div class="tab-content padding-bottom active">
                    <video class="video-js app-product-video w-100" controls preload="auto" data-setup="{}">
                        <source src="https://up.7learn.com/academy/content/2020-02/888/UWw6g4p0ebUwRHTLKzPlwklv9JP1x6XyyaLyAfPx.mp4"
                                type="video/mp4"/>
                        <p class="vjs-no-js">
                            To view this video please enable JavaScript, and consider upgrading to a
                            web browser that
                            <a href="https://videojs.com/html5-video-support/" target="_blank">supports HTML5 video</a>
                        </p>
                    </video>
                    <div class="padding d-flex flex-column">
                        <h3 class="t-title mb-2">{{ FAKER('lesson') }}</h3>
                        <p class="t-text">{!! FAKER('comment') !!}</p>
                    </div>
                    <h4 class="t-title padding-x mt-4 mb-2">پیوست‌ها</h4>
                    <a href="../../support/topic.php" class="list-row">
                        <div class="content">
                            <i class="icon sm si-file-text-r"></i>
                            <span class="title">01.Design Basics ‏ (pptx)</span>
                            <small class="subtitle me-auto ms-0 d-none d-md-flex">۵۹.۹ مگابایت</small>
                        </div>
                    </a>
                    <a href="../../support/topic.php" class="list-row">
                        <div class="content">
                            <i class="icon sm si-file-text-r"></i>
                            <span class="title">01.Design Basics ‏ (pptx)</span>
                            <small class="subtitle me-auto ms-0 d-none d-md-flex">۵۹.۹ مگابایت</small>
                        </div>
                    </a>
                </div>
                <div class="tab-content pt-2 pt-lg-4 padding-bottom">
                    @for($i=0;$i<=30;$i++)
                        <a href="{{ route('support.topic.screen', rand(1,100)) }}" class="list-row">
                            <div class="content">
                                <!--                        <div class="status bg-danger-70"></div>-->
                                <div class="scrollable">
                                    <div class="info {{ rand(0,1) == 1 ? 'resolved' : '' }}">
                                        <span class="title">{{ PERSIAN_NUMBER(rand(1,7)) }}</span>
                                        <span class="subtitle">پاسخ</span>
                                    </div>
                                    <div class="list-col full">
                                        <span class="title md">{{ FAKER('question') }}</span>
                                        <small class="subtitle">
                                            <img class="avatar sm d-none d-sm-inline" title="{{ FAKER('full_name') }}" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}">
                                            {{ FAKER('course') }}
                                        </small>
                                    </div>
                                </div>
                                <span class="subtitle d-none d-lg-flex" title="{{ 'آخرین پاسخ توسط '.FAKER('full_name') }}">
                                    {{ FAKER('date') }}<img class="avatar sm left" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}">
                                </span>
                            </div>
                        </a>
                    @endfor
                </div>
                <div class="tab-content pt-2 pt-lg-4 padding-x">
                    @for($i=0;$i<=10;$i++)
                        <div class="replay padding-x">
                            <div class="header">
                                <span class="title t-title md"><?= FAKER('question') ?></span>
                                <div class="actions">
                                    <span class="btn-circle sm si-edit-3-r"></span>
                                </div>
                            </div>
                            <div class="content">{{ FAKER('comment') }}</div>

                        </div>
                    @endfor
                </div>
                <div class="tab-content pt-2 pt-lg-4 padding-bottom">
                    notes
                </div>
            </section>
        </div>
        <section class="md section-chapters sticky-top scrollable">
            <div class="sticky-top scrollable">
                <div class="card-info sticky-top bg-white w-100">
                    <a class="item shadow-action padding-x min-w-100 w-100 py-3 py-md-4"
                       onclick="toggleClass(this, '#chapters', 'd-none');$(this).toggleClass('active')">
                        <i class="icon si-chart-bar"></i>
                        <span class="text d-inline-flex">
                                <span class="title">انتخاب سرفصل</span>
                            </span>
                        <span class="subtitle me-auto d-none d-lg-flex">دیگر سرفصل‌ها</span>
                        <i class="icon si-chevron-down-r"></i>
                    </a>
                </div>
                <div class="list inline hoverable-list borderable d-none bg-primary-3" id="chapters"
                     style="--hover-bg: var(--primary-10)">
                    <a class="padding-x" href="#">
                        <i class="icon si-chart-bar"></i>
                        <span>قوانین تجربه کاربری - گشتالت (UX Principles Gestalt)</span>
                        <span class="info">
                                    <span>۹۵٪</span>
                                    <span>۴۶جلسه</span>
                                </span>
                    </a>
                    <a class="padding-x" href="#">
                        <i class="icon si-chart-bar"></i>
                        <span>کامپوننت ها ، Character Style ها و تب Assets</span>
                        <span class="info">
                                    <span>۴۱٪</span>
                                    <span>۶جلسه</span>
                                </span>
                    </a>
                    <a class="padding-x" href="#">
                        <i class="icon si-chart-bar"></i>
                        <span>کلیدهای میانبر</span>
                        <span class="info">
                                    <span>۴۱٪</span>
                                    <span>۴۵جلسه</span>
                                </span>
                    </a>
                    <a class="padding-x" href="#">
                        <i class="icon si-chart-bar"></i>
                        <span>چیدمان و طرح بندی (Layout)</span>
                        <span class="info">
                                    <span>۸۳٪</span>
                                    <span>۴۸جلسه</span>
                                </span>
                    </a>
                    <a class="padding-x" href="#">
                        <i class="icon si-chart-bar"></i>
                        <span>آشنایی با پروتوتایپ و انواع آن - قسمت دوم</span>
                        <span class="info">
                                    <span>۱۳٪</span>
                                    <span>۷جلسه</span>
                                </span>
                    </a>
                </div>
                <div class="list inline hoverable-list borderable">
                    <a class="padding-x" href="#">
                        <i class="icon bigger responsive si-play-circle text-success-70"></i>
                        <span class="truncate">کلیدهای میانبر</span>
                        <span class="info d-none d-lg-flex">
                        <span>۴۹:۵۸<i
                                class="si-time-r position-relative" style="top: -2px"></i></span>
                    </span>
                    </a>
                    @for($i=0;$i<=30;$i++)
                        <a class="padding-x" href="#">
                            <i class="icon bigger responsive si-play-circle {{ rand(0,1) == 0 ? 'text-success-70' : 'text-secondary-15' }}"></i>
                            <span class="truncate">{{ FAKER('lesson') }}</span>
                            <span class="info d-none d-lg-flex">
                            <span>{{ PERSIAN_NUMBER(rand(0,59)).':'.PERSIAN_NUMBER(rand(0,59)) }}<i class="si-time-r position-relative" style="top: -2px"></i></span>
                        </span>
                        </a>
                    @endfor
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
@endsection
