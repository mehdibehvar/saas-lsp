@extends('layouts.base')

@section('title', 'داشبورد')

@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard'=>true])
        @slot('items', ['داشبورد'])
    @endcomponent
@endsection
@section('header')
    <link rel="stylesheet" href="{{ asset('css/custom/hlms/style.min.css') }}">
@endsection

@section('content')
    <div class="dash-content p-stable">
        <section class="parent">
            <x-widget-list/>

            @if(auth()->user()->hasPosition('platform_owner'))
                <div class="card-add-section justify-content-center py-5"
                     data-jsc="modal#widget-manager">
                    <i class="si-plus-r"></i><span class="title">افزودن</span>
                </div>
            @endif



            <section class="transparent" data-jsc="tabs">
                <ul class="classic-tabs mt-5 mb-4">
                    <li class="item active">دوره‌های من</li>
                    <li class="item">پیشرفت من</li>
                    <li class="item">مدارک (الزامی)</li>
                    <li class="item">تقویم من</li>
                </ul>
                <div class="tab-content active d-flex flex-column">
                    <div class="classic-card mb-4">
                        <div class="header">
                            اطلاعیه ها
                        </div>
                        <ul class="classic-accordions classic-overflow-scroll">
                            @for($i=0;$i<=10;$i++)
                                @php
                                    $title = 'ماژول '.PERSIAN_NUMBER(rand(1,10)).'، ددلاین بخش '.PERSIAN_NUMBER(rand(1,10)).'، '.FAKER('date').'، ساعت '.PERSIAN_NUMBER(rand(1,24)).':۰۰';
                                @endphp
                                <li class="classic-accordion">
                                    <div class="header">
                                        <i class="icon {{ $i % 2 == 0 ? 'si-bell' : '' }}"></i>
                                        <div class="text">
                                            <span class="title">{{ $title }}</span>
                                            <small class="subtitle">جمعه ساعت ۱۰ صبح</small>
                                        </div>
                                    </div>
                                    <div class="content">
                                    <span class="title">
                                        {{ 'این یک یادآور برای '.$title }}
                                    </span>
                                        <p class="paragraph">
                                            ماژول ها باید در مهلت های مربوطه تکمیل شوند. در حالی که شما انعطاف زیادی برای کار بر روی ماژول ها در زمان خود خواهید داشت، ما بسیار قاطع هستیم که تمام کارها در یک ماژول معین باید تا مهلت آن تکمیل شود. اگر این مهلت ها را رعایت نکنید، واجد شرایط دریافت گواهی پایان دوره در دوره نخواهید بود. لطفاً برای اطلاعات دقیق مهلت، برگه تقویم را مرور کنید.
                                        </p>
                                    </div>
                                </li>
                            @endfor
                        </ul>
                    </div>
                    <div class="row mt-5">
                        @for($i=1;$i<=3;$i++)
                            <div class="col-lg-3">
                                <div class="classic-card p-0 gap-0">
                                    <div class="header with-padding truncate">
                                        <span class="title">{{ FAKER('course') }}</span>
                                    </div>
                                    <div class="content pt-0">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <a href="#" class="btn w-100" style="--btn-border: var(--secondary);--btn-color: var(--secondary)">سرفصل‌ها</a>
                                            </div>
                                            <div class="col-lg-6">
                                                <a href="#" class="btn-primary w-100">ادامه</a>
                                            </div>
                                        </div>
                                    </div>
                                    <section class="bg-secondary-85 no-header mt-2 border-radius-0">
                                        <div class="content padding-x bg-secondary-85 mb-neg-10">
                                            <span class="title text-white padding-bottom fw-500">میزان پیشرفت من</span>
                                            <div class="progress xl bg-white">
                                                <span style="width: 57%" class="border-radius-0">۵۷٪</span>
                                            </div>
                                        </div>
                                        <div class="content padding-x pt-0 bg-secondary-85">
                                            <span class="title text-white padding-bottom fw-500">میانگین پیشرفت دانش‌پذیران</span>
                                            <div class="progress xl bg-white">
                                                <span style="width: 78%" class="border-radius-0">۷۸٪</span>
                                            </div>
                                        </div>
                                    </section>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>
                <div class="classic-card p-0 gap-0 tab-content">
                    <div class="header lg with-padding bg-secondary-5">اجرای استراتژی</div>
                    <table class="classic-table text-center">
                        <tbody>
                        <tr>
                            @for($i=1;$i<=8;$i++)
                                <td>
                                    <p class="paragraph">
                                        ماژول 2:
                                        تراز کردن.روشن
                                        دسیانته
                                        استراتژی
                                    </p>
                                </td>
                            @endfor
                            <td></td>
                        </tr>
                        <tr>
                            @for($i=1;$i<=8;$i++)
                                <td>
                                    @include('Component::progress-circle', ['percent' => rand(1,100),'size' => '','margin' => '', 'theme' => 'var(--primary)', 'stroke' => 'var(--secondary-15)', 'color' => 'var(--primary)', 'fw' => '500'])
                                </td>
                            @endfor
                            <td>
                                <span class="title pe-5">٪پیشرفت</span>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <div class="classic-card p-0 gap-0 tab-content" data-jsc="tabs">
                    <div class="classic-accordions-horizontal">
                        <ul class="list">
                            <li class="item active">
                                <i class="icon si-record-r"></i>
                                <div class="text">
                                    <span class="title">مدارک (آپلود الزامی است)</span>
                                    <small class="subtitle">خصوصی</small>
                                    <small class="caption">{{ FAKER('date').' - '.FAKER('date') }}</small>
                                </div>
                            </li>
                            <li class="item">
                                <i class="icon si-record-r"></i>
                                <div class="text">
                                    <span class="title">مدارک (آپلود الزامی است)</span>
                                    <small class="subtitle">خصوصی</small>
                                    <small class="caption">{{ FAKER('date').' - '.FAKER('date') }}</small>
                                </div>
                            </li>
                            <li class="item">
                                <i class="icon si-record-r"></i>
                                <div class="text">
                                    <span class="title">مدارک (آپلود الزامی است)</span>
                                    <small class="subtitle">خصوصی</small>
                                    <small class="caption">{{ FAKER('date').' - '.FAKER('date') }}</small>
                                </div>
                            </li>
                        </ul>
                        <div class="tab-content active">
                            <div class="header">
                                <span class="title">وضعیت: باز</span>
                                <span class="title">{{ 'سررسید '.FAKER('date').' ساعت '.PERSIAN_NUMBER(rand(1,24)).':۰۰' }}</span>
                                <a href="#" class="btn sm rounded btn-light-secondary mt-2">شروع ارسال</a>
                            </div>
                            <div class="content">
                                <p class="paragraph">
                                    Translation is too long to be saved
                                    به صفحه ارسال نهایی برای فعالیت اصلی دوره خوش آمدید. دستورالعمل ها به شرح زیر است:
                                    1) اگر قبلاً این کار را نکرده اید، ماژول 6 را تا صفحه 6.6.5 تکمیل کنید. این مهم است، زیرا فعالیت در صفحات پایانی منتهی به 6.6.5 به شما کمک می کند تا برای نوشتن پروپوزال خود آماده شوید.
                                    2) پیش نویس پیشنهاد خود را با استفاده از دستورالعمل های صفحه 6.6.6 آماده کنید. شما این پیش نویس را خارج از پلتفرم دوره، با استفاده از نرم افزار خود یا واژه پرداز آماده خواهید کرد. پروپوزال خود را برای داور انتخابی خود ارسال کنید.
                                    3) با داور خود (یک همکار کاری یا شبکه یا همتا از دوره) برای بحث در مورد پیشنهاد خود ملاقات کنید.
                                    4) به پلتفرم دوره بازگردید و صفحه 6.6.7 را تکمیل کنید، جایی که در مورد بازخوردی که در طول بحث خود دریافت کرده اید فکر می کنید و راه هایی را که می توانید پیشنهاد خود را بهبود بخشید شناسایی کنید.
                                    5) پیشنهاد خود را اینجا ارسال کنید. در صورت تمایل، می توانید پیش نویس اصلی خود را بر اساس بازخوردی که از بازبین خود دریافت کرده اید، اصلاح کنید. با این حال، برای اعتبار دوره نیازی به تجدید نظر نیست. پس از تکمیل فعالیت های بازتابی در صفحه 6.6.7، ارسال پیش نویس اصلی خود خوب است.
                                    برای ارسال، نام خود را در کادر متن وارد کنید و فایل خود را آپلود کنید. فایل شما باید با فرمت PDF و حجم کمتر از 2 مگابایت باشد. تمامی پروپوزال ها باید تا مهلت نهایی دوره ارسال شوند
                                    از آنجایی که می دانیم پیشنهاد شما ممکن است شامل اطلاعاتی باشد که نمی توانید یا ترجیح می دهید آن را عمومی نکنید، سند پیشنهاد شما با دیگران به اشتراک گذاشته نخواهد شد. اگر می خواهید پیشنهاد خود را با دوره به اشتراک بگذارید
                                    گوزن ها شما می توانید سند را در گروه فیس بوک دوره به اشتراک بگذارید. یا از طریق دیگر
                                    اگر قبلاً فایل PDF خود را ارسال کرده اید و نیاز به ویرایش دارید، می توانید این کار را قبل از پایان مهلت نهایی دوره با آپلود یک فایل جدید جایگزین فایل PDF اصلی خود انجام دهید. پس از پایان مهلت نهایی دوره، کلیه موارد ارسالی نهایی تلقی می شوند.
                                </p>
                            </div>
                        </div>
                        <div class="tab-content">
                            <div class="header">
                                <span class="title">وضعیت: باز</span>
                                <span class="title">{{ 'سررسید '.FAKER('date').' ساعت '.PERSIAN_NUMBER(rand(1,24)).':۰۰' }}</span>
                                <a href="#" class="btn sm rounded btn-light-secondary mt-2">شروع ارسال</a>
                            </div>
                            <div class="content">
                                <p class="paragraph">
                                    Translation is too long to be saved
                                    به صفحه ارسال نهایی برای فعالیت اصلی دوره خوش آمدید. دستورالعمل ها به شرح زیر است:
                                    1) اگر قبلاً این کار را نکرده اید، ماژول 6 را تا صفحه 6.6.5 تکمیل کنید. این مهم است، زیرا فعالیت در صفحات پایانی منتهی به 6.6.5 به شما کمک می کند تا برای نوشتن پروپوزال خود آماده شوید.
                                    2) پیش نویس پیشنهاد خود را با استفاده از دستورالعمل های صفحه 6.6.6 آماده کنید. شما این پیش نویس را خارج از پلتفرم دوره، با استفاده از نرم افزار خود یا واژه پرداز آماده خواهید کرد. پروپوزال خود را برای داور انتخابی خود ارسال کنید.
                                    3) با داور خود (یک همکار کاری یا شبکه یا همتا از دوره) برای بحث در مورد پیشنهاد خود ملاقات کنید.
                                    4) به پلتفرم دوره بازگردید و صفحه 6.6.7 را تکمیل کنید، جایی که در مورد بازخوردی که در طول بحث خود دریافت کرده اید فکر می کنید و راه هایی را که می توانید پیشنهاد خود را بهبود بخشید شناسایی کنید.
                                    5) پیشنهاد خود را اینجا ارسال کنید. در صورت تمایل، می توانید پیش نویس اصلی خود را بر اساس بازخوردی که از بازبین خود دریافت کرده اید، اصلاح کنید. با این حال، برای اعتبار دوره نیازی به تجدید نظر نیست. پس از تکمیل فعالیت های بازتابی در صفحه 6.6.7، ارسال پیش نویس اصلی خود خوب است.
                                    برای ارسال، نام خود را در کادر متن وارد کنید و فایل خود را آپلود کنید. فایل شما باید با فرمت PDF و حجم کمتر از 2 مگابایت باشد. تمامی پروپوزال ها باید تا مهلت نهایی دوره ارسال شوند
                                    از آنجایی که می دانیم پیشنهاد شما ممکن است شامل اطلاعاتی باشد که نمی توانید یا ترجیح می دهید آن را عمومی نکنید، سند پیشنهاد شما با دیگران به اشتراک گذاشته نخواهد شد. اگر می خواهید پیشنهاد خود را با دوره به اشتراک بگذارید
                                    گوزن ها شما می توانید سند را در گروه فیس بوک دوره به اشتراک بگذارید. یا از طریق دیگر
                                    اگر قبلاً فایل PDF خود را ارسال کرده اید و نیاز به ویرایش دارید، می توانید این کار را قبل از پایان مهلت نهایی دوره با آپلود یک فایل جدید جایگزین فایل PDF اصلی خود انجام دهید. پس از پایان مهلت نهایی دوره، کلیه موارد ارسالی نهایی تلقی می شوند.
                                </p>
                            </div>
                        </div>
                        <div class="tab-content">
                            <div class="header">
                                <span class="title">وضعیت: باز</span>
                                <span class="title">{{ 'سررسید '.FAKER('date').' ساعت '.PERSIAN_NUMBER(rand(1,24)).':۰۰' }}</span>
                                <a href="#" class="btn sm rounded btn-light-secondary mt-2">شروع ارسال</a>
                            </div>
                            <div class="content">
                                <p class="paragraph">
                                    Translation is too long to be saved
                                    به صفحه ارسال نهایی برای فعالیت اصلی دوره خوش آمدید. دستورالعمل ها به شرح زیر است:
                                    1) اگر قبلاً این کار را نکرده اید، ماژول 6 را تا صفحه 6.6.5 تکمیل کنید. این مهم است، زیرا فعالیت در صفحات پایانی منتهی به 6.6.5 به شما کمک می کند تا برای نوشتن پروپوزال خود آماده شوید.
                                    2) پیش نویس پیشنهاد خود را با استفاده از دستورالعمل های صفحه 6.6.6 آماده کنید. شما این پیش نویس را خارج از پلتفرم دوره، با استفاده از نرم افزار خود یا واژه پرداز آماده خواهید کرد. پروپوزال خود را برای داور انتخابی خود ارسال کنید.
                                    3) با داور خود (یک همکار کاری یا شبکه یا همتا از دوره) برای بحث در مورد پیشنهاد خود ملاقات کنید.
                                    4) به پلتفرم دوره بازگردید و صفحه 6.6.7 را تکمیل کنید، جایی که در مورد بازخوردی که در طول بحث خود دریافت کرده اید فکر می کنید و راه هایی را که می توانید پیشنهاد خود را بهبود بخشید شناسایی کنید.
                                    5) پیشنهاد خود را اینجا ارسال کنید. در صورت تمایل، می توانید پیش نویس اصلی خود را بر اساس بازخوردی که از بازبین خود دریافت کرده اید، اصلاح کنید. با این حال، برای اعتبار دوره نیازی به تجدید نظر نیست. پس از تکمیل فعالیت های بازتابی در صفحه 6.6.7، ارسال پیش نویس اصلی خود خوب است.
                                    برای ارسال، نام خود را در کادر متن وارد کنید و فایل خود را آپلود کنید. فایل شما باید با فرمت PDF و حجم کمتر از 2 مگابایت باشد. تمامی پروپوزال ها باید تا مهلت نهایی دوره ارسال شوند
                                    از آنجایی که می دانیم پیشنهاد شما ممکن است شامل اطلاعاتی باشد که نمی توانید یا ترجیح می دهید آن را عمومی نکنید، سند پیشنهاد شما با دیگران به اشتراک گذاشته نخواهد شد. اگر می خواهید پیشنهاد خود را با دوره به اشتراک بگذارید
                                    گوزن ها شما می توانید سند را در گروه فیس بوک دوره به اشتراک بگذارید. یا از طریق دیگر
                                    اگر قبلاً فایل PDF خود را ارسال کرده اید و نیاز به ویرایش دارید، می توانید این کار را قبل از پایان مهلت نهایی دوره با آپلود یک فایل جدید جایگزین فایل PDF اصلی خود انجام دهید. پس از پایان مهلت نهایی دوره، کلیه موارد ارسالی نهایی تلقی می شوند.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="classic-card tab-content">
                    <img src="{{ asset('img/demo/calendar.png') }}" alt="" class="w-100 padding-top">
                </div>
            </section>
        </section>
    </div>
@endsection

@if(auth()->user()->hasPosition('platform_owner'))
    @section('modals')
        <x-widget-manager/>
    @endsection
@endif

@section('footer')
    @include('Script::date-picker')
    @include('Script::apexcharts')
@endsection
