@extends('layouts.base')
@section('title', 'ویرایش اطلاعات محصول')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('lms.product.list')=>'محصولات','ویرایش اطلاعات محصول'])
    @endcomponent
@endsection
@section('content')

    <div class="dash-content p-stable flex-column flex-xl-row" style="margin-bottom: calc(var(--gutter) * 15)">
        <section class="parent min-h-fit">
            <section data-jsc="tabs">
                <div class="header p-0 card-info responsive-md">
                    <a class="item active">
                        <i class="icon si-info"></i>
                        <div class="text">
                            <span class="title">ویرایش اطلاعات</span>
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
                    @if(!empty(config('services.video_streaming.api_key')))
                        <a class="item">
                            <i class="icon si-arrow-swap-r"></i>
                            <div class="text">
                                <span
                                    class="title">{{ config('services.video_streaming.provider') }}</span>
                            </div>
                        </a>
                    @endif
                </div>
                <div class="content padding-x tab-content active" data-jsc="tabs">
                    <form action="" method="post" data-jsc="ajax-form" class="ajax-form row gy-2 gx-4">
                        <div class="col-12">
                            <div class="input-group">
                                <label>عنوان</label>
                                <input type="text" name="slogan" value="" placeholder="عنوان محصول را بنویسید ...">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="mb-3 fw-700"> توضیحات دوره </label>
                            <textarea name="description" class="editor" cols="30" rows="10"
                                      data-et="{{ $product->getMorphClass() }}" data-ei="{{ $product->id }}"
                                      style="min-height: 650px" placeholder="توضیحات محصول را بنویسید ....">
                            </textarea>
                        </div>
                        <div class="col-xl-6">
                            <label class="mb-3 fw-700">توضیح کوتاه</label>
                            <textarea name="short_description" rows="3" placeholder="تایپ کنیپ ..."></textarea>
                        </div>
                        <div class="col-xl-6">
                            <label class="mb-3 fw-700">لینک های دمو
                                <span class="text-success">هر لینک در یک خط</span>
                            </label>
                            <textarea class="ltr" name="demo_video_urls" rows="3" placeholder="type..."></textarea>
                        </div>
                        <div class="col-xxl-6">
                            <div class="input-group">
                                <label>عنوان سئو</label>
                                <input type="text" name="seo_title" value="" placeholder="عنوان سئو را وارد کنید...">
                            </div>
                        </div>
                        <div class="col-xxl-6">
                            <div class="input-group">
                                <label>توضیح سئو</label>
                                <input type="text" name="seo_description" value="" placeholder="توضیح سئو را وارد کنید...">
                            </div>
                        </div>
                        <div class="col-12 d-flex flex-column">
                            <div class="line-separator mt-0 h-fit"></div>
                            <button type="submit" class="btn-success sm me-auto">
                                <i class="si-diskette"></i>
                                ذخیره
                            </button>
                        </div>
                    </form>
                </div>
                <div class="content tab-content padding-x">
                    <form class="ajax-form row align-items-stretch gy-2 gx-4" method="post"
                          action="{{ route('lms.product.set-color.upload', $product->id) }}"
                          data-jsc="ajax-form"
                          enctype="multipart/form-data"
                          data-after-success="refresh">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                        <div class="col-xxl-4 col-xl-12 col-md-4">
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
                        <div class="col-xxl-4 col-xl-12 col-md-4">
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
                        <div class="col-xxl-4 col-xl-12 col-md-4">
                            <div class="card padding h-100 bg-secondary-3 gap-2">
                                <div class="header justify-content-center mb-auto">رنگ</div>
                                <div class="px-0">
                                    <div class="row">
                                        <div
                                            class="col-12 text-center padding-x d-flex flex-column align-items-center">
                                            <i class="si-paint-tool fs-34 mb-4"
                                               style="color: {{ $product->color }}"></i>
                                            <span class="t-subtitle">برای تغییر روی بخش رنگی زیر کلیک کنید</span>
                                            @if($product->color)
                                                <span>کد رنگ فعلی: {{ $product->color }}</span>
                                            @endif
                                        </div>
                                        <div class="col-12 d-flex">
                                            <input type="text" class="ltr text-center" name="color"
                                                   value="{{ $product->color }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 d-flex flex-column">
                            <div class="line-separator mt-0 h-fit"></div>
                            <button type="submit" class="btn-success sm me-auto">
                                <i class="si-diskette"></i>
                                ذخیره
                            </button>
                        </div>
                    </form>
                </div>
                <div class="content tab-content padding-x">
                    <div class="line-separator mt-0 h-fit">
                        <span>
                            وضعیت دوره‌:
                            <span class="text-primary">
                                {{ $product->status->toPersian() }}
                            </span>
                        </span>
                    </div>
                    <form action="{{ route('lms.product.delete', $product->id) }}" method="post" class="ajax-form row gy-2 gx-4 align-items-end justify-content-start"
                          data-jsc="ajax-form"
                          data-after-success="refresh">
                        @csrf
                        <input type="hidden" name="delete_code" value="{{ $deleteCode }}">
                        <div class="col-xxxl-6 d-flex flex-column">
                            <span class="t-title">برای حذف دوره کد تایید را وارد نمایید.</span>
                            <small class="t-subtitle text-secondary-60">کد: {{ $deleteCode }}</small>
                        </div>
                        <div class="col-xxxl-4 col-8">
                            <input class="text-center" type="text" name="delete_code_confirmation"
                                   placeholder="کد تایید حذف دوره را وارد نمایید">
                        </div>
                        <div class="col-xxxl-2 col-4">
                            <button type="submit" class="btn-danger w-100"><i class="icon si-trash-2-r"></i>حذف
                                دوره
                            </button>
                        </div>
                    </form>
                </div>
                @if(!empty(config('services.video_streaming.api_key')))
                    <div class="content tab-content padding-x">
                        @if(empty($product->stream_id))
                            <h4 class="mt-4">
                                درون‌ریزی جلسات از
                                <span class="text-primary">{{ config('services.video_streaming.provider') }}</span>
                            </h4>
                            <form action="{{ route('lms.product.import-items', $product->id) }}" method="post"
                                  class="mt-4 row align-items-center"
                                  data-jsc="ajax-form"
                                  data-after-success="refresh">
                                @csrf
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
                                <div class="col-3">
                                    <button type="submit" class="btn-success px-5"><i
                                            class="icon si-import-3-r"></i>ایمپورت
                                        جلسات
                                    </button>
                                </div>
                            </form>
                            <div class="line-separator mt-0"></div>
                        @endif
                        <h4 class="mt-4">
                            انتقال جلسات ویدیویی به
                            <span class="text-primary">{{ config('services.video_streaming.provider') }}</span>
                            ({{ to_persian($uploadedVideosCountToStreamService) }} از {{ to_persian($mainVideosCount) }} جلسه در کاویمو آپلود شده‌اند)
                        </h4>

                        <form action="{{ route('lms.product.upload-to-stream-service', $product->id) }}" method="post"
                              class="mt-4"
                              data-jsc="ajax-form"
                              data-after-success="refresh"
                        >
                            @csrf
                            <div class="row align-items-center">
                                <div class="col-12">
                                    <label>
                                        <input type="checkbox" name="confirm" placeholder="انتقال به سرویس استریم" value="true"
                                               required="required"/>
                                        از انتقال همه ویدیوها به {{ config('services.video_streaming.provider') }}
                                        مطمئن هستم.
                                    </label>
                                </div>
                                <div class="col-3">
                                    <button type="submit" class="btn-success px-5"><i
                                            class="icon si-export-3-r"></i>انتقال جلسات
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif
            </section>
        </section>
        <section class="parent radius sm min-h-fit full--xl">
            <section class="collapse collapsed">
                <div class="header">
                    <span class="title">بنر (کاور ویدیو)</span>
                    <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent" onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                </div>
                <div class="content collapse-content padding-x padding-bottom">
                    <form class="ajax-form" method="post"
                          action="{{ route('lms.product.banner.upload', $product->id) }}"
                          data-jsc="ajax-form"
                          enctype="multipart/form-data"
                          data-after-success="refresh"
                    >
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                        <div class="row align-items-center">

                            <div class="col-12">
                                <div class="input sm">
                                    <input type="text" name="title" value="{{ $product->banner_url_title }}">
                                    <label>عنوان</label>
                                </div>
                            </div>

                            <div class="col-xxl-12 col-sm-4">
                                <label class="btn sm w-100 position-relative">
                                    <i class="si-image-download"></i>
                                    انتخاب تصویر بنر
                                    <input type="file" name="file" id="banner_file" class="d-none">
                                </label>
                            </div>
                            <div class="col-xl-6 col-sm-4 col-6">
                                <button type="submit" class="btn-primary px-5 w-100 sm">آپلود بنر
                                </button>
                            </div>

                            <div class="col-xl-6 col-sm-4 col-6">
                                @if(!empty($product->banner_url))
                                    <a class="btn-success w-100 sm" target="_blank"
                                       href="{{ $product->banner_url }}">دانلود</a>
                                @else
                                    <button type="button" class="btn btn-secondary w-100 sm" disabled>دانلود
                                    </button>
                                @endif
                            </div>
                            @if($product->banner_url)
                                <div class="col-12">
                                    <div id="benner-container">
                                        <img class="radius-3"
                                             src="{{ $product->banner_url }}" alt="">
                                    </div>
                                </div>
                            @endif
                        </div>

                    </form>
                </div>
            </section>
            <section class="collapse collapsed">
                <div class="header">
                    <span class="title">ویدیوی معرفی</span>
                    <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent" onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                </div>
                <div class="content collapse-content padding-x padding-bottom">
                    <form class="ajax-form" method="post"
                          action="{{ route('lms.product.intro-video.upload', $product->id) }}"
                          data-jsc="ajax-form"
                          enctype="multipart/form-data"
                          data-after-success="refresh"
                    >
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                        <div class="row align-items-center">

                            <div class="col-12">
                                <div class="input sm">
                                    <input type="text" name="title" value="{{ $product->intro_video_title }}">
                                    <label>عنوان</label>
                                </div>
                            </div>

                            <div class="col-xxl-12 col-sm-4">
                                <label class="btn sm w-100 position-relative">
                                    <i class="si-play-circle"></i>
                                    انتخاب ویدیو
                                    <input type="file" name="file" id="banner_file" class="d-none">
                                </label>
                            </div>
                            <div class="col-xl-6 col-sm-4 col-6">
                                <button type="submit" class="btn-primary px-5 w-100 sm">آپلود ویدیو
                                </button>
                            </div>

                            <div class="col-xl-6 col-sm-4 col-6">
                                @if(!empty($product->intro_video))
                                    <a class="btn-success w-100 sm" target="_blank"
                                       href="{{ $product->intro_video }}">دانلود</a>
                                @else
                                    <button type="button" class="btn btn-secondary w-100 sm" disabled>دانلود
                                    </button>
                                @endif
                            </div>
                            @if(!empty($product->intro_video))
                                <div class="col-12">
                                    <video controls class="img-fluid" width="400px"
                                           src="{{ $product?->intro_video }}" type="video/mp4"></video>
                                </div>
                            @endif
                        </div>

                    </form>
                </div>
            </section>
            <section class="collapse collapsed">
                <div class="header">
                    <span class="title">کاتالوگ</span>
                    <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent" onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                </div>
                <div class="content collapse-content padding-x padding-bottom">
                    <form class="ajax-form" method="post"
                          action="{{ route('lms.product.catalogue.upload', $product->id) }}"
                          data-jsc="ajax-form"
                          enctype="multipart/form-data"
                          data-after-success="refresh"
                    >
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                        <div class="row align-items-center">

                            <div class="col-12">
                                <div class="input sm">
                                    <input type="text" name="title" value="{{ $product->catalogue_url_title }}">
                                    <label>عنوان</label>
                                </div>
                            </div>

                            <div class="col-xxl-12 col-sm-4">
                                <label class="btn sm w-100 position-relative">
                                    <i class="si-image-download"></i>
                                    انتخاب فایل PDF
                                    <input type="file" name="file" id="catalogue_url" class="d-none">
                                </label>
                            </div>
                            <div class="col-xl-6 col-sm-4 col-6">
                                <button type="submit" class="btn-primary px-5 w-100 sm">آپلود کاتالوگ
                                </button>
                            </div>

                            <div class="col-xl-6 col-sm-4 col-6">
                                @if(!empty($product->catalogue_url))
                                    <a class="btn-success w-100 sm" target="_blank"
                                       href="{{ $product->catalogue_url }}">دانلود</a>
                                @else
                                    <button type="button" class="btn btn-secondary w-100 sm" disabled>دانلود
                                    </button>
                                @endif
                            </div>
                        </div>

                    </form>
                </div>
            </section>
        </section>
    </div>

@endsection

@section('footer')
    @include('Script::ckeditor')
@endsection
