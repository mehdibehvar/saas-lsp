@extends('layouts.base')

@section('title', 'داشبورد')

@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard'=>true])
        @slot('items', ['داشبورد'])
    @endcomponent
@endsection
@section('header')
    <link rel="stylesheet" href="{{ asset('css/custom/hlms/style.min.css') }}">
    <style>
        .swiper {
            width: 100%;
            height: 100%;
        }

        .swiper-slide {
            text-align: center;
            font-size: 18px;
            background: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .swiper-slide img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: var(--base-radius);
        }
    </style>
    @include('Script::swiper')
@endsection

@section('content')
    <div class="dash-content p-stable">
        <section class="parent">

            <section class="overflow-hidden hoverable">
                <a href="">
                    <img src="{{ asset('img/demo/banner-sm-height.png') }}" alt="">
                </a>
            </section>

            <!-- Swiper -->
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <a href="#">
                            <img src="{{ asset('img/demo/banner-lg-height.png') }}" alt="">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#">
                            <img src="{{ asset('img/demo/banner-lg-height.png') }}" alt="">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#">
                            <img src="{{ asset('img/demo/banner-lg-height.png') }}" alt="">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#">
                            <img src="{{ asset('img/demo/banner-lg-height.png') }}" alt="">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#">
                            <img src="{{ asset('img/demo/banner-lg-height.png') }}" alt="">
                        </a>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>

            @foreach($widgets as $widget)
                <x-dynamic-component :component="$widget"/>
            @endforeach

            @if(auth()->user()->hasPosition('platform_owner'))
                <div class="card-add-section justify-content-center py-5"
                     data-jsc="modal#widget-manager">
                    <i class="si-plus-r"></i><span class="title">افزودن</span>
                </div>
            @endif

            <section data-jsc="tabs">
                <div class="header p-0 card-info sticky-header">
                    <div class="tab item active">
                        <span class="title">آخرین تیکت‌های من</span>
                    </div>
                    <div class="tab item">
                        <span class="title">سوالات دوره‌های من</span>
                    </div>
                    <div class="tab item">
                        <span class="title">نظرات</span>
                    </div>
                </div>
                <div class="tab-content active">
                    @for($i=0;$i<=3;$i++)
                        <a href="http://lsp.mg/support/topic/1/screen" class="list-row">
                            <div class="content">

                                <div class="scrollable">
                                    <div class="info {{ $i % 2 == 0 ? 'resolved' : '' }}">
                                        <span class="title">{{ to_persian(rand(0,5)) }}</span>
                                        <span class="subtitle">پاسخ</span>
                                    </div>
                                    <div class="list-col full">
                                        <span class="title md">{{ FAKER('question') }}</span>
                                        <small class="subtitle">
                                            <img class="avatar sm d-none d-sm-inline" title="{{ FAKER('full_name') }}" src="{{ asset('img/demo/avatar/'.FAKER('avatar')) }}">
                                            {{ FAKER('full_name') }}
                                        </small>
                                    </div>
                                </div>
                                <span class="subtitle d-none d-lg-flex" title="{{ FAKER('full_name') }}">
                                    {{ FAKER('date') }}
                                    <img class="avatar sm left" src="{{ asset('img/demo/avatar/'.FAKER('avatar')) }}">
        </span>
                                <div class="list-col ltr md-fit">
            <span class="badge-secondary-light w-md-100 w-fit">
                <i class="si-folder-open py-2 py-md-0"></i>
                <span class="d-none d-md-inline">باز شده</span>
            </span>
                                </div>
                            </div>
                        </a>
                    @endfor
                </div>
                <div class="tab-content">
                    @for($i=0;$i<=7;$i++)
                        <a href="http://lsp.mg/support/topic/1/screen" class="list-row">
                            <div class="content">

                                <div class="scrollable">
                                    <div class="info {{ $i % 2 == 0 ? 'resolved' : '' }}">
                                        <span class="title">{{ to_persian(rand(0,5)) }}</span>
                                        <span class="subtitle">پاسخ</span>
                                    </div>
                                    <div class="list-col full">
                                        <span class="title md">{{ FAKER('question') }}</span>
                                        <small class="subtitle">
                                            <img class="avatar sm d-none d-sm-inline" title="{{ FAKER('full_name') }}" src="{{ asset('img/demo/avatar/'.FAKER('avatar')) }}">
                                            {{ FAKER('full_name') }}
                                        </small>
                                    </div>
                                </div>
                                <span class="subtitle d-none d-lg-flex" title="{{ FAKER('full_name') }}">
                                    {{ FAKER('date') }}
                                    <img class="avatar sm left" src="{{ asset('img/demo/avatar/'.FAKER('avatar')) }}">
        </span>
                                <div class="list-col ltr md-fit">
            <span class="badge-secondary-light w-md-100 w-fit">
                <i class="si-folder-open py-2 py-md-0"></i>
                <span class="d-none d-md-inline">باز شده</span>
            </span>
                                </div>
                            </div>
                        </a>
                    @endfor
                </div>
                <div class="tab-content">
                    @for($i=0;$i<=7;$i++)
                            <?php
                            $rate = rand(1,5);
                            $icon = '';
                            if($rate == 1){
                                $icon = '<i class="icon si-emotion-happy text-success-70"></i>';
                            }
                            else if($rate == 2){
                                $icon = '<i class="icon si-emotion-neutral text-danger-70"></i>';
                            }
                            else if($rate == 3){
                                $icon = '<i class="icon si-emotion-sad text-warning-70"></i>';
                            }
                            else if($rate == 4){
                                $icon = '<i class="icon si-emotion-smile text-primary-70"></i>';
                            }
                            else if($rate == 5){
                                $icon = '<i class="icon si-emotion-smile text-secondary-70"></i>';
                            }
                            ?>
                        <a href="http://lsp.mg/support/topic/1/screen" class="list-row">
                            <div class="content">
                                <img class="avatar lg" title="{{ FAKER('full_name') }}" src="{{ asset('img/demo/avatar/'.FAKER('avatar')) }}">
                                <div class="scrollable">
                                    <div class="list-col full">
                                        <span class="title md">{{ FAKER('full_name') }}</span>
                                        <small class="subtitle">
                                            {{ FAKER('feedback') }}
                                        </small>
                                    </div>
                                </div>
                                {!! $icon !!}
                            </div>
                        </a>
                    @endfor
                </div>
                <div class="tab-content">
                    @for($i=0;$i<=7;$i++)
                            <?php
                                $rate = rand(1,5);
                            $icon = '';
                            if($rate == 1){
                                $icon = '<i class="si-emotion-happy fs-30 text-success-70"></i>';
                            }
                            else if($rate == 2){
                                $icon = '<i class="si-emotion-neutral fs-30 text-danger-70"></i>';
                            }
                            else if($rate == 3){
                                $icon = '<i class="si-emotion-sad fs-30 text-warning-70"></i>';
                            }
                            else if($rate == 4){
                                $icon = '<i class="si-emotion-smile fs-30 text-primary-70"></i>';
                            }
                            else if($rate == 5){
                                $icon = '<i class="si-emotion-smile fs-30 text-secondary-70"></i>';
                            }
                            ?>
                        <div class="col-lg-3">
                            <div class="list-row mb-0 h-100">
                                <div class="content flex-column justify-content-center align-items-center text-center h-100" style="gap: calc(var(--base-gutter) / 2)">
                                    <img class="avatar lg" src="{{ asset('img/demo/avatar/'.FAKER('avatar')) }}"
                                         alt="{{ FAKER('full_name') }}">
                                    <span class="t-title">{{ FAKER('full_name') }}</span>
                                    <small class="t-subtitle">{{ FAKER('date') }}</small>
                                    <div class="actions">{!! $icon !!}</div>
                                </div>
                            </div>
                        </div>

                    @endfor
                </div>
            </section>


            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="tab active">
                        <span class="title">آخرین مشاهدات آموزشی</span>
                    </div>
                </div>
                <div class="padding">
                    <div class="row align-items-stretch">
                        <div class="col-xxl-4 col-sm-6">
                            <div class="card bg-primary-10 pb-0 gap-3 overflow-hidden border-radius-base">
                                <div class="header bg-primary-10 pb-0">
                                    {{ FAKER('course') }}
                                </div>
                                <div>
                                    <div class="row justify-content-between align-items-center">
                                        <div class="col-6">
                                            <a href="#" class="btn-primary sm w-100">
                                                <i class="fs-18 si-menu-r"></i>
                                                سرفصل‌ها
                                            </a>
                                        </div>
                                        <div class="col-6">
                                            <a href="#" class="btn sm w-100">
                                                <i class="fs-18 si-play-circle"></i>
                                                ادامه‌دوره
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer flex-column bg-primary-15 padding-y align-items-start">
                                    <span class="subtitle pb-2">{{ 'میزان پیشرفت من: ('.to_persian(rand(1,100)).'٪)' }}</span>
                                    <div class="progress lg bg-white">
                                        <span style="width:{{ rand(1,100).'%' }}"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-4 col-sm-6">
                            <div class="card bg-primary-10 pb-0 gap-3 overflow-hidden border-radius-base">
                                <div class="header bg-primary-10 pb-0">
                                    {{ FAKER('course') }}
                                </div>
                                <div>
                                    <div class="row justify-content-between align-items-center">
                                        <div class="col-6">
                                            <a href="#" class="btn-primary sm w-100">
                                                <i class="fs-18 si-menu-r"></i>
                                                سرفصل‌ها
                                            </a>
                                        </div>
                                        <div class="col-6">
                                            <a href="#" class="btn sm w-100">
                                                <i class="fs-18 si-play-circle"></i>
                                                ادامه‌دوره
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer flex-column bg-primary-15 padding-y align-items-start">
                                    <span class="subtitle pb-2">{{ 'میزان پیشرفت من: ('.to_persian(rand(1,100)).'٪)' }}</span>
                                    <div class="progress lg bg-white">
                                        <span style="width:{{ rand(1,100).'%' }}"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-4">
                            <div class="card-add-section secondary flex-xxl-column justify-content-center">
                                <i class="si-play-circle-r"></i>
                                <span class="title">۷ دوره دیگر</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="tab active">
                        <span class="title">آخرین مشاهدات آموزشی</span>
                    </div>
                </div>
                <div class="padding">
                    <div class="row align-items-stretch">
                        <div class="col-xxl-4 col-sm-6">
                            <div class="card bg-secondary-10 pb-0 gap-3 overflow-hidden border-radius-base">
                                <div class="header bg-secondary-10 pb-0">
                                    {{ FAKER('course') }}
                                </div>
                                <div>
                                    <div class="row justify-content-between align-items-center">
                                        <div class="col-6">
                                            <a href="#" class="btn-secondary sm w-100">
                                                <i class="fs-18 si-menu-r"></i>
                                                سرفصل‌ها
                                            </a>
                                        </div>
                                        <div class="col-6">
                                            <a href="#" class="btn sm w-100">
                                                <i class="fs-18 si-play-circle"></i>
                                                ادامه‌دوره
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer flex-column bg-secondary-15 padding-y align-items-start">
                                    <span class="subtitle pb-2">{{ 'میزان پیشرفت من: ('.to_persian(rand(1,100)).'٪)' }}</span>
                                    <div class="progress lg bg-secondary-30">
                                        <span class="bg-secondary" style="width:{{ rand(1,100).'%' }}"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-4 col-sm-6">
                            <div class="card bg-secondary-10 pb-0 gap-3 overflow-hidden border-radius-base">
                                <div class="header bg-secondary-10 pb-0">
                                    {{ FAKER('course') }}
                                </div>
                                <div>
                                    <div class="row justify-content-between align-items-center">
                                        <div class="col-6">
                                            <a href="#" class="btn-secondary sm w-100">
                                                <i class="fs-18 si-menu-r"></i>
                                                سرفصل‌ها
                                            </a>
                                        </div>
                                        <div class="col-6">
                                            <a href="#" class="btn sm w-100">
                                                <i class="fs-18 si-play-circle"></i>
                                                ادامه‌دوره
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer flex-column bg-secondary-15 padding-y align-items-start">
                                    <span class="subtitle pb-2">{{ 'میزان پیشرفت من: ('.to_persian(rand(1,100)).'٪)' }}</span>
                                    <div class="progress lg bg-secondary-30">
                                        <span class="bg-secondary" style="width:{{ rand(1,100).'%' }}"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-4">
                            <div class="card-add-section secondary flex-xxl-column justify-content-center">
                                <i class="si-play-circle-r"></i>
                                <span class="title">۷ دوره دیگر</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


        </section>
    </div>
@endsection

@section('modals')
    @if(auth()->user()->hasPosition('platform_owner'))
        <x-widget-manager/>
    @endif
@endsection

@section('footer')
    <div class="sticky-action">
        <button class="action-btn btn-white btn-circle si-filter-2 m-0" onclick="toggleClass(this, '.sticky-action','show')"></button>
        <div class="action-content card">
            <div class="card-info">
                <div class="tab active">
                    <span class="title">فیلتر کردن نمودارها</span>
                </div>
            </div>
            <div>
                <div class="d-flex flex-column gap-1">
                    <div class="input-group sm">
                        <label class="bg-transparent flex-grow-1 min-w-fit cursor-pointer">
                            <input type="radio" name="order" value="day"> روزانه
                        </label>
                        <label class="bg-transparent flex-grow-1 min-w-fit cursor-pointer">
                            <input type="radio" name="order" value="day"> ماهانه
                        </label>
                    </div>
                    <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                    <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                    <button class="btn-primary sm w-100 mt-3">نمایش اطلاعات</button>
                </div>
            </div>
        </div>
    </div>
    @include('Script::date-picker')
    @include('Script::apexcharts')
    <script>
        var swiper = new Swiper(".mySwiper", {
            spaceBetween: 30,
            centeredSlides: true,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });
    </script>
@endsection
