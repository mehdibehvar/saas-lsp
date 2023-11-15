@extends('layouts.base')
@section('title', $dashboard->title)
@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard'=>true])
        @slot('items', [$dashboard->title])
    @endcomponent
@endsection
@section('header')
    <link rel="stylesheet" href="{{ Vite::asset('resources/assets/css/custom/hlms/style.scss') }}">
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

            <x-dashboard-selector :current="$dashboard->slug"/>

            @foreach($widgets as $widget)
{{--                <x-dynamic-component :component="$widget"/>--}}
                <v-widget-manager url="{{route('dashboard.widget', ['widget' => $widget])}}"></v-widget-manager>
            @endforeach
        </section>
    </div>
@endsection

@section('footer')
    <div class="sticky-action">
        <button class="action-btn btn-white btn-circle si-filter-2 m-0"></button>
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
                            <input type="radio" name="order" value="day" checked> روزانه
                        </label>
                        <label class="bg-transparent flex-grow-1 min-w-fit cursor-pointer">
                            <input type="radio" name="order" value="day"> ماهانه
                        </label>
                    </div>
                    <input type="text" name="" class="datepicker sm ltr text-center" placeholder="تاریخ شروع">
                    <input type="text" name="" class="datepicker sm ltr text-center" placeholder="تاریخ پایان">
                    <button class="btn-primary sm w-100 mt-3">نمایش اطلاعات</button>
                </div>
            </div>
        </div>
    </div>
    @include('Script::date-picker')
    @include('Script::apexcharts')
    @include('Script::swiper')
    @include("Script::vitejs")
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
