@extends('layouts.base')

@section('title', 'پیگیری‌های ')

@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard' => true])
        @slot('items', [route('dashboard') => 'داشبورد', 'پیگیری‌های '])
    @endcomponent
@endsection

@section('content')
    <div class="dash-content p-stable">
        <section class="parent">
            <section class="px-0">
                <div class="header bg-primary-10 py-0 pe-0 ps-2">
                    <div class="dropdown card-info d-md-none">
                        <div class="item active select dropdown-arrow">
                <span class="title fw-900 ps-2">
                    جشنواره
                    <span class="xs badge-primary bg-primary-30 rounded me-2">۱۱</span>
                </span>
                        </div>
                        <div class="menu">
                            <a href="https://panel.blue.mg/core/bpms/workflow/1/screen?menu=crm">
                                قیف فروش اصلی
                                <span class="xs badge-primary bg-primary-30 rounded me-auto">۲</span>
                            </a>
                            <a href="https://panel.blue.mg/core/bpms/workflow/2/screen?menu=crm">
                                سبد رها شده
                                <span class="xs badge-primary bg-primary-30 rounded me-auto">۷</span>
                            </a>
                        </div>
                    </div>
                    <div class="card-info d-none d-md-flex w-100">
                        <span class="item me-auto">
                            <span class="title fw-700">
                                همه
                                <span class="xs badge-primary bg-primary-30 rounded me-2">
                                    {{ to_persian(rand(1,10)) }}
                                </span>
                            </span>
                        </span>
                        <span class="item">
                            <span class="title fw-700">
                                ماه
                                <span class="xs badge-primary bg-primary-30 rounded me-2">
                                    {{ to_persian(rand(1,10)) }}
                                </span>
                            </span>
                        </span>
                        <span class="item active bg-primary-20">
                            <span class="title fw-700">
                                هفته
                                <span class="xs badge-primary bg-primary-30 rounded me-2">
                                    {{ to_persian(rand(1,10)) }}
                                </span>
                            </span>
                        </span>
                        <span class="item">
                            <span class="title fw-700">
                                فردا
                                <span class="xs badge-primary bg-primary-30 rounded me-2">
                                    {{ to_persian(rand(1,10)) }}
                                </span>
                            </span>
                        </span>
                        <span class="item">
                            <span class="title fw-700">
                                امروز
                                <span class="xs badge-primary bg-primary-30 rounded me-2">
                                    {{ to_persian(rand(1,10)) }}
                                </span>
                            </span>
                        </span>
                        <span class="item" style="--color-active: var(--danger)">
                            <i class="icon si-clock-zzz-r"></i>
                            <span class="title fw-700">
                                عقب افتاده
                                <span class="xs badge-danger rounded me-2">
                                    {{ to_persian(rand(1,10)).'/'.to_persian(rand(20,40)) }}
                                </span>
                            </span>
                        </span>
                    </div>
                </div>
                <div class="content bg-primary-13 padding">
                    <div class="row align-items-center g-2">
                        <div class="col-lg-12">
                            <div class="progress lg mt-4 bg-white" style="--w: 55%">
                                <div class="bg-primary-50"></div>
                                <div class="tooltip">
                                    ۵۵٪
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7 d-flex align-items-center gap-3">
                            <button class="btn-light-primary sm btn-circle dropdown right">
                                <i class="si-menu-r"></i>
                                <span class="menu xl">
                                    @for($i=0;$i<=3;$i++)
                                        <span>
                                        <img class="avatar xl" src="{{ asset('img/demo/avatar/'.rand(1,10).'.png') }}" alt="">
                                        <span class="d-flex flex-column align-items-start">
                                            <span class="title fw-600">{{ FAKER('full_name') }} <span class="text-secondary-60">({{ FAKER('course') }})</span></span>
                                            <span class="subtitle pt-2">۳۲۹۹۰۰۰ تومان - ۲۳ فروردین ۱۴۰۲</span>
                                        </span>
                                    </span>
                                    @endfor
                                </span>
                            </button>
                            <span class="t-title">
                                ۳ فروش موفق
                                </span>
                            <span class="t-subtitle">
                                ۲۷.۳ میلیون تومان
                            </span>
                        </div>
                        <div class="col-lg-5 d-flex justify-content-end">
                            <span class="t-title">
                                <i class="icon si-clipboard-text-r"></i>
                                ۱۰ تسک دیگه برای امروز داری ...
                            </span>
                        </div>
                        <div class="col-12">
                            <div class="line-separator h-fit m-0 p-0 mt-4" style="--line-separator-border: var(--primary-30)"></div>
                            <div class="board-list-card task-item mt-4 " data-jsc="ajax-request" data-after-success="replace" data-target="#task-details" data-ajax="">
                                <div class="header padding-s">
                                    <div class="avatar-info xl">
                                        <img class="avatar" src="https://www.gravatar.com/avatar/40bbde0e1bf5643f1d7a5c73031eeaa5.jpg?s=80&amp;d=mp&amp;r=g" alt="سیستم">
                                        <img src="https://panel.blue.mg/img/icons/verify.svg" class="info bg-transparent">
                                    </div>
                                    <div class="d-flex flex-column gap-3 py-2">
                                        <span class="title md fw-700 lh-1">{{ FAKER('full_name') }}</span>
                                        <small class="subtitle lh-1">الگوهای طراحی حرفه ای - PHP</small>
                                    </div>

                                    <div class="board-badge md bg-secondary-7 text-secondary-85 me-auto">
                                        <span class="pe-1 text-secondary-70">۰</span>
                                        <i class="si-call-calling-r"></i>
                                    </div>
                                    <small class="board-badge md bg-primary-7 text-primary-85">
                                        متوسط
                                    </small>
                                    <div class="board-badge md bg-danger-7 text-danger-85">
                                        ۴ هفته پیش
                                    </div>
                                </div>
                                <div class="content">
                                    <div class="padding row flex-row">
                                        <div class="col-lg-6">
                                            <p class="paragraph md pt-3">با شخص تماس گرفتم و گفت توان پرداخت یکجا مبلغ دوره را ندارد</p>
                                        </div>
                                        <div class="col-lg-6 d-flex flex-column bg-secondary-3 border-radius-base padding">
                                            <span class="paragraph md fw-70"><span class="text-secondary">سن:</span> ۱۲</span>
                                            <span class="paragraph md fw-700"><span class="text-secondary">نظر شما چیست:</span> خیلی ممنونم بنظرم دوره خیلی خوبی باشه</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <div class="row align-items-center padding">
                                        <div class="col-lg-6">
                                            <div class="workflow-states without-icon">
                                        <span style="--theme: var(--primary-20)" data-tooltip="لقمان آوند">
                                            <img src="{{ asset('img/demo/avatar/1.png') }}" alt="" class="avatar">
                                        </span>
                                                <span style="--theme: var(--secondary-20)">
                                            قیف فروش اصلی
                                        </span>
                                                <span style="--theme: rgb(241, 188, 188)">
                                            ناموفق
                                        </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 d-flex justify-content-end">
                                            <div class="board-badge md bg-secondary-7 text-secondary-70 me-auto">
                                                {{ to_persian(FAKER('email')) }}
                                                <i class="si-email-r"></i>
                                            </div>
                                            <div class="board-badge md bg-secondary-7 text-secondary-70 me-3">
                                                {{ to_persian(FAKER('mobile')) }}
                                                <i class="si-smartphone-r"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="board-btn square dropdown left">
                                    <i class="si-copy-r"></i>
                                    <div class="menu" style="width: 250px">
                                        <div class="sm ltr">
                                            <span class="truncate">
                                                <span>شناسه کاربر: </span>
                                                <span>28636</span>
                                            </span>
                                            <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="28636"></i>
                                        </div>
                                        <div class="sm ltr">
                                            <span class="truncate">۰۹۱۲۵۰۲۹۵۶۴</span>
                                            <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="09125029564"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="board-list-card task-item mt-4 collapsed op-70 hover-op-1" data-jsc="ajax-request" data-after-success="replace" data-target="#task-details" data-ajax="">
                                <div class="header ps-2">
                                    <div class="avatar-info xl">
                                        <img class="avatar" src="https://www.gravatar.com/avatar/40bbde0e1bf5643f1d7a5c73031eeaa5.jpg?s=80&amp;d=mp&amp;r=g" alt="سیستم">
                                        <img src="https://panel.blue.mg/img/icons/verify.svg" class="info bg-transparent">
                                    </div>
                                    <div class="d-flex flex-column gap-3 py-2">
                                        <span class="title md fw-700 lh-1">{{ FAKER('full_name') }}</span>
                                        <small class="subtitle lh-1">الگوهای طراحی حرفه ای - PHP</small>
                                    </div>

                                    <div class="board-badge md bg-secondary-7 text-secondary-85 me-auto">
                                        <span class="pe-1 text-secondary-70">۰</span>
                                        <i class="si-call-calling-r"></i>
                                    </div>
                                    <small class="board-badge md bg-primary-7 text-primary-85">
                                        متوسط
                                    </small>
                                    <div class="board-badge md bg-danger-7 text-danger-85">
                                        ۴ هفته پیش
                                    </div>
                                    <button class="sm btn-circle si-chevron-down-r btn-light-secondary transition" onclick="$(this).toggleClass('rotate-180');$(this).closest('.board-list-card').toggleClass('collapsed op-70')"></button>
                                </div>
                                <div class="content">
                                    <div class="padding row flex-row">
                                        <div class="col-lg-6">
                                            <p class="paragraph md pt-3">با شخص تماس گرفتم و گفت توان پرداخت یکجا مبلغ دوره را ندارد</p>
                                        </div>
                                        <div class="col-lg-6 d-flex flex-column bg-secondary-3 border-radius-base padding">
                                            <span class="paragraph md fw-70"><span class="text-secondary">سن:</span> ۱۲</span>
                                            <span class="paragraph md fw-700"><span class="text-secondary">نظر شما چیست:</span> خیلی ممنونم بنظرم دوره خیلی خوبی باشه</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <div class="row align-items-center padding">
                                        <div class="col-lg-6">
                                            <div class="workflow-states without-icon">
                                        <span style="--theme: var(--primary-20)" data-tooltip="لقمان آوند">
                                            <img src="{{ asset('img/demo/avatar/1.png') }}" alt="" class="avatar">
                                        </span>
                                                <span style="--theme: var(--secondary-20)">
                                            قیف فروش اصلی
                                        </span>
                                                <span style="--theme: rgb(241, 188, 188)">
                                            ناموفق
                                        </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 d-flex justify-content-end">
                                            <div class="board-badge md bg-secondary-7 text-secondary-70 me-auto">
                                                {{ to_persian(FAKER('email')) }}
                                                <i class="si-email-r"></i>
                                            </div>
                                            <div class="board-badge md bg-secondary-7 text-secondary-70 me-3">
                                                {{ to_persian(FAKER('mobile')) }}
                                                <i class="si-smartphone-r"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="board-btn square dropdown left">
                                    <i class="si-copy-r"></i>
                                    <div class="menu" style="width: 250px">
                                        <div class="sm ltr">
                                            <span class="truncate">
                                                <span>شناسه کاربر: </span>
                                                <span>28636</span>
                                            </span>
                                            <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="28636"></i>
                                        </div>
                                        <div class="sm ltr">
                                            <span class="truncate">۰۹۱۲۵۰۲۹۵۶۴</span>
                                            <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="09125029564"></i>
                                        </div>
                                    </div>
                                </div>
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

@push('scripts')
    @include('Script::date-picker')
@endpush
