@extends('layouts.base')
@section('title', 'افزودن محصول')
@section('content')

    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">ویرایش متای محصول آموزشی</span>
                    </div>
                </div>
            </div>
            <div class="line-separator p-5 pt-0">
                رنگ و آیکون
            </div>
            <form class="content padding ajax-form" method="post"
                  action="{{ route('lms.product.set-color.upload', $product->id) }}"
                  data-jsc="ajax-form"
                  enctype="multipart/form-data"
                  data-after-success="refresh"
            >
                @csrf
                @method('PUT')
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                <div class="row justify-content-center">
                    <div class="col-lg-12 padding-y">
                        <div class="row flex-column">

                            <div class="row align-items-center">

                                <div class="col-md-3">
                                    <label class="btn sm w-100 position-relative">
                                        <i class="si-image-download"></i>
                                        آیکون تک رنگ
                                        <input type="file" name="icon_single_color" id="icon_single_color"
                                               class="d-none">
                                    </label>
                                    @if($product->icon_single_color != '')
                                        <a target="_blank" href="{{ $product->icon_single_color }}">دانلود فایل</a>
                                    @endif
                                </div>

                                <div class="col-md-3">
                                    <label class="btn sm w-100 position-relative">
                                        <i class="si-image-download"></i>
                                        آیکون چند رنگ
                                        <input type="file" name="icon_multi_color" id="icon_multi_color" class="d-none">
                                    </label>
                                    @if($product->icon_multi_color != '')
                                        <a target="_blank" href="{{ $product->icon_multi_color }}">دانلود فایل</a>
                                    @endif
                                </div>


                                <div class="col-md-4">
                                    <div class="input-group">
                                        <label>رنگ</label>
                                        <input type="color" style="padding: 0 !important" name="color"
                                               value="{{ $product->color }}">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <button type="submit" class="btn-primary px-5 w-100 sm">ذخیره
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </form>

            <div class="line-separator p-5 pt-0">
                آپلود کاتالوگ
            </div>
            <form class="content padding ajax-form" method="post"
                  action="{{ route('lms.product.catalogue.upload', $product->id) }}"
                  data-jsc="ajax-form"
                  enctype="multipart/form-data"
                  data-after-success="refresh"
            >
                @csrf
                @method('PUT')
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                <div class="row justify-content-center">
                    <div class="col-lg-12 padding-y">
                        <div class="row flex-column">

                            <div class="row align-items-center">

                                <div class="col-xl-6">
                                    <div class="input">
                                        <input type="text" name="title"
                                               value="{{ $product->catalogue_url_title }}">
                                        <label>عنوان</label>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <label class="btn sm w-100 position-relative">
                                        <i class="si-image-download"></i>
                                        انتخاب فایل PDF
                                        <input type="file" name="file" id="catalogue_url" class="d-none">
                                    </label>
                                </div>

                                <div class="col-md-2">
                                    <button type="submit" class="btn-primary px-5 w-100 sm">آپلود کاتالوگ
                                    </button>
                                </div>

                                <div class="col-md-1">
                                    @if(!is_null($product->catalogue_url))
                                        <a class="btn-success w-100 sm" target="_blank"
                                           href="{{ $product->catalogue_url }}">دانلود</a>
                                    @else
                                        <button type="button" class="btn btn-secondary w-100 sm" disabled>دانلود
                                        </button>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </form>

            <div class="line-separator p-5">
                آپلود بنر
            </div>
            <form class="content padding ajax-form" method="post"
                  action="{{ route('lms.product.banner.upload', $product->id) }}"
                  data-jsc="ajax-form"
                  enctype="multipart/form-data"
                  data-after-success="refresh"
            >
                @csrf
                @method('PUT')
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                <div class="row justify-content-center">
                    <div class="col-lg-12 padding-y">
                        <div class="row flex-column">

                            <div class="row align-items-center">

                                <div class="col-xl-6">
                                    <div class="input">
                                        <input type="text" name="title" value="{{ $product->banner_url_title }}">
                                        <label>عنوان</label>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <label class="btn sm w-100 position-relative">
                                        <i class="si-image-download"></i>
                                        آپلود تصویر بنر
                                        <input type="file" name="file" id="banner_file" class="d-none">
                                    </label>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn-primary px-5 w-100 sm">آپلود بنر
                                    </button>
                                </div>

                                <div class="col-md-1">
                                    @if(!is_null($product->banner_url))
                                        <a class="btn-success w-100 sm" target="_blank"
                                           href="{{ $product->banner_url }}">دانلود</a>
                                    @else
                                        <button type="button" class="btn btn-secondary w-100 sm" disabled>دانلود
                                        </button>
                                    @endif
                                </div>
                                <div id="benner-container">
                                    <img class="mt-3 radius-3" height="100"
                                         src="{{ $product->banner_url }}" alt="">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </form>

            <div class="line-separator p-5">
                آپلود ویدیو معرفی
            </div>
            <form class="content padding ajax-form" method="post"
                  action="{{ route('lms.product.intro-video.upload', $product->id) }}"
                  data-jsc="ajax-form"
                  enctype="multipart/form-data"
                  data-after-success="refresh"
            >
                @csrf
                @method('PUT')
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                <div class="row justify-content-center">
                    <div class="col-lg-12 padding-y">
                        <div class="row flex-column">

                            <div class="row align-items-center">

                                <div class="col-xl-6">
                                    <div class="input">
                                        <input type="text" name="title" value="{{ $product->intro_video_title }}">
                                        <label>عنوان</label>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <label class="btn sm w-100 position-relative">
                                        <i class="si-image-download"></i>
                                        آپلود ویدیو معرفی
                                        <input type="file" name="file" id="banner_file" class="d-none">
                                    </label>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn-primary px-5 w-100 sm">آپلود ویدیو معرفی
                                    </button>
                                </div>

                                <div class="col-md-1">
                                    @if(!is_null($product->intro_video))
                                        <a class="btn-success w-100 sm" target="_blank"
                                           href="{{ $product->intro_video }}">دانلود</a>
                                    @else
                                        <button type="button" class="btn btn-secondary w-100 sm" disabled>دانلود
                                        </button>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </form>

        </section>
    </div>

@endsection

@section('footer')
    {{--    <script src="<?= asset('js/plugins/just-validate/just-validate.min.js') ?>"></script>--}}
    @include('Script::magic-suggest')
    @include('Script::date-picker')

    {{--    <script>--}}
    {{--        const validation = new window.JustValidate('.ajax-form');--}}
    {{--        validation--}}
    {{--            .addField('input[name=icon_single_color]', [--}}
    {{--                {--}}
    {{--                    rule: 'files',--}}
    {{--                    value: {--}}
    {{--                        files: {--}}
    {{--                            types: ['image/svg+xml', 'image/png',],--}}
    {{--                        },--}}
    {{--                    },--}}
    {{--                    errorMessage: 'فرمت فایل باید svg یا png باشد.',--}}
    {{--                },--}}
    {{--            ]).addField('input[name=icon_multi_color]', [--}}
    {{--            {--}}
    {{--                rule: 'files',--}}
    {{--                value: {--}}
    {{--                    files: {--}}
    {{--                        types: ['image/svg+xml', 'image/png',],--}}
    {{--                    },--}}
    {{--                },--}}
    {{--                errorMessage: 'فرمت فایل باید svg یا png باشد.',--}}
    {{--            },--}}
    {{--        ])--}}
    {{--    </script>--}}
@endsection
