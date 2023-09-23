@extends('layouts.base')
@section('title', $dashboard->title)
@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard'=>true])
        @slot('items', [$dashboard->title])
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
        </section>
    </div>
@endsection

@section('footer')
    @include('Script::date-picker')
    @include('Script::apexcharts')
@endsection
