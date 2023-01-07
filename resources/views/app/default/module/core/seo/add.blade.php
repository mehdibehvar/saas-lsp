@extends('app.default.layout.base')
@section('title', 'دسته بندی‌ها و برچسب‌ها')
@section('content')
    <div class="dash-content p-stable">
        <section class="parent">
            <form action="{{route('core.seo.create')}}" method="post">
                @csrf
                <input type="hidden" name="et" value="{{ request()->get('et') ?? 'post' }}">
                <input type="hidden" name="ei" value="{{ request()->get('ei') ?? 12 }}">
                {{--عمومی--}}
                <div class="tab-content active padding-top">
                    <div class="line-separator first">تگ‌های متا</div>
                    <div class="card padding bg-secondary-3 mb-2">
                        <div class="px-0">
                            <div class="input-group">
                                <label>عنوان سئو</label>
                                <input type="text" name="seo[title]">
                            </div>
                        </div>
                        <span class="t-subtitle align-items-start px-0">این چیزی است که وقتی این نوشته در نتایج جستجو نشان داده می شود، در خط اول ظاهر می شود.</span>
                    </div>
                    <div class="card padding bg-secondary-3 mb-2">
                        <div class="input textarea">
                            <textarea name="seo[description]"></textarea>
                            <label>توضیحات سئو</label>
                        </div>
                        <span class="t-subtitle align-items-start px-0">این همان توضیحی است که هنگام نمایش در نتایج جستجو دیده می شود.</span>
                    </div>
                    <div class="card padding bg-secondary-3 mb-2">
                        <div class="px-0">
                            <div class="input-group">
                                <label>کلمه کلیدی اصلی</label>
                                <input type="text" name="seo[focus_keyword]">
                            </div>
                        </div>
                    </div>
                    <div class="card padding bg-secondary-3 mb-2">
                        <div class="px-0">
                            <div class="input-group">
                                <label>کیووردهای سئو</label>
                                <select id="ms-seo-keyboards" name="seo[keywords][]"></select>
                            </div>
                        </div>
                    </div>
                    <div class="card padding bg-secondary-3 mb-2">
                        <div class="px-0">
                            <div class="input-group ltr">
                                <label>Canonical Url</label>
                                <input type="text" name="seo[canonical_url]">
                            </div>
                        </div>
                    </div>
                    <div class="card padding bg-secondary-3 mb-2">
                        <div class="px-0">
                            <div class="row align-items-center">
                                <div class="col-xl-4">
                                    <label>محدودسازی دسترسی Crawler ها</label>
                                </div>
                                <div class="col-xl-8">
                                    <label class="ms-4">
                                        <input class="switch" type="checkbox" name="seo[noindex]" id="noindex">
                                        صفحه noindex شود
                                    </label>
                                    <label class="ms-4">
                                        <input class="switch" type="checkbox" name="seo[nofollow]" id="nofollow">
                                        صفحه nofollow شود
                                    </label>
                                    <label class="ms-4">
                                        <input class="switch" type="checkbox" name="seo[is_pillar]" id="is_pillar">
                                        محتوای اصلی؟
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{--Open Graph--}}
                <div class="tab-content active padding-top">
                    <div class="line-separator first">فیلدهای عمومی</div>
                    <div class="card padding bg-secondary-3 mb-2">
                        <div class="px-0">
                            <div class="input-group">
                                <label>عنوان صفحه</label>
                                <input type="text" name="seo[og][title]">
                            </div>
                        </div>
                    </div>
                    <div class="card padding bg-secondary-3 mb-2">
                        <div class="input textarea">
                            <textarea name="seo[og][description]"></textarea>
                            <label>توضیح</label>
                        </div>
                    </div>
                    <div class="card padding bg-secondary-3 mb-2">
                        <div class="px-0">
                            <div class="input-group">
                                <label>نوع صفحه</label>
                                <select name="seo[og][type]"></select>
                            </div>
                        </div>
                    </div>
                    <div class="card padding bg-secondary-3 mb-2">
                        <div class="px-0">
                            <div class="input-group ltr">
                                <label>Url</label>
                                <input type="text" name="seo[og][url]">
                            </div>
                        </div>
                    </div>
                    <div class="card padding bg-secondary-3 mb-2">
                        <div class="px-0">
                            <div class="input">
                                <label>تصویر شاخص (سایز استاندارد لطفا)</label>
                                <input type="text" name="seo[og][image]" class="ltr">
                                <a class="btn si-export-r" href="https://7learn.com/uploader/" target="_blank"></a>
                            </div>
                        </div>
                        <span class="t-subtitle align-items-start px-0">به صورت پیش فرض تصویر شاخص هر صفحه است اما شما امکان تغییر تصویر را دارید</span>
                    </div>
                    <div class="card padding bg-secondary-3 mb-2">
                        <div class="px-0">
                            <div class="input-group max-w-fit">
                                <label>زبان محلی که برای آن محتوا نوشتید</label>
                                <select name="seo[og][locale]" id="">
                                    <option value="fa">FA - فارسی</option>
                                    <option value="en">EN - انگلیسی</option>
                                    <option value="de">DE - آلمانی</option>
                                    <option value="ar">AR - عربی</option>
                                </select>
                            </div>
                        </div>
                        <span class="t-subtitle align-items-start px-0">به عنوان مثال برای زبان فارسی می توان از عبارت رو به رو استفاده کرد fa_IR</span>
                    </div>
                    <div class="line-separator">فیلدهای مقاله</div>
                    <div class="card padding bg-secondary-3 mb-2">
                        <div class="px-0">
                            <div class="row">
                                <div class="col-xxl-6 col-lg-12 col-md-6">
                                    <div class="input-group">
                                        <label>زمان انتشار مقاله</label>
                                        <input type="text" name="seo[og][article:published_time]"
                                               class="datepicker ltr">
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-lg-12 col-md-6">
                                    <div class="input-group">
                                        <label>آخرین زمانی که مقاله را تغییر دادیم</label>
                                        <input type="text" name="seo[og][article:modified_time]"
                                               class="datepicker ltr">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card padding bg-secondary-3 mb-2">
                        <div class="px-0">
                            <div class="row">
                                <div class="col-xxl-6 col-lg-12 col-md-6">
                                    <div class="input-group">
                                        <label>نام نویسنده مقاله</label>
                                        <select name="seo[og][article:author]" id="">
                                            <option value="1">{{ FAKER('full_name') }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-lg-12 col-md-6">
                                    <div class="input-group">
                                        <label>نام دسته بندی مقاله</label>
                                        <select name="seo[og][article:section]" id="">
                                            <option value="1">{{ FAKER('cat_fa') }}</option>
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
                                            <option value="image/avif">image/avif</option>
                                            <option value="">image/jpeg</option>
                                            <option value="">image/jpg</option>
                                            <option value="">image/jfif</option>
                                            <option value="">image/png</option>
                                            <option value="">image/svg+xml</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-12 col-md-4">
                                    <div class="input-group">
                                        <label>ارتفاع تصویر</label>
                                        <input type="number" name="seo[og][image:height]">
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-12 col-md-4">
                                    <div class="input-group">
                                        <label>عرض تصویر</label>
                                        <input type="number" name="seo[og][image:width]">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="input textarea">
                                        <textarea name="seo[og][image:alt]"></textarea>
                                        <label>توضیحات کوتاه درباره تصویر</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="btn-success sm me-2 mt-2 mt-sm-0 d-none d-lg-inline-flex">
                    <i class="si-check-circle"></i>
                    انتشار نهایی
                </button>
            </form>
        </section>
    </div>
@endsection

@section('footer')
    @include('AppScript::magic-suggest')
    @include('AppScript::date-picker')

    <script>
        $('#ms-seo-keyboards').magicSuggest({
            placeholder: 'تایپ کنید ...',
            cls: 'select-js w-100',
        });
    </script>
@endsection
