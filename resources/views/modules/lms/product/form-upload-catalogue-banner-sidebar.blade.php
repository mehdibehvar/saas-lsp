@extends('layouts.base')
@section('title', 'ویرایش اطلاعات محصول')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('lms.product.list')=>'محصولات','ویرایش اطلاعات محصول'])
    @endcomponent
@endsection
@section('content')

    <div class="dash-content p-stable flex-column flex-xl-row" style="margin-bottom: calc(var(--gutter) * 15)">
        <section class="parent min-h-fit" data-jsc="tabs">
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
                @if(!empty(config('services.video_streaming.api_key')))
                    <a class="item">
                        <i class="icon si-arrow-swap-r"></i>
                        <div class="text">
                                <span
                                    class="title">{{ config('services.video_streaming.provider') }}</span>
                        </div>
                    </a>
                @endif
                <a class="item">
                    <i class="icon si-credit-card"></i>
                    <div class="text">
                        <span class="title">لینک‌های پرداخت</span>
                    </div>
                </a>
                <a class="item">
                    <i class="icon si-trash-2"></i>
                    <div class="text">
                        <span class="title">حذف دوره</span>
                    </div>
                </a>
            </div>
            <div class="content padding-x tab-content active" data-jsc="tabs">
                <form action="{{ safe_route('lms.product.metadata', $product->id) }}" method="post" data-jsc="ajax-form" class="ajax-form row gy-2 gx-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                    <div class="col-12">
                        <div class="input-group">
                            <label>شعار</label>
                            <input type="text" name="slogan" value="{{ $meta['slogan'] ?? '' }}" placeholder="عنوان محصول را بنویسید ...">
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="mb-3 fw-700"> توضیحات دوره </label>
                        <textarea name="description" class="editor" cols="30" rows="10"
                                  data-et="{{ $product->getMorphClass() }}" data-ei="{{ $product->id }}"
                                  style="min-height: 650px" placeholder="توضیحات محصول را بنویسید ....">
                            {!! $product?->description !!}
                            </textarea>
                    </div>
                    <div class="col-xl-6">
                        <label class="mb-3 fw-700">توضیح کوتاه</label>
                        <textarea name="short_description" rows="3" placeholder="تایپ کنیپ ...">{{ $meta['short_description'] ?? '' }}</textarea>
                    </div>
                    <div class="col-xl-6">
                        <label class="mb-3 fw-700">لینک های دمو
                            <span class="text-success">هر لینک در یک خط</span>
                        </label>
                        <textarea class="ltr" name="demo_video_urls" rows="3" placeholder="type...">{{ implode("\r\n", $meta['demo_video_urls'] ?? []) }}</textarea>
                    </div>
                    <div class="col-xxl-6">
                        <div class="input-group">
                            <label>عنوان سئو</label>
                            <input type="text" name="seo_title" value="{{ $seo['title'] ?? '' }}" placeholder="عنوان سئو را وارد کنید...">
                        </div>
                    </div>
                    <div class="col-xxl-6">
                        <div class="input-group">
                            <label>توضیح سئو</label>
                            <input type="text" name="seo_description" value="{{ $seo['description'] ?? '' }}" placeholder="توضیح سئو را وارد کنید...">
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
            <div class="content tab-content padding-x" >
                <form class="ajax-form row align-items-stretch gy-2 gx-4" method="post"
                      action="{{ safe_route('lms.product.set-color.upload', $product->id) }}"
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
                                <div class="row" >
                                    @if(get_media_url($product->icon_single_color) !== '')
                                        <div class="col-12 padding-bottom">
                                            <div class="row justify-content-center">
                                                <div class="col-lg-6">
                                                    <img class="w-100" src="{{ get_media_url($product->icon_single_color) }}"
                                                         alt="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <a class="btn sm w-100" target="_blank"
                                               href="{{ get_media_url($product->icon_single_color) }}">دانلود</a>
                                        </div>
                                    @else
                                        <div class="col-12 text-center">
                                            <span class="t-subtitle">بارگذاری نشده است</span>
                                        </div>
                                    @endif
                                    <div class="col-lg">
                                        <v-uploader
                                            :simple-uploader="true"
                                            entity-id="{{ $product->id}}"
                                            entity-type="{{ $product->getMorphClass() }}"
                                            collection-name="icon"
                                            clear-media="0"
                                        ></v-uploader>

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
                                    @if(get_media_url($product->icon_multi_color) != '')
                                        <div class="col-12 padding-bottom">
                                            <div class="row justify-content-center">
                                                <div class="col-lg-6">
                                                    <img class="w-100" src="{{ get_media_url($product->icon_multi_color) }}"
                                                         alt="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <a class="btn sm w-100" target="_blank"
                                               href="{{ get_media_url($product->icon_multi_color) }}">دانلود</a>
                                        </div>
                                    @else
                                        <div class="col-12 text-center">
                                            <span class="t-subtitle">بارگذاری نشده است</span>
                                        </div>
                                    @endif
                                    <div class="col-lg">
                                        <v-uploader
                                            :simple-uploader="true"
                                            entity-id="{{$product->id}}"
                                            entity-type="{{ $product->getMorphClass() }}"
                                            collection-name="icon_multiple_color"
                                            clear-media="0"
                                        ></v-uploader>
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
            @if(!empty(config('services.video_streaming.api_key')))
                <div class="content tab-content padding-x">
                    @if(empty($product->stream_id))
                        <span class="t-title d-block">
                                درون‌ریزی جلسات از
                                <span class="text-primary">{{ config('services.video_streaming.provider') }}</span>
                            </span>
                        <form action="{{ safe_route('lms.product.import-items', $product->id) }}" method="post"
                              class="mt-4 row align-items-center"
                              data-jsc="ajax-form"
                              data-after-success="refresh">
                            @csrf
                            <div class="col-xxl-6 col-md-8 col-sm-7">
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
                            <div class="col-xxxl-3 col-md-4 col-sm-5">
                                <button type="submit" class="btn-success w-100"><i
                                        class="icon si-import-3-r"></i>ایمپورت
                                    جلسات
                                </button>
                            </div>
                        </form>
                        <div class="line-separator mt-0"></div>
                    @endif
                    <span class="t-title d-block mt-2">
                            انتقال جلسات ویدیویی به
                            <span class="text-primary">{{ config('services.video_streaming.provider') }}</span>
                            ({{ to_persian($uploadedVideosCountToStreamService) }} از {{ to_persian($mainVideosCount) }} جلسه آپلود شده‌اند)
                        </span>

                    <form action="{{ safe_route('lms.product.upload-to-stream-service', $product->id) }}" method="post"
                          class="mt-4 pt-2"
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
                            <div class="col-md-4 col-sm-5">
                                <button type="submit" class="btn-success w-100 mt-2"><i
                                        class="icon si-export-3-r"></i>انتقال جلسات
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            @endif
            <div class="content tab-content padding-x">
                <form action="{{ safe_route('lms.product.quick-pay', $product->id) }}" method="post" class="ajax-form row gy-2 gx-4 align-items-end justify-content-start"
                      data-jsc="ajax-form"
                      data-after-success="refresh">
                    @csrf
                    @method('put')
                    <div class="col-xxxl-6 d-flex justify-content-between align-items-center">
                        <label class="fw-700"><span class="quickpay-line-count"></span>لینک پراخت (هر خط یک مورد)</label>
                        <button class="btn-primary sm quickpay-add-link" data-value="prepay_discount|pay_link|title|subtitle|button_text">
                            <i class="icon si-plus-r"></i>
                            افزودن لینک
                        </button>
                    </div>
                    <div class="col-12">
                        <div class="input-group flex-column">
                            <textarea style="flex: inherit !important; width: 100% !important;" name="quick_pay_link" rows="4" placeholder="insert your links ..." class="quickpay-textarea w-100 ltr">{!! $quickPayLinks !!}</textarea>
                            <label class="w-100 justify-content-between py-1 py-md-0">
                                <span class="fw-700">نمونه:</span>
                                <span class="ltr text-secondary-85 lh-1-5">30|https://zarinpal.com/pay232|<bdi>پرداخت مرحله ای</bdi>|<bdi>با ۴۰٪ پیش پرداخت ثبت نام کنید</bdi>|<bdi>پیش پرداخت</bdi></span>
                            </label>
                        </div>
                    </div>
                    <div class="col-12 d-flex flex-column">
                        <div class="line-separator mt-0 h-fit"></div>
                        <button type="submit" class="btn-success sm me-auto">
                            <i class="si-diskette"></i> ذخیره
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
                <form action="{{ safe_route('lms.product.delete', $product->id) }}" method="post" class="ajax-form row gy-2 gx-4 align-items-end justify-content-start"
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
        </section>
        <section class="parent radius sm min-h-fit full--xl">
            <section class="collapse collapsed">
                <div class="header">
                    <span class="title">بنر (کاور ویدیو)</span>
                    <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent" onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                </div>
                <div class="content collapse-content padding-x padding-bottom">
                    <form class="ajax-form" method="post"
                          action="{{ safe_route('lms.product.banner.upload', $product->id) }}"
                          data-jsc="ajax-form"
                          enctype="multipart/form-data"
                          data-after-success="refresh"
                    >
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                        <div class="row align-items-center">
                            <div class="col-12">
                                <v-uploader
                                    :column-uploader="true"
                                    uploader-text="تصویر بنر"
                                    entity-id="{{$product->id}}"
                                    entity-type="{{ $product->getMorphClass() }}"
                                    collection-name="banner"
                                    :show-downLoad-btn="true"
                                    :has-preview="true"
                                    thumb-class="full-width"
                                ></v-uploader>
                            </div>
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
                          action="{{ safe_route('lms.product.intro-video.upload', $product->id) }}"
                          data-jsc="ajax-form"
                          enctype="multipart/form-data"
                          data-after-success="refresh"
                    >
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                        <div class="row align-items-center">
                            <div class="col-12">
                                <v-uploader
                                    :column-uploader="true"
                                    uploader-text="انتخاب ویدیو"
                                    entity-id="{{$product->id}}"
                                    entity-type="{{ $product->getMorphClass() }}"
                                    collection-name="video"
                                    clear-media="0"
                                    :show-downLoad-btn="true"
                                    thumb-class="full-width"
                                    :has-preview="true"
                                ></v-uploader>
                            </div>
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
                          action="{{ safe_route('lms.product.catalogue.upload', $product->id) }}"
                          data-jsc="ajax-form"
                          enctype="multipart/form-data"
                          data-after-success="refresh"
                    >
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                        <div class="row align-items-center">
                            <div class="col-12">
                                <v-uploader
                                    :column-uploader="true"
                                    uploader-text="انتخاب فایل PDF"
                                    entity-id="{{ $product->id }}"
                                    entity-type="{{ $product->getMorphClass() }}"
                                    :show-downLoad-btn="true"
                                    collection-name="document"
                                    thumb-class="full-width"
                                ></v-uploader>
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
    <script type="module">
        $(function() {

            function quickpayLinesCount(){
                let quickpayVal = $('.quickpay-textarea').val();
                let lines = quickpayVal.split('\n').length; // تعداد خطوط موجود در textarea
                if (quickpayVal.trim() === "") {
                    $('.quickpay-line-count').text(0)
                } else {
                    $('.quickpay-line-count').text(lines)
                }
            }

            $('.quickpay-textarea').on('input', function() {
                quickpayLinesCount();
            });

            quickpayLinesCount();

            $('.quickpay-add-link').click(function (e){
                e.preventDefault();
                let target = $('.quickpay-textarea');
                let value = $(this).data('value');
                let currentVal = target.val();
                if (currentVal.trim() === "") {
                    target.val(value);
                } else {
                    target.val(target.val() + '\n' + value);
                }
                quickpayLinesCount(); // برای به‌روزرسانی تعداد خطوط بلافاصله
            });
        });

    </script>
@endsection
