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
    <link rel="stylesheet" href="<?=app_asset_url('css/style.css')?>">
    <style>
        .data-e {
            position: relative;
        }

        .data-e {
            position: absolute;
            top: 10px;
            left: 10px;
            cursor: pointer;
            background: #aaa;
            padding: 0 5px;
            border-radius: 4px;
            z-index: 999;
            width: auto;
            height: auto;
        }

        #editor {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            height: 100%;
            width: 350px;
            background: #fff;
            z-index: 999999;
            -webkit-box-shadow: 0 19px 38px 0 rgba(0, 19, 118, .07);
            -o-box-shadow: 0 19px 38px 0 rgba(0, 19, 118, .07);
            -moz-box-shadow: 0 19px 38px 0 rgba(0, 19, 118, .07);
        }
    </style>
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
                            نویسی</strong> به عنوان زبان برقراری ارتباط بین ماشین و انسان درنظر گرفته شده است. در حال حاضر برنامه نویسی به یکی از پرطرفدارترین
                        مشاغل
                        دنیا
                        تبدیل شده است.</p>
                    <p>علت این محبوبیت این است که تقریبا هر کسی بدون هیچ پیشنیازی و از صفر می‌تواند به <a
                            href="https://7learn.com/blog/earning-money-with-programming">کسب
                            درآمد از برنامه نویسی</a> فکر کند. پس چه به دنبال این باشید که کدنویسی را به عنوان یک سرگرمی انتخاب کنید و چه به عنوان یک شغل جدید و
                        یا
                        افزایش
                        درآمد فعلی خود به آن نگاه کنید، با سخت کوشی، متعهد بودن و انتخاب مسیر درست می‌توانید در زمان نسبتا کوتاهی برنامه نویسی را آموخته، در آن
                        حرفه‌ای شوید
                        و درآمد زیادی نیز از آن کسب کنید.</p>
                    <p>با خواندن این مقاله با برنامه نویسی آشنا می‌شوید و حوزه‌های مختلف آن را می‌شناسید. سپس زبانهای برنامه نویسی محبوب هر حوزه را معرفی کرده و
                        در
                        پایان
                        درمورد درآمد برنامه نویسی صحبت می‌کنیم.</p>
                    <h2>برنامه نویسی چیست؟</h2>
                    <p>از آنجایی که کامپیوتر تنها نوع داده صفر و یک را متوجه می‌شود اما به کارگیری این زبان برای انسان بسیار دشوار است، به برنامه نویسی نیاز
                        داریم.
                        برای
                        توسعه و اجرای برنامه در کامپیوتر از یک زبان واسط استفاده می‌شود که به آن زبان برنامه نویسی گفته می‌شود. برنامه نویسی به معنی تبدیل
                        دستورالعمل‌های
                        کامپیوتر به فرمی است که یک ماشین می‌تواند آن را درک کند.</p>
                    <p>برنامه‌ها به زبان خاصی نزدیک به زبان انسان (اغلب به زبان انگلیسی) نوشته می‌شوند تا خواندن و نوشتن را برای انسان آسان کنند. وقتی برنامه
                        نویس
                        کدی را
                        می‌نویسد، این کد کامپایل شده و به یک فایل تبدیل می‌شود که کامپیوتر می‌تواند آن را اجرا کند. بر همین اساس، زبان‌های برنامه نویسی مختلفی
                        به
                        وجود آمده
                        است که در این مقاله درموردشان صحبت می‌کنیم.</p>
                    <h3>یک مثال از برنامه نویسی در دنیای واقعی</h3>
                    <p>از ساعت هوشمند و تلفن همراه گرفته تا ماکروویو و سیستم اطفای حریق همگی با برنامه نویسی کار می‌کنند. در اصل هر وسیله هوشمندی که در اطراف
                        خود
                        می‌بینید کدنویسی شده است. برای مثال، یک نمونه از کدنویسی را می‌توانید در آسانسورها ببینید! با زدن دکمه مربوط به هر طبقه در اصل یک کد
                        کامپیوتری اجرا می‌شود که توسط یک برنامه نویس نوشته شده است.</p>
                </div>
            @endisset
        </div>
    </div>
</section>

<section id="editor">
    <div class="text-center mt-4">
        <h4>ویرایشگر صفحه</h4>
    </div>
</section>
@include('AppScript::jquery')
<script>
    const $ = window.jQuery || window.$

    $(document).ready(function () {
        $('[data-e]').after('<div class="data-e btn sm">Edit</div>').parent().css({position: 'relative'});
    })
</script>
</body>
</html>
