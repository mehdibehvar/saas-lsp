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

            <section class="card-info bg-primary-10 flex-row gap-0 overflow-hidden">
                <div class="tab item active hover-action">
                    <span class="title fw-900">داشبورد مدیریت</span>
                    <span class="ha-show position-absolute h-100 w-100 end-0 d-flex align-items-center justify-content-end" style="background: linear-gradient(90deg, rgba(248,248,249,1) 33%, rgba(248,248,249,0) 100%);">
                        <a href="#" class="btn-circle xs si-pin-r m-0 ms-2"></a>
                        <a href="#" class="btn-circle xs si-edit-3-r m-0 ms-3"></a>
                    </span>
                </div>
                <div class="tab item hover-action">
                    <span class="title fw-400">داشبورد مدرس</span>
                    <span class="ha-show position-absolute h-100 w-100 end-0 d-flex align-items-center justify-content-end" style="background: linear-gradient(90deg, rgba(248,248,249,1) 33%, rgba(248,248,249,0) 100%);">
                        <a href="#" class="btn-circle xs si-pin-r m-0 ms-2"></a>
                        <a href="#" class="btn-circle xs si-edit-3-r m-0 ms-3"></a>
                    </span>
                </div>
                <div class="tab item hover-action">
                    <span class="title fw-400">داشبورد کاربری</span>
                    <span class="ha-show position-absolute h-100 w-100 end-0 d-flex align-items-center justify-content-end" style="background: linear-gradient(90deg, rgba(248,248,249,1) 33%, rgba(248,248,249,0) 100%);">
                        <a href="#" class="btn-circle xs si-pin-r m-0 ms-2"></a>
                        <a href="#" class="btn-circle xs si-edit-3-r m-0 ms-3"></a>
                    </span>
                </div>
                <a href="#" class="btn-circle transparent si-plus-r me-auto ms-2"></a>
            </section>
            @foreach($widgets as $widget)
                <x-dynamic-component :component="$widget"/>
            @endforeach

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
