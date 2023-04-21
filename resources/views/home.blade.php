<?php

use App\Modules\Marketing\PageEditor\Entities\PageMeta;
use Illuminate\Support\Facades\Route;

$metadata = PageMeta::query()
    ->where('route_name', '=', Route::current()->getName())
    ->where('entity_type', '=', null)
    ->where('entity_id', '=', null)
    ->pluck('meta_value', 'meta_key')
    ->toArray();
?>
    <!doctype html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title') - {{ setting('brand_name_'.config('app.locale')) }}</title>
    <meta name="description" content="{{ setting('site_description') }}">
    <link rel="stylesheet" href="{{ front_asset_url('bootstrap.css') }}">
</head>
<body>
<section class="pt-5" id="portfolios">
    <div class="container">
        <div class="row">
            <div class="col-md-4 col-sm-6 col-12 mb-3">
                <div class="card h-100 border-0 justify-content-center d-flex">
                    <img data-e="image:top_image" class="{{ $metadata['top_image']->classes ?? 'card-img-top' }}"
                         src="{{ $metadata['top_image']->url ?? app_asset_url('img/logo.svg') }}" alt="{{ $metadata['top_image']->alt ?? 'Card image cap' }}">
                </div>
            </div>
            <div class="col-md-4 col-sm-6 col-12 mb-3">
                <div class="card h-100">
                    <video data-e="video:top_video" class="{{ $metadata['top_video']->classes ?? '' }}" width="{{ $metadata['top_video']->width ?? '100%' }}"
                           height="{{ $metadata['top_video']->height ?? '100%' }}" controls>
                        <source src="{{ $metadata['top_video']->src ?? front_asset_url('chaii.mp4') }}"
                                type="{{ $metadata['top_video']->type ?? 'video/mp4' }}">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="article">
    <div class="container">
        <div data-e="html:content">
            @isset($metadata['main_content']->content)
                {!! $metadata['main_content']->content !!}
            @else
                <div class="content">
                <p>همانطور که در دنیای واقعی انگلیسی به زبان بین المللی و مشترک میان افراد مختلف تبدیل شده است، در جهان فناوری و کامپیوتر هم <strong>برنامه
                        نویسی</strong> به عنوان زبان برقراری ارتباط بین ماشین و انسان درنظر گرفته شده است. در حال حاضر برنامه نویسی به یکی از پرطرفدارترین مشاغل
                    دنیا
                    تبدیل شده است.</p>
                <p>علت این محبوبیت این است که تقریبا هر کسی بدون هیچ پیشنیازی و از صفر می‌تواند به <a
                        href="https://7learn.com/blog/earning-money-with-programming">کسب
                        درآمد از برنامه نویسی</a> فکر کند. پس چه به دنبال این باشید که کدنویسی را به عنوان یک سرگرمی انتخاب کنید و چه به عنوان یک شغل جدید و یا
                    افزایش
                    درآمد فعلی خود به آن نگاه کنید، با سخت کوشی، متعهد بودن و انتخاب مسیر درست می‌توانید در زمان نسبتا کوتاهی برنامه نویسی را آموخته، در آن
                    حرفه‌ای شوید
                    و درآمد زیادی نیز از آن کسب کنید.</p>
                <p>با خواندن این مقاله با برنامه نویسی آشنا می‌شوید و حوزه‌های مختلف آن را می‌شناسید. سپس زبانهای برنامه نویسی محبوب هر حوزه را معرفی کرده و در
                    پایان
                    درمورد درآمد برنامه نویسی صحبت می‌کنیم.</p>
                <h2>برنامه نویسی چیست؟</h2>
                <p>از آنجایی که کامپیوتر تنها نوع داده صفر و یک را متوجه می‌شود اما به کارگیری این زبان برای انسان بسیار دشوار است، به برنامه نویسی نیاز داریم.
                    برای
                    توسعه و اجرای برنامه در کامپیوتر از یک زبان واسط استفاده می‌شود که به آن زبان برنامه نویسی گفته می‌شود. برنامه نویسی به معنی تبدیل
                    دستورالعمل‌های
                    کامپیوتر به فرمی است که یک ماشین می‌تواند آن را درک کند.</p>
                <p>برنامه‌ها به زبان خاصی نزدیک به زبان انسان (اغلب به زبان انگلیسی) نوشته می‌شوند تا خواندن و نوشتن را برای انسان آسان کنند. وقتی برنامه نویس
                    کدی را
                    می‌نویسد، این کد کامپایل شده و به یک فایل تبدیل می‌شود که کامپیوتر می‌تواند آن را اجرا کند. بر همین اساس، زبان‌های برنامه نویسی مختلفی به
                    وجود آمده
                    است که در این مقاله درموردشان صحبت می‌کنیم.</p>
                <h3>یک مثال از برنامه نویسی در دنیای واقعی</h3>
                <p>از ساعت هوشمند و تلفن همراه گرفته تا ماکروویو و سیستم اطفای حریق همگی با برنامه نویسی کار می‌کنند. در اصل هر وسیله هوشمندی که در اطراف خود
                    می‌بینید کدنویسی شده است. برای مثال، یک نمونه از کدنویسی را می‌توانید در آسانسورها ببینید! با زدن دکمه مربوط به هر طبقه در اصل یک کد کامپیوتری اجرا می‌شود که توسط یک برنامه نویس نوشته شده است.</p>
                </div>
            @endisset
        </div>
    </div>
</section>

<footer id="footer" class="footer bg-base-0">
    <div class="container py-4">
        <div class="row">
            <div class="col-12 col-lg">
                @isset($metadata['footer_links']->content)
                    {!! $metadata['footer_links']->content !!}
                @else
                    <ul data-e="html:footer_links" class="nav p-0 mx-n3 mb-3 mb-lg-0 d-flex flex-column flex-lg-row">
                        <li class="nav-item">
                            <a href="#" class="nav-link py-1">دانش نامه</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link py-1">نمونه کارها</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link py-1">درباره با من</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link py-1">تماس با من</a>
                        </li>
                    </ul>
                @endisset
            </div>
            <div class="col-12 col-lg-auto">
                <div class="mt-auto py-1 d-flex align-items-center">
                    <a href="#" class="text-secondary text-decoration-none d-flex align-items-center ml-3 ml-lg-0 mr-lg-3"
                       data-toggle="tooltip" title="" rel="nofollow" data-original-title="Twitter">
                        <svg xmlns="http://www.w3.org/2000/svg" class="fill-current icon-social" viewBox="0 0 24 19.5">
                            <path
                                d="M24,2.3a9,9,0,0,1-2.8.8A5.32,5.32,0,0,0,23.4.4a9.08,9.08,0,0,1-3.1,1.2A5.23,5.23,0,0,0,16.6,0a4.91,4.91,0,0,0-4.9,4.9A3.75,3.75,0,0,0,11.8,6,13.68,13.68,0,0,1,1.7.9,4.3,4.3,0,0,0,1,3.4,5,5,0,0,0,3.2,7.5,7.09,7.09,0,0,1,1,6.9V7a4.85,4.85,0,0,0,3.9,4.8,5.07,5.07,0,0,1-1.3.2,2.77,2.77,0,0,1-.9-.1,4.74,4.74,0,0,0,4.6,3.4,10,10,0,0,1-6.1,2.1A4.87,4.87,0,0,1,0,17.3a14,14,0,0,0,7.5,2.2,13.87,13.87,0,0,0,14-14V4.9A10.3,10.3,0,0,0,24,2.3"></path>
                        </svg>
                    </a>
                    <a href="#" class="text-secondary text-decoration-none d-flex align-items-center ml-3 ml-lg-0 mr-lg-3"
                       data-toggle="tooltip" title="" rel="nofollow" data-original-title="Instagram">
                        <svg xmlns="http://www.w3.org/2000/svg" class="fill-current icon-social" viewBox="0 0 18 18">
                            <path
                                d="M5,0A5,5,0,0,0,0,5v8a5,5,0,0,0,5,5h8a5,5,0,0,0,5-5V5a5,5,0,0,0-5-5ZM5,2h8a3,3,0,0,1,3,3v8a3,3,0,0,1-3,3H5a3,3,0,0,1-3-3V5A3,3,0,0,1,5,2Zm9,1a1,1,0,1,0,1,1A1,1,0,0,0,14,3ZM9,4a5,5,0,1,0,5,5A5,5,0,0,0,9,4ZM9,6A3,3,0,1,1,6,9,3,3,0,0,1,9,6Z"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <hr>
        <div class="row">
            <div class="col-12 col-lg order-2 order-lg-1">
                <div class="text-muted py-1">© 2020 زایا - کوتاه کننده لینک. زایا در زبان تبتی به معنای پیروزمند می باشد.</div>
            </div>
        </div>
    </div>
</footer>
@include('AppScript::jquery')
</body>
</html>
