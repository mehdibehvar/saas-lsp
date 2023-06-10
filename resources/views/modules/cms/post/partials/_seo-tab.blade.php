<form action="{{route('core.seo.create')}}" method="post"
      data-jsc="ajax-form">
    @csrf
    <input type="hidden" name="et" value="post">
    <input type="hidden" name="ei" value="{{ $post->id }}">
    <div class="line-separator text-primary first">سئو تگ‌های عمومی</div>
    {{--عمومی--}}
    <div class="line-separator first">تگ‌های متا</div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="input-group">
                <label>عنوان سئو</label>
                <input type="text" name="seo[title]" value="{{ $post->seo['title'] ?? '' }}">
            </div>
        </div>
        <span class="t-subtitle align-items-start px-0">این چیزی است که وقتی این نوشته در نتایج جستجو نشان داده می شود، در خط اول ظاهر می شود.</span>
    </div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="input textarea">
            <textarea name="seo[description]">{{ $post->seo['description'] ?? '' }}</textarea>
            <label>توضیحات سئو</label>
        </div>
        <span
            class="t-subtitle align-items-start px-0">این همان توضیحی است که هنگام نمایش در نتایج جستجو دیده می شود.</span>
    </div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="input-group">
                <label>کلمه کلیدی اصلی</label>
                <input type="text" name="seo[focus_keyword]"
                       value="{{ $post->seo['focus_keyword'] ?? '' }}">
            </div>
        </div>
    </div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="input-group">
                <label>کیووردهای سئو</label>
                <select class="select2-tags" name="seo[keywords][]" multiple="multiple">
                    @foreach($post->seo['keywords'] ?? [] as $keyword)
                        <option value="{{ $keyword }}"
                                selected="selected">{{ $keyword }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="input-group ltr">
                <label>Canonical Url</label>
                <input type="text" name="seo[canonical_url]"
                       value="{{ $post->seo['canonical_url'] ?? '' }}">
            </div>
        </div>
    </div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="row align-items-center">
                <div class="col-xl-12">
                    <label class="ms-4">
                        <input class="switch" type="checkbox" name="seo[noindex]" id="noindex"
                               @if(($post->seo['noindex'] ?? '') == 'on') checked="checked" @endif>
                        صفحه noindex شود
                    </label>
                    <br>
                    <label class="ms-4">
                        <input class="switch" type="checkbox" name="seo[nofollow]"
                               id="nofollow"
                               @if(($post->seo['nofollow'] ?? '') == 'on') checked="checked" @endif>
                        صفحه nofollow شود
                    </label>
                    <br>
                    <label class="ms-4">
                        <input class="switch" type="checkbox" name="seo[is_pillar]"
                               id="is_pillar"
                               @if(($post->seo['is_pillar'] ?? '') == 'on') checked="checked" @endif>
                        محتوای پیلار است
                    </label>
                </div>
            </div>
        </div>
    </div>
    {{--    <button class="btn-primary sm me-auto">--}}
    {{--        <i class="si-diskette d-none d-sm-inline-flex"></i>--}}
    {{--        ذخیره--}}
    {{--    </button>--}}
    <div class="line-separator text-primary mt-4">سئو تگ‌های اپن‌گراف</div>
    {{--Open Graph--}}
    <div class="line-separator first">فیلدهای عمومی</div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="input-group">
                <label>عنوان صفحه</label>
                <input type="text" name="seo[og][title]"
                       value="{{ $post->seo['og']['title'] ?? '' }}">
            </div>
        </div>
    </div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="input textarea">
                                    <textarea
                                        name="seo[og][description]">{{ $post->seo['og']['description'] ?? '' }}</textarea>
            <label>توضیح</label>
        </div>
    </div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="input-group">
                <label>نوع صفحه</label>
                <select name="seo[og][type]">
                    <option value="">انتخاب کنید</option>
                    @foreach(\App\Modules\CMS\Enums\PostType::cases() as $postType)
                        <label>
                            <option value="{{ $postType }}"
                                    @if($postType->value == ($post->seo['og']['type'] ?? '')) checked="checked" @endif>
                                {{ $postType->toPersian() }}
                                <i class="icon {{ $postType->icon() }} me-auto ms-0"></i>
                        </label>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="input-group ltr">
                <label>Url</label>
                <input type="text" name="seo[og][url]"
                       value="{{ $post->seo['og']['url'] ?? '' }}">
            </div>
        </div>
    </div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="input">
                <label>تصویر شاخص (سایز استاندارد لطفا)</label>
                <input type="text" name="seo[og][image]" class="ltr"
                       value="{{ $post->seo['og']['image'] ?? '' }}">
                <a class="btn si-export-r" href="https://7learn.com/uploader/"
                   target="_blank"></a>
            </div>
        </div>
        <span class="t-subtitle align-items-start px-0">به صورت پیش فرض تصویر شاخص هر صفحه است اما شما امکان تغییر تصویر را دارید</span>
    </div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="input-group max-w-fit">
                <label>زبان محلی که برای آن محتوا نوشتید</label>
                <select name="seo[og][locale]" id="">
                    <option value="">انتخاب کنید</option>
                    <option @if($post->seo['og']['locale'] ?? '' == 'fa_IR') selected="selected"
                            @endif value="fa_IR">FA_IR - فارسی
                    </option>
                    <option @if($post->seo['og']['locale'] ?? '' == 'en') selected="selected"
                            @endif value="en">EN - انگلیسی
                    </option>
                    <option @if($post->seo['og']['locale'] ?? '' == 'de') selected="selected"
                            @endif value="de">DE - آلمانی
                    </option>
                    <option @if($post->seo['og']['locale'] ?? '' == 'ar') selected="selected"
                            @endif value="ar">AR - عربی
                    </option>
                </select>
            </div>
        </div>
        <span class="t-subtitle align-items-start px-0">به عنوان مثال برای زبان فارسی می توان از عبارت رو به رو استفاده کرد fa_IR</span>
    </div>
    <div class="line-separator">فیلدهای مقاله</div>
    {{--    <div class="card padding bg-secondary-3 mb-2">--}}
    {{--        <div class="px-0">--}}
    {{--            <div class="row">--}}
    {{--                <div class="col-xxl-6 col-lg-12 col-md-6">--}}
    {{--                    <div class="input-group">--}}
    {{--                        <label>زمان انتشار مقاله</label>--}}
    {{--                        <input type="text" name="seo[og][article:published_time]"--}}
    {{--                               class="datepicker ltr"--}}
    {{--                               value="{{ $post->seo['og']['article:published_time'] ?? '' }}">--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--                <div class="col-xxl-6 col-lg-12 col-md-6">--}}
    {{--                    <div class="input-group">--}}
    {{--                        <label>آخرین زمانی که مقاله را تغییر دادیم</label>--}}
    {{--                        <input type="text" name="seo[og][article:modified_time]"--}}
    {{--                               class="datepicker ltr"--}}
    {{--                               value="{{ $post->seo['og']['article:modified_time'] ?? '' }}">--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="row">
                <div class="col-xxl-6 col-lg-12 col-md-6">
                    <div class="input-group">
                        <label>نام نویسنده مقاله</label>
                        <select name="seo[og][article:author]" id="">
                            <option value="">لیست نویسنده ها</option>
                            @foreach($authors as $author)
                                <option
                                    @if($post->seo['og']['article:author'] ?? '' == $author->id) selected="selected"
                                    @endif
                                    value="{{ $author->id }}">{{ $author->display_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-xxl-6 col-lg-12 col-md-6">
                    <div class="input-group">
                        <label>نام دسته بندی مقاله</label>
                        <select name="seo[og][article:section]" id="">
                            <option value="">لیست دسته بندی ها</option>
                            @foreach($categories as $category)
                                <option
                                    @if($post->seo['og']['article:section'] ?? '' == $category->id) selected="selected"
                                    @endif value="{{ $category->id }}">{{ $category->name_fa }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="line-separator">فیلدهای تصویر مقاله</div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="row">
                <div class="col-xl-4 col-lg-12 col-md-4">
                    <div class="input-group">
                        <label>فرمت تصویر</label>
                        <select name="seo[og][image:type]" id="" class="ltr">
                            <option value="">انتخاب کنید</option>
                            <option
                                @if($post->seo['og']['image:type'] ?? '' == 'image/avif') selected="selected"
                                @endif value="image/avif">image/avif
                            </option>
                            <option
                                @if($post->seo['og']['image:type'] ?? '' == 'image/jpeg') selected="selected"
                                @endif value="image/jpeg">image/jpeg
                            </option>
                            <option
                                @if($post->seo['og']['image:type'] ?? '' == 'image/jpg') selected="selected"
                                @endif value="image/jpg">image/jpg
                            </option>
                            <option
                                @if($post->seo['og']['image:type'] ?? '' == 'image/jfif') selected="selected"
                                @endif value="image/jfif">image/jfif
                            </option>
                            <option
                                @if($post->seo['og']['image:type'] ?? '' == 'image/png') selected="selected"
                                @endif value="image/png">image/png
                            </option>
                            <option
                                @if($post->seo['og']['image:type'] ?? '' == 'image/svg+xml') selected="selected"
                                @endif value="image/svg+xml">image/svg+xml
                            </option>
                        </select>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-12 col-md-4">
                    <div class="input-group">
                        <label>ارتفاع تصویر</label>
                        <input type="number" name="seo[og][image:height]"
                               value="{{ $post->seo['og']['image:height'] ?? '' }}">
                    </div>
                </div>
                <div class="col-xl-4 col-lg-12 col-md-4">
                    <div class="input-group">
                        <label>عرض تصویر</label>
                        <input type="number" name="seo[og][image:width]"
                               value="{{ $post->seo['og']['image:width'] ?? '' }}">
                    </div>
                </div>
                <div class="col-12">
                    <div class="input textarea">
                                                <textarea
                                                    name="seo[og][image:alt]">{{ $post->seo['og']['image:alt'] ?? '' }}</textarea>
                        <label>توضیحات کوتاه درباره تصویر</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button class="btn-primary sm me-auto">
        <i class="si-diskette d-none d-sm-inline-flex"></i>
        ذخیره
    </button>
    {{--    --}}{{--اسکیما--}}
    {{--    <div class="tab-content padding-top">--}}
    {{--    </div>--}}
</form>
