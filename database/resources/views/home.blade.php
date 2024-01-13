<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

$pageMeta = Http::get(url('api/v1/marketing/page-meta/getMetadata'), [
    'route_name' => Route::current()->getName(),
    'entity_type' => null,
    'entity_id' => null,
]);
$pageMeta = json_decode($pageMeta->body(), true)['data'];
$inEditMode = request('mode') == 'edit';
?>
    <!doctype html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title') - {{ setting('brand_name_'.config('app.locale')) }}</title>
    <meta name="description" content="{{ setting('site_description') }}">
    @vite(['resources/assets/css/app.scss',
    'resources/assets/js/jquery.js',
    'resources/assets/js/app.js'])
    <link rel="dns-prefetch" id="storage_url" href="{{ base_storage_url() }}"/>
    <link rel="preconnect" href="{{ base_storage_url() }}"/>
    <link rel="stylesheet" href="{{ Vite::asset('resources/assets/css/client-common-components.scss') }}"/>

</head>
<body>
@if(! $inEditMode)
    <a href="{{ route(Route::current()->getName(), ['mode' => 'edit']) }}"
       class="page-editor-btn-icon page-editor-btn-edit-mode si-edit"></a>
@endif
<section class="pt-5" id="portfolios">
    <div class="container">
        <h1 {{ $inEditMode ? 'data-e=textarea:heedTitle' : '' }} class="mb-3">{{ $pageMeta['heedTitle']['content'] ?? 'آموزش برنامه نویسی با سون لرن' }}</h1>
        <div class="row">
            <div class="col-md-4 col-sm-6 col-12 mb-3">
                <div class="page-editor-card h-100 b-0 justify-content-center d-flex">
                    <img
                        {{ $inEditMode ? 'data-e=image:top_image' : '' }} data-mode="just-for-route" class="{{ $pageMeta['top_image']['classes'] ?? 'card-img-top' }}"
                        src="{{ isset($pageMeta['top_image']['image']) ? storage_url($pageMeta['top_image']['image']) : Vite::asset('resources/assets/img/logo.svg') }}"
                        alt="{{ $pageMeta['top_image']['alt'] ?? 'Card image cap' }}">
                </div>
            </div>
            <div class="col-md-4 col-sm-6 col-12 mb-3">
                <div class="page-editor-card h-100 w-100">
                    <video {{ $inEditMode ? 'data-e=video:top_video' : '' }} controls
                           class="{{ $pageMeta['top_video']['classes'] ?? '' }}"
                           width="{{ $pageMeta['top_video']['width'] ?? '100%' }}"
                           height="{{ $pageMeta['top_video']['height'] ?? '100%' }}">
                        <source
                            src="{{ isset($pageMeta['top_video']['video']) ? storage_url($pageMeta['top_video']['video']) : Vite::asset('resources/assets/img/demo/test.mp4') }}"
                            type="{{ $pageMeta['top_video']['type'] ?? 'video/mp4' }}">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="article mb-4">
    <div class="container">
        <div {{ $inEditMode ? 'data-e=richedit:content' : '' }}>
            @isset($pageMeta['content']['content'])
                {!! $pageMeta['content']['content'] !!}
            @else
                <div class="content">
                    <p>همانطور که در دنیای واقعی انگلیسی به زبان بین المللی و مشترک میان افراد مختلف تبدیل شده است، در
                        جهان فناوری و کامپیوتر هم <strong>برنامه
                            نویسی</strong> به عنوان زبان برقراری ارتباط بین ماشین و انسان درنظر گرفته شده است. در حال
                        حاضر برنامه نویسی به یکی از پرطرفدارترین
                        مشاغل
                        دنیا
                        تبدیل شده است.</p>
                    <p>علت این محبوبیت این است که تقریبا هر کسی بدون هیچ پیشنیازی و از صفر می‌تواند به <a
                            href="https://7learn.com/blog/earning-money-with-programming">کسب
                            درآمد از برنامه نویسی</a> فکر کند. پس چه به دنبال این باشید که کدنویسی را به عنوان یک سرگرمی
                        انتخاب کنید و چه به عنوان یک شغل جدید و
                        یا
                        افزایش
                        درآمد فعلی خود به آن نگاه کنید، با سخت کوشی، متعهد بودن و انتخاب مسیر درست می‌توانید در زمان
                        نسبتا کوتاهی برنامه نویسی را آموخته، در آن
                        حرفه‌ای شوید
                        و درآمد زیادی نیز از آن کسب کنید.</p>
                    <p>با خواندن این مقاله با برنامه نویسی آشنا می‌شوید و حوزه‌های مختلف آن را می‌شناسید. سپس زبانهای
                        برنامه نویسی محبوب هر حوزه را معرفی کرده و
                        در
                        پایان
                        درمورد درآمد برنامه نویسی صحبت می‌کنیم.</p>
                    <h2>برنامه نویسی چیست؟</h2>
                    <p>از آنجایی که کامپیوتر تنها نوع داده صفر و یک را متوجه می‌شود اما به کارگیری این زبان برای انسان
                        بسیار دشوار است، به برنامه نویسی نیاز
                        داریم.
                        برای
                        توسعه و اجرای برنامه در کامپیوتر از یک زبان واسط استفاده می‌شود که به آن زبان برنامه نویسی گفته
                        می‌شود. برنامه نویسی به معنی تبدیل
                        دستورالعمل‌های
                        کامپیوتر به فرمی است که یک ماشین می‌تواند آن را درک کند.</p>
                    <p>برنامه‌ها به زبان خاصی نزدیک به زبان انسان (اغلب به زبان انگلیسی) نوشته می‌شوند تا خواندن و نوشتن
                        را برای انسان آسان کنند. وقتی برنامه
                        نویس
                        کدی را
                        می‌نویسد، این کد کامپایل شده و به یک فایل تبدیل می‌شود که کامپیوتر می‌تواند آن را اجرا کند. بر
                        همین اساس، زبان‌های برنامه نویسی مختلفی
                        به
                        وجود آمده
                        است که در این مقاله درموردشان صحبت می‌کنیم.</p>
                    <h3>یک مثال از برنامه نویسی در دنیای واقعی</h3>
                    <p>از ساعت هوشمند و تلفن همراه گرفته تا ماکروویو و سیستم اطفای حریق همگی با برنامه نویسی کار
                        می‌کنند. در اصل هر وسیله هوشمندی که در اطراف
                        خود
                        می‌بینید کدنویسی شده است. برای مثال، یک نمونه از کدنویسی را می‌توانید در آسانسورها ببینید! با
                        زدن دکمه مربوط به هر طبقه در اصل یک کد
                        کامپیوتری اجرا می‌شود که توسط یک برنامه نویس نوشته شده است.</p>
                </div>
            @endisset
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="col-12 hero-content">
            <div class="row">
                <div class="col-lg-5">
                    <div class="content-timeline">
                        <div {{ $inEditMode ? 'data-e=html:modam_badge' : '' }}>
                            @isset($pageMeta['modam_badge']['content'])
                                {!! $pageMeta['modam_badge']['content'] !!}
                            @else
                                <span class="subtitle-badge">بیش از ۱۰۰۰۰ دانشجو با مادام کیک همراه شدند!</span>
                            @endisset
                        </div>
                        <div {{ $inEditMode ? 'data-e=html:modam_title' : '' }}>
                            @isset($pageMeta['modam_title']['content'])
                                {!! $pageMeta['modam_title']['content'] !!}
                            @else
                                <h1 class="title d-block d-lg-flex">فاصله شما تا دنیای
                                    <span class="sm fix-in-lg">کیک های خوشمزه یک کلیکه!</span>
                                </h1>
                            @endisset
                        </div>
                        <div {{ $inEditMode ? 'data-e=html:modam_btn' : '' }}>
                            @isset($pageMeta['modam_btn']['content'])
                                {!! $pageMeta['modam_btn']['content'] !!}
                            @else
                                <a href="https://new.madamcakes.com/courses" class="btn-primary sm">مشاهده دوره ها</a>
                            @endisset
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 col-md-6">
                    <img
                        {{ $inEditMode ? 'data-e=image:modam_image' : '' }} class="{{ $pageMeta['modam_image']['classes'] ?? 'thumbnail d-none d-lg-block' }}"
                        src="{{ isset($pageMeta['modam_image']['image']) ? storage_url($pageMeta['modam_image']['image']) : 'https://new.madamcakes.com/assets/img/hero/home-thumbnail.png' }}"
                        alt="{{ $pageMeta['modam_image']['alt'] ?? 'Madam Cakes' }}">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- @include('Script::jquery')
@include('Script::jss') --}}
@if($inEditMode)
    @include('Script::page-editor')
@endif
</body>
</html>
