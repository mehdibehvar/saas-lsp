@extends('layouts.base')
@section('title', 'ویرایش اطلاعات محصول')
@section('content')

    <div class="dash-content">
        <section class="gap-0">
            <div class="header p-0 card-info sticky-header">
                <div class="item">
                    <i class="icon si-edit-3"></i>
                    <div class="text">
                        <span class="title">ویرایش اطلاعات:  {{ $product->title }}</span>
                    </div>
                </div>
            </div>
            <section data-jsc="tabs">
                <div class="header p-0 card-info border-radius-0">
                    <a class="item active">
                        <i class="icon si-info"></i>
                        <div class="text">
                            <span class="title">اطلاعات دوره</span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-image-3"></i>
                        <div class="text">
                            <span class="title">بنر</span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-play-circle"></i>
                        <div class="text">
                            <span class="title">ویدیو معرفی</span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-chart-bar"></i>
                        <div class="text">
                            <span class="title">کاتالوگ</span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-brush"></i>
                        <div class="text">
                            <span class="title">رنگ و آیکون</span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-trash-2"></i>
                        <div class="text">
                            <span class="title">حذف دوره</span>
                        </div>
                    </a>
                    @if(empty($product->stream_id) and !empty(config('services.video_streaming.api_key')))
                        <a class="item">
                            <i class="icon si-import-3"></i>
                            <div class="text">
                                <span
                                    class="title">ایمپورت جلسات از سرویس {{ config('services.video_streaming.provider') }}</span>
                            </div>
                        </a>
                    @endif
                </div>
                {{--متادیتا--}}
                @relativeInclude('partials._course_metadata_form', compact('product','meta'))
                {{--بنر--}}
                <form class="content tab-content padding-x col-12 ajax-form" method="post"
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
                                        @if(!empty($product->banner_url))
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
                {{--ویدیو معرفی--}}
                <form class="content tab-content padding-x col-12 ajax-form" method="post"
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
                                        @if(!empty($product->intro_video))
                                            <a class="btn-success w-100 sm" target="_blank"
                                               href="{{ $product->intro_video }}">دانلود</a>
                                        @else
                                            <button type="button" class="btn btn-secondary w-100 sm" disabled>دانلود
                                            </button>
                                        @endif
                                    </div>
                                    @if(!empty($product->intro_video))
                                        <div>
                                            <video controls class="img-fluid" width="100%" height="100%"
                                                   src="{{ $product?->intro_video }}" type="video/mp4"></video>
                                        </div>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>

                </form>
                {{--کاتالوگ--}}
                <form class="content tab-content padding-x col-12 ajax-form" method="post"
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
                {{--رنگ و آیکن--}}
                <form class="content tab-content padding-x col-12 ajax-form" method="post"
                      action="{{ route('lms.product.set-color.upload', $product->id) }}"
                      data-jsc="ajax-form"
                      enctype="multipart/form-data"
                      data-after-success="refresh">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                    <div class="row align-items-stretch padding">

                        <div class="col-md-3">
                            <div class="card padding h-100 bg-secondary-3 gap-2">
                                <div class="header justify-content-center mb-auto">آیکون تک‌رنگ</div>
                                <div class="px-0">
                                    <div class="row">
                                        @if($product->icon_single_color != '')
                                            <div class="col-12 padding-bottom">
                                                <div class="row justify-content-center">
                                                    <div class="col-lg-6">
                                                        <img class="w-100" src="{{ $product->icon_single_color }}"
                                                             alt="">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <a class="btn sm w-100" target="_blank"
                                                   href="{{ $product->icon_single_color }}">دانلود</a>
                                            </div>
                                        @else
                                            <div class="col-12 text-center">
                                                <span class="t-subtitle">بارگذاری نشده است</span>
                                            </div>
                                        @endif
                                        <div class="col-lg">
                                            <label class="btn sm w-100 position-relative">
                                                آپلود
                                                <input type="file" name="icon_single_color" id="icon_single_color"
                                                       class="d-none">
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card padding h-100 bg-secondary-3 gap-2">
                                <div class="header justify-content-center mb-auto">آیکون چند‌‌رنگ</div>
                                <div class="px-0">
                                    <div class="row">
                                        @if($product->icon_multi_color != '')
                                            <div class="col-12 padding-bottom">
                                                <div class="row justify-content-center">
                                                    <div class="col-lg-6">
                                                        <img class="w-100" src="{{ $product->icon_multi_color }}"
                                                             alt="">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <a class="btn sm w-100" target="_blank"
                                                   href="{{ $product->icon_multi_color }}">دانلود</a>
                                            </div>
                                        @else
                                            <div class="col-12 text-center">
                                                <span class="t-subtitle">بارگذاری نشده است</span>
                                            </div>
                                        @endif
                                        <div class="col-lg">
                                            <label class="btn sm w-100 position-relative">
                                                آپلود
                                                <input type="file" name="icon_multi_color" id="icon_multi_color"
                                                       class="d-none">
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card padding h-100 bg-secondary-3 gap-2">
                                <div class="header justify-content-center mb-auto">رنگ</div>
                                <div class="px-0">
                                    <div class="row">
                                        <div class="col-12 text-center padding-x d-flex flex-column align-items-center">
                                            <i class="si-paint-tool fs-34 mb-4"
                                               style="color: {{ $product->color }}"></i>
                                            <span class="t-subtitle">برای تغییر روی بخش رنگی زیر کلیک کنید</span>
                                            @if($product->color)
                                                <span>کد رنگ فعلی: {{ $product->color }}</span>
                                            @endif
                                        </div>
                                        <div class="col-12 d-flex">
                                            <input type="color" style="padding: 0 !important" name="color"
                                                   value="{{ $product->color }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="line-separator mt-0 h-fit"></div>
                            <button type="submit" class="btn-primary px-5">ذخیره
                            </button>
                        </div>
                    </div>
                </form>
                <div class="content tab-content padding-x col-12">
                    <h4 class="mt-4">
                        وضعیت دوره‌:
                        <span class="text-primary">
                            {{ $product->status->toPersian() }}
                        </span>
                    </h4>
                    <form action="{{ route('lms.product.delete', $product->id) }}" method="post" class="mt-4"
                          data-jsc="ajax-form"
                          data-after-success="refresh">
                        @csrf
                        <input type="hidden" name="delete_code" value="{{ $deleteCode }}">
                        <div class="row row align-items-center">
                            <div class="col-6">
                                <p class="title">برای حذف دوره کد تایید را وارد نمایید.</p>
                                <span class="t-subtitle">کد: {{ $deleteCode }}</span>
                            </div>
                            <div class="col-4 d-flex">
                                <input class="text-center" type="text" name="delete_code_confirmation"
                                       placeholder="کد تایید حذف دوره را وارد نمایید">
                            </div>
                            <div class="col-2">
                                <button type="submit" class="btn-danger px-5"><i class="icon si-trash-2-r"></i>حذف دوره
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                @if(empty($product->stream_id) and !empty(config('services.video_streaming.api_key')))
                    <div class="content tab-content padding-x col-12">
                        <h4 class="mt-4">
                            ایمپورتر جلسات از سرویس استریم:
                            <span class="text-primary">
                            {{ config('services.video_streaming.provider') }}
                        </span>
                        </h4>
                        <form action="{{ route('lms.product.import-items', $product->id) }}" method="post" class="mt-4"
                              data-jsc="ajax-form"
                              data-after-success="refresh">
                            @csrf
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <div class="input-group">
                                        <select name="channel_id" class="select2 w-100"
                                                data-placeholder="انتخاب چنل/فولدر" required="required">
                                            <option></option>
                                            @foreach($channels as $channel)
                                                <option
                                                    value="{{ $channel['id'] }}">{{ $channel['title'] }}
                                                    - ({{ $channel['videos_count'] }} ویدیو)
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <button type="submit" class="btn-success px-5"><i class="icon si-import-3-r"></i>ایمپورت
                                        جلسات
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif
            </section>
        </section>
    </div>

@endsection

@section('footer')
    @include('Script::ckeditor')
@endsection
