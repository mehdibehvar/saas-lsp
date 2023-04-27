<?php

use App\Modules\Marketing\PageEditor\Entities\PageMeta;
use Illuminate\Support\Facades\Route;

$metadata = PageMeta::query()
    ->where('route_name', '=', Route::current()->getName())
    ->where('entity_type', '=', null)
    ->where('entity_id', '=', null)
    ->pluck('meta_value', 'meta_key')
    ->toArray();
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
    <link rel="stylesheet" href="<?=app_asset_url('css/style.css')?>">
    <style>
        .data-e {
            position: relative;
        }

        .data-e {
            position: absolute;
            top: 0;
            left: 0;
            cursor: pointer;
            background: #aaa;
            border-radius: 4px;
            z-index: 999;
            width: 30px;
            height: 30px;
            padding: 0;
            font-size: 18px;
            font-weight: bold;
        }

        .btn-edit-mode {
            position: fixed;
            left: 15px;
            top: 15px;
        }
    </style>

    @if($inEditMode)
        <meta name="_token" content="{{ csrf_token() }}">
        <meta name="updateFormUrl" content="{{ route('marketing.pageMeta.updateForm') }}">
        <meta name="route_name" content="{{ Route::current()->getName() }}">
        <meta name="entity_id" content="">
        <meta name="entity_type" content="">
    @endif

</head>
<body>
@if(! $inEditMode)
    <a href="{{ route(Route::current()->getName(), ['mode' => 'edit']) }}"
       class="btn-primary sm si-edit-r fs-20 font-weight-bold icon btn-edit-mode"></a>
@endif
<section class="pt-5" id="portfolios">
    <div class="container">
        <h1 {{ $inEditMode ? 'data-e=textarea:heedTitle' : '' }} class="mb-3">{{ $metadata['heedTitle']->content ?? 'آموزش برنامه نویسی با سون لرن' }}</h1>
        <div class="row">
            <div class="col-md-4 col-sm-6 col-12 mb-3">
                <div class="card h-100 border-0 justify-content-center d-flex">
                    <img {{ $inEditMode ? 'data-e=image:top_image' : '' }} class="{{ $metadata['top_image']->classes ?? 'card-img-top' }}"
                         src="{{ isset($metadata['top_image']->image) ? \Illuminate\Support\Facades\Storage::url($metadata['top_image']->image) : app_asset_url('img/logo.svg') }}"
                         alt="{{ $metadata['top_image']->alt ?? 'Card image cap' }}">
                </div>
            </div>
            <div class="col-md-4 col-sm-6 col-12 mb-3">
                <div class="card h-100 w-100">
                    <video {{ $inEditMode ? 'data-e=video:top_video' : '' }} controls class="{{ $metadata['top_video']->classes ?? '' }}"
                           width="{{ $metadata['top_video']->width ?? '100%' }}"
                           height="{{ $metadata['top_video']->height ?? '100%' }}">
                        <source
                            src="{{ isset($metadata['top_video']->video) ? \Illuminate\Support\Facades\Storage::url($metadata['top_video']->video) : front_asset_url('chaii.mp4') }}"
                            type="{{ $metadata['top_video']->type ?? 'video/mp4' }}">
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
            @isset($metadata['content']->content)
                {!! $metadata['content']->content !!}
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

<section>
    <div class="container">
        <div class="col-12 hero-content">
            <div class="row">
                <div class="col-lg-5">
                    <div class="content-timeline">
                        <div {{ $inEditMode ? 'data-e=html:modam_badge' : '' }}>
                            @isset($metadata['modam_badge']->content)
                                {!! $metadata['modam_badge']->content !!}
                            @else
                                <span class="subtitle-badge">بیش از ۱۰۰۰۰ دانشجو با مادام کیک همراه شدند!</span>
                            @endisset
                        </div>
                        <div {{ $inEditMode ? 'data-e=html:modam_title' : '' }}>
                            @isset($metadata['modam_title']->content)
                                {!! $metadata['modam_title']->content !!}
                            @else
                                <h1 class="title d-block d-lg-flex">فاصله شما تا دنیای
                                    <span class="sm fix-in-lg">کیک های خوشمزه یک کلیکه!</span>
                                </h1>
                            @endisset
                        </div>
                        <div {{ $inEditMode ? 'data-e=html:modam_btn' : '' }}>
                            @isset($metadata['modam_btn']->content)
                                {!! $metadata['modam_btn']->content !!}
                            @else
                                <a href="https://new.madamcakes.com/courses" class="btn-primary sm">مشاهده دوره ها</a>
                            @endisset
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 col-md-6">
                    <img {{ $inEditMode ? 'data-e=image:modam_image' : '' }} class="{{ $metadata['modam_image']->classes ?? 'thumbnail d-none d-lg-block' }}"
                         src="{{ isset($metadata['modam_image']->image) ? \Illuminate\Support\Facades\Storage::url($metadata['modam_image']->image) : 'https://new.madamcakes.com/assets/img/hero/home-thumbnail.png' }}"
                         alt="{{ $metadata['modam_image']->alt ?? 'Madam Cakes' }}">
                </div>
            </div>
        </div>
    </div>
</section>
<style>
    .content-timeline {
        display: -webkit-flex;
        display: flex;
        flex-direction: column;
        --gap: 44px;
        gap: var(--gap);
        position: relative;
        padding: 150px 40px 0 0;
    }

    .content-timeline > *,
    .content-timeline .title {
        position: relative;
        display: -webkit-flex;
        display: flex;
        justify-content: center;
        flex-direction: column;
        gap: 4px;
    }

    .content-timeline .subtitle-badge {
        font-weight: 300;
        font-size: 16px;
        line-height: 25px;
        border: 1px solid rgba(151, 151, 151, 0.216537);
        width: fit-content;
        padding: 4px 8px 2px 10px;
    }

    .content-timeline .title {
        font-weight: 700;
        font-size: 42px;
        line-height: 52px;
        letter-spacing: -3px;
    }

</style>

<div class="modal" id="modal-editor">

</div>

@include('AppScript::jquery')
@include('AppScript::jss')
@if($inEditMode)
    <script>
        $(document).ready(function () {
            $('[data-e]').each(function (index, elm) {
                let _elm = $(elm),
                    data = _elm.data('e'),
                    type = data.split(':')[0],
                    key = data.split(':')[1],
                    html = '<div class="data-e btn si-edit-r" data-meta_type="' + type + '" data-key="' + key + '"></div>';

                if (type == 'image' || type == 'video') {
                    _elm.after(html);
                    _elm.parent().css({position: 'relative'})
                } else {
                    _elm.append(html);
                    _elm.css({position: 'relative'})
                }
            })
        });

        $(document).on('click', '.data-e', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let _this = $(this),
                modal = $('#modal-editor'),
                data = _this.data();

            data._token = Utils.getCsrfToken();
            data.route_name = $('meta[name=route_name]').attr('content');
            data.entity_type = $('meta[name=entity_type]').attr('content');
            data.entity_id = $('meta[name=entity_id]').attr('content');

            let wrapper = _this.parent().clone();
            wrapper.find('.data-e').remove();

            if (data.meta_type == 'image') {
                data.image_classes = wrapper.find('img').attr('class');
                data.image_src = wrapper.find('img').attr('src');
                data.image_alt = wrapper.find('img').attr('alt');
            } else if (data.meta_type == 'video') {
                data.video_classes = wrapper.find('video').attr('class');
                data.video_width = wrapper.find('video').attr('width');
                data.video_height = wrapper.find('video').attr('height');
                data.video_src = wrapper.find('video source').attr('src');
                data.video_type = wrapper.find('video source').attr('type');
            } else {
                data.default_value = wrapper.html();
            }

            $.ajax({
                url: $('meta[name=updateFormUrl]').attr('content'),
                data: _this.data(),
                method: 'POST',
                success: function (response) {
                    $('#modal-editor').html(response.data.html);
                    Utils.closeAllModals();
                    modal.fadeIn(200).css('display', 'flex');
                },
                error: function (response) {
                    alert(response.responseJSON.message);
                }
            })
        });
    </script>
@endif
</body>
</html>
