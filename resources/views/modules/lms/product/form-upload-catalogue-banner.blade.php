@extends('layouts.base')
@section('title', 'ویرایش اطلاعات محصول')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('lms.product.list')=>'محصولات','ویرایش اطلاعات محصول'])
    @endcomponent
@endsection
@section('content')

    <div class="dash-content">
        <section class="gap-0">
            <div class="header p-0 card-info sticky-header">
                <section data-jsc="tabs">
                    <div class="header p-0 card-info border-radius-0">
                        <a class="item active">
                            <i class="icon si-info"></i>
                            <div class="text">
                                <span class="title">ویرایش اطلاعات:  {{ $product->title }}</span>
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
                    {{--متادیتا--}}
                    @relativeInclude('partials._course_metadata_form', compact('product','meta'))
                    {{--رنگ و آیکن--}}
                    <form class="content tab-content padding-x col-12 ajax-form" method="post"
                          action="{{ safe_route('lms.product.set-color.upload', $product->id) }}"
                          data-jsc="ajax-form"
                          enctype="multipart/form-data"
                          data-after-success="refresh">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                        <div class="row align-items-stretch padding" id="app">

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
                                            <div class="col-lg" >
                                                <v-uploader
                                                    :simple-uploader="true"
                                                    entity-id="{{$product->id}}"
                                                    entity-type="lms_products"
                                                    collection-name="icon"
                                                    clear-media="0"
                                                ></v-uploader>
                                                {{-- <label class="btn sm w-100 position-relative">
                                                    آپلود
                                                    <input type="file" name="icon_single_color" id="icon_single_color"
                                                           class="d-none">
                                                </label> --}}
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
                                                <v-uploader
                                                    :simple-uploader="true"
                                                    entity-id="{{$product->id}}"
                                                    entity-type="lms_products"
                                                    collection-name="icon_multiple_color"
                                                    clear-media="0"
                                                ></v-uploader>
                                                {{-- <label class="btn sm w-100 position-relative">
                                                    آپلود
                                                    <input type="file" name="icon_multi_color" id="icon_multi_color"
                                                           class="d-none">
                                                </label> --}}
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
                        <form action="{{ safe_route('lms.product.delete', $product->id) }}" method="post" class="mt-4"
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
                                    <button type="submit" class="btn-danger px-5"><i class="icon si-trash-2-r"></i>حذف
                                        دوره
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    @if(!empty(config('services.video_streaming.api_key')))
                        <div class="content tab-content padding-x col-12">
                            @if(empty($product->stream_id))
                                <h4 class="mt-4">
                                    درون‌ریزی جلسات از
                                    <span class="text-primary">{{ config('services.video_streaming.provider') }}</span>
                                </h4>
                                <form action="{{ safe_route('lms.product.import-items', $product->id) }}" method="post"
                                      class="mt-4"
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
                                        <div class="col-3">
                                            <button type="submit" class="btn-success px-5"><i
                                                    class="icon si-import-3-r"></i>ایمپورت
                                                جلسات
                                            </button>
                                        </div>
                                    </div>
                                </form>
                                <div class="line-separator mt-0"></div>
                            @endif
                            <h4 class="mt-4">
                                انتقال جلسات ویدیویی به
                                <span class="text-primary">{{ config('services.video_streaming.provider') }}</span>
                                ({{ to_persian($uploadedVideosCountToStreamService) }} از {{ to_persian($mainVideosCount) }} جلسه در کاویمو آپلود شده‌اند)
                            </h4>

                            <form action="{{ safe_route('lms.product.upload-to-stream-service', $product->id) }}" method="post"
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
            </div>
        </section>
    </div>

@endsection

@section('footer')
    @include('Script::ckeditor')
@endsection
