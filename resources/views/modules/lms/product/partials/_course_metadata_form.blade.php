<div class="content tab-content padding-x col-12 ajax-form active">
    <h2 class="mb-2">متادیتای دوره</h2>
    <form method="post"
          action="{{ safe_route('lms.product.metadata', $product->id) }}"
          data-jsc="ajax-form"
          enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')
        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

        <div class="row justify-content-center">
            <div class="col-lg-12 padding-y">
                <div class="row flex-column">

                    <div class="row align-items-center">

                        <div class="col-xl-12">
                            <div class="input">
                                <label>شعار</label>
                                <input type="text" name="slogan" value="{{ $meta['slogan'] ?? '' }}">
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="textarea">
                                <label>
                                    <span class="subtitle">توضیحات دوره</span>
                                </label>
                                <textarea name="description" class="editor" cols="30" rows="10"
                                          data-et="{{ $product->getMorphClass() }}" data-ei="{{ $product->id }}"
                                          style="min-height: 650px">
                                {!! $product?->description !!}
                            </textarea>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="textarea">
                                <label>توضیح کوتاه</label>
                                <textarea name="short_description"
                                          rows="3">{{ $meta['short_description'] ?? '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="textarea">
                                <label>لینک های دمو
                                    <span class="subtitle text-success">هر لینک در یک خط</span>
                                </label>
                                <textarea class="ltr" name="demo_video_urls"
                                          rows="3">{{ implode("\r\n", $meta['demo_video_urls'] ?? []) }}</textarea>
                            </div>
                        </div>
                        <hr>
                        <div class="col-xl-6">
                            <div class="input">
                                <label>عنوان سئو</label>
                                <input type="text" name="seo_title" value="{{ $seo['title'] ?? '' }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="input">
                                <label>توضیح سئو</label>
                                <input type="text" name="seo_description" value="{{ $seo['description'] ?? '' }}">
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
    <div class="line-separator mt-0"></div>
    <h2 class="mb-2">آپلود بنر (کاور ویدیو)</h2>
    <form class="padding-x col-12 ajax-form" method="post"
          action="{{ safe_route('lms.product.banner.upload', $product->id) }}"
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
                                <input type="text" name="title" value="{{ get_media_title($product->banner) }}">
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
                            @if(!empty($product->banner))
                                <a class="btn-success w-100 sm" target="_blank"
                                   href="{{ get_media_url($product->banner) }}">دانلود</a>
                            @else
                                <button type="button" class="btn btn-secondary w-100 sm" disabled>دانلود
                                </button>
                            @endif
                        </div>
                        <div id="banner-container">
                            <img class="mt-3 radius-3" height="100"
                                 src="{{ get_media_url($product->banner) }}" alt="">
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </form>
    <div class="line-separator mt-0"></div>
    <h2 class="mb-2">ویدیوی معرفی</h2>
    <form class="mt-4" method="post"
          action="{{ safe_route('lms.product.intro-video.upload', $product->id) }}"
          data-jsc="ajax-form"
          enctype="multipart/form-data"
          data-after-success="refresh"
    >
        @csrf
        @method('PUT')
        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="row flex-column">

                    <div class="row align-items-center">

                        <div class="col-xl-6">
                            <div class="input">
                                <input type="text" name="title" value="{{ get_media_title($product->intro_video) }}">
                                <label>عنوان</label>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="btn sm w-100 position-relative">
                                <i class="si-image-download"></i>
                                انتخاب ویدیو
                                <input type="file" name="file" id="banner_file" class="d-none">
                            </label>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn-primary px-5 w-100 sm">آپلود ویدیو معرفی
                            </button>
                        </div>

                        <div class="col-md-1">
                            @if(get_media_url($product->intro_video) !== '')
                                <a class="btn-success w-100 sm" target="_blank"
                                   href="{{ get_media_url($product->intro_video) }}">دانلود</a>
                            @else
                                <button type="button" class="btn btn-secondary w-100 sm" disabled>دانلود
                                </button>
                            @endif
                        </div>
                        @if(get_media_url($product->intro_video) !== '')
                            <div>
                                <video controls class="img-fluid" width="400px"
                                       src="{{ get_media_url($product?->intro_video) }}" type="video/mp4"></video>
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>

    </form>
    <div class="line-separator mt-0"></div>
    <h2 class="mb-2">کاتالوگ</h2>
    {{--کاتالوگ--}}
    <form method="post"
          action="{{ safe_route('lms.product.catalogue.upload', $product->id) }}"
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
                                       value="{{ get_media_title($product->catalogue) }}">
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
                            @if(get_media_url($product->catalogue) !== '')
                                <a class="btn-success w-100 sm" target="_blank"
                                   href="{{ get_media_url($product->catalogue) }}">دانلود</a>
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
</div>
