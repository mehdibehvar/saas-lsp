@extends('layouts.base')
@section('title', 'دوره‌های من')
@section('content')
    <div class="dash-content section-enrollment-screen">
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
                <div class="item tab ms-auto">
                    <i class="icon si-note-text d-flex d-md-none"></i>
                    <div class="text">
                        <span class="title">یادداشت</span>
                    </div>
                </div>
                @include('Component::progress-circle', ['percent' => rand(1,100)])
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
                    <source
                            src="https://up.7learn.com/academy/content/2020-02/888/UWw6g4p0ebUwRHTLKzPlwklv9JP1x6XyyaLyAfPx.mp4"
                            type="video/mp4"/>
                    <p class="vjs-no-js">
                        To view this video please enable JavaScript, and consider upgrading to a
                        web browser that
                        <a href="https://videojs.com/html5-video-support/" target="_blank">supports HTML5 video</a>
                    </p>
                </video>
                <div class="row align-items-center padding">
                    <div class="col-lg-9">
                        <h3 class="t-title lg">
                            <i class="si-play-circle text-success-70 fs-42"></i>
                            {{ FAKER('lesson') }}
                        </h3>
                    </div>
                    <div class="col-lg-3">
                        <a href="#" class="btn-outline-primary float-start">
                            تکمیل جلسه
                            <i class="si-check-r"></i>
                        </a>
                    </div>
                    <div class="col-12">
                        <p class="t-text text-secondary-70">{!! FAKER('comment') !!}</p>
                    </div>
                </div>
                <h4 class="t-title md padding-x mt-5 mb-2">پیوست‌ها</h4>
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
                <div class="row padding-x mb-4">
                    <div class="col-lg-6">
                        <h4 class="t-title md">لیست سوالات جلسه</h4>
                    </div>
                    <div class="col-lg-3 me-auto">
                        <button class="btn-outline-secondary w-100"
                                onclick="toggleClass(this, '.form-tip', 'd-none');addClass(this, '.form-question', 'd-none')">
                            <i class="si-bulb-r"></i>
                            افزودن نکته آموزشی
                        </button>
                    </div>
                    <div class="col-lg-3">
                        <button class="btn-success w-100"
                                onclick="toggleClass(this, '.form-question', 'd-none');addClass(this, '.form-tip', 'd-none')">
                            <i class="si-plus-r"></i>
                            پرسیدن سوال
                        </button>
                    </div>
                    <form action="" class="col-12 my-4 d-none form-question">
                        <div class="row">
                            <div class="col-12">
                                <div class="input-group">
                                    <label>عنوان</label>
                                    <input type="text" name="title" placeholder="عنوان سوال خود را وارد کنید ...">
                                </div>
                            </div>
                            <div class="col-12">
                                <textarea class="mini-editor" name="description"></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label>
                                    <input type="checkbox" class="switch" name="is_anonymous">
                                    ناشناس
                                </label>
                            </div>
                            <div class="col-lg-6">
                                <label class="btn primary" for="file-image">
                                    <i class="si-user-circle"></i> آپلود فایل
                                    <input type="file" name="image" id="file-image" class="d-none">
                                </label>
                                <label class="t-subtitle me-3">حداکثر ۲ مگابایت</label>
                            </div>
                            <div class="col-lg-6">
                                <button class="btn-primary float-start" type="submit">
                                    ارسال
                                    <i class="si-arrow-left-r"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                    <form action="" class="col-12 my-4 d-none form-tip">
                        <div class="row">
                            <div class="col-12">
                                <div class="input-group">
                                    <label>عنوان</label>
                                    <input type="text" name="title"
                                           placeholder="عنوان نکته آموزشی خود را وارد کنید ...">
                                </div>
                            </div>
                            <div class="col-12">
                                <textarea class="mini-editor" name="description"></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label>
                                    <input type="checkbox" class="switch" name="is_anonymous">
                                    ناشناس
                                </label>
                            </div>
                            <div class="col-lg-6">
                                <label class="btn primary" for="file-image">
                                    <i class="si-user-circle"></i> آپلود فایل
                                    <input type="file" name="image" id="file-image" class="d-none">
                                </label>
                                <label class="t-subtitle me-3">حداکثر ۲ مگابایت</label>
                            </div>
                            <div class="col-lg-6">
                                <button class="btn-primary float-start" type="submit">
                                    ارسال
                                    <i class="si-arrow-left-r"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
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
                                        <img class="avatar sm d-none d-sm-inline" title="{{ FAKER('full_name') }}"
                                             src="{{ asset('img/demo/avatar').'/'.FAKER('avatar') }}">
                                        {{ FAKER('course') }}
                                    </small>
                                </div>
                            </div>
                            <span class="subtitle d-none d-lg-flex" title="{{ 'آخرین پاسخ توسط '.FAKER('full_name') }}">
                                    {{ FAKER('date') }}<img class="avatar sm left"
                                                            src="{{ asset('img/demo/avatar').'/'.FAKER('avatar') }}">
                                </span>
                        </div>
                    </a>
                @endfor
            </div>
            <div class="tab-content padding-bottom pt-0">
                <style>
                    .emoji-rate-chart {
                        display: -webkit-flex;
                        display: flex;
                        justify-content: end;
                        flex-wrap: wrap;
                        padding: calc(var(--gutter) * 3) 0 calc(var(--gutter) * 4);
                        margin-top: -1px;
                    }

                    .emoji-rate-chart > * {
                        display: -webkit-flex;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        gap: calc(var(--gutter) / 2);
                        padding: 0 calc(var(--gutter) * 3);
                        border-right: solid 1px var(--secondary-5);
                        margin-right: -1px;
                    }

                    .emoji-rate-chart > .full {
                        align-items: start;
                        flex-grow: 1;
                    }

                    .emoji-rate-chart :first-child {
                        border-right: 0;
                        margin-right: 0;
                    }

                    .emoji-rate-chart .icon {
                        font-size: 50px;
                        color: var(--secondary-50);
                    }

                    .emoji-rate-chart .count {
                        font-size: 18px;
                        color: var(--secondary-70);
                    }
                </style>
                <div class="emoji-rate-chart">
                    <div class="full">
                        <span class="t-title md">امتیازهای کاربران</span>
                        <small class="t-subtitle">تاکنون {{ PERSIAN_NUMBER(rand(1,10000)) }} کاربر امتیاز ثبت
                            کرده‌اند</small>
                    </div>
                    <div>
                        <i class="icon si-emotion-happy-r"></i>
                        <span class="count">{{ PERSIAN_NUMBER(rand(1,100)) }}</span>
                    </div>
                    <div>
                        <i class="icon si-emotion-smile-r"></i>
                        <span class="count">{{ PERSIAN_NUMBER(rand(1,100)) }}</span>
                    </div>
                    <div>
                        <i class="icon si-emotion-sad-r"></i>
                        <span class="count">{{ PERSIAN_NUMBER(rand(1,100)) }}</span>
                    </div>
                    <div>
                        <i class="icon si-emotion-neutral-r"></i>
                        <span class="count">{{ PERSIAN_NUMBER(rand(1,100)) }}</span>
                    </div>
                </div>
                @for($i=0;$i<=10;$i++)
                        <?php
                        $icons = array(
                            '<i class="si-emotion-happy fs-30 text-success-70"></i>',
                            '<i class="si-emotion-neutral fs-30 text-danger-70"></i>',
                            '<i class="si-emotion-sad fs-30 text-warning-70"></i>',
                            '<i class="si-emotion-smile fs-30 text-primary-70"></i>');
                        $icon_rand = $icons[rand(0, 3)];
                        ?>
                    <div class="replay padding border-0 border-bottom border-light border-radius-0">
                        <div class="header align-items-center">
                            <img class="avatar lg" src="{{ asset('img/demo/avatar').'/'.FAKER('avatar') }}"
                                 alt="{{ FAKER('full_name')}}">
                            <span class="t-title ms-4 me-3"><?= FAKER('full_name') ?></span>
                            <small class="t-subtitle"><?= FAKER('date') ?></small>
                            <div class="actions my-0 ms-0">{!! $icon_rand !!}</div>
                        </div>
                    </div>
                @endfor
            </div>
            <div class="tab-content pt-2 pt-lg-4 padding-bottom">
                notes
            </div>
        </section>
        <section class="md parent sticky-top">
            <section class="section-chapters sticky-top scrollable">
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
                <div class="list inline hoverable-list borderable d-none bg-primary-10" id="chapters">
                    @for($i=0;$i<=5;$i++)
                        <a class="padding-x" href="#">
                            <i class="icon si-chart-bar"></i>
                            <span class="truncate">{{ FAKER('lesson') }}</span>
                            <span class="info">
                                    <span>{{ PERSIAN_NUMBER(rand(1,100)).'٪' }}</span>
                                    <span>{{ PERSIAN_NUMBER(rand(1,50)).' جلسه' }}</span>
                                </span>
                        </a>
                    @endfor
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
                            <span>{{ PERSIAN_NUMBER(rand(0,59)).':'.PERSIAN_NUMBER(rand(0,59)) }}<i
                                        class="si-time-r position-relative" style="top: -2px"></i></span>
                        </span>
                        </a>
                    @endfor
                </div>
            </section>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::ckeditor-mini')
@endsection
