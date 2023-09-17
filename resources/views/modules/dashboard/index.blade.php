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
@endsection

@section('content')
    <div class="dash-content p-stable">
        <section class="parent">

            @foreach($widgets as $widget)
                <x-dynamic-component :component="$widget"/>
            @endforeach

            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item active">
                        <span class="title">دوره‌های مدرس</span>
                    </div>
                </div>
                <div class="padding-x padding-bottom">
                    <div class="table-responsive">
                        <table class="text-center hover-focus header-sm">
                            <thead>
                            <tr>
                                <th class="text-end">دوره</th>
                                <th style="width: 140px">ویرایش</th>
                                <th style="width: 140px">مشاهده</th>
                                <th style="width: 140px">لندینگ</th>
                            </tr>
                            </thead>
                            <tbody>
                            @for($i=0;$i<=4;$i++)
                                <tr>
                                    <td class="text-end">{{ FAKER('course') }}</td>
                                    <td>
                                        <a href="" class="btn-light-primary sm">
                                            <i class="si-edit-3-r"></i>
                                            ویرایش جلسات
                                        </a>
                                    </td>
                                    <td>
                                        <a href="" class="btn-light-primary sm">
                                            <i class="si-tv-r"></i>
                                            مشاهده
                                        </a>
                                    </td>
                                    <td>
                                        <a href="" class="btn-light-primary sm">
                                            <i class="si-monitor-r"></i>
                                            لندینگ دوره
                                        </a>
                                    </td>
                                </tr>
                            @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            @if(auth()->user()->hasPosition('platform_owner'))
                <div class="card-add-section justify-content-center py-5"
                     data-jsc="modal#widget-manager">
                    <i class="si-plus-r"></i><span class="title">افزودن</span>
                </div>
            @endif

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
        <button class="action-btn btn-white btn-circle si-filter-2 m-0"
                onclick="toggleClass(this, '.sticky-action','show')"></button>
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
    @include('Script::swiper')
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
