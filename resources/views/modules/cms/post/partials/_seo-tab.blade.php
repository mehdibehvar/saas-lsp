
    <div class="line-separator text-primary first">سئو تگ‌های عمومی</div>
    عمومی
    <div class="line-separator first">تگ‌های متا</div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="input-group">
                <label>عنوان سئو</label>
                <input type="text" name="seo[title]" value="{{ $seo->title ?? '' }}">
            </div>
        </div>
        <span class="t-subtitle align-items-start px-0">این چیزی است که وقتی این نوشته در نتایج جستجو نشان داده می شود، در خط اول ظاهر می شود.</span>
    </div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="input textarea">
            <textarea name="seo[description]">{{ $seo->description ?? '' }}</textarea>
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
                       value="{{ $seo->focus_keyword ?? '' }}">
            </div>
        </div>
    </div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="input-group">
                <label>کیووردهای سئو</label>
                <select class="select2-tags" name="seo[keywords][]" multiple="multiple">
                    @foreach($seo->keywords ?? [] as $keyword)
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
                       value="{{ $seo->canonical_url ?? '' }}">
            </div>
        </div>
    </div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="row align-items-center">
                <div class="col-xl-12">
                    <label class="ms-4">
                        <input class="switch" type="checkbox" name="seo[noindex]" id="noindex"
                               @if(($seo->noindex ?? '') == 'on') checked="checked" @endif>
                        صفحه noindex شود
                    </label>
                    <br>
                    <label class="ms-4">
                        <input class="switch" type="checkbox" name="seo[nofollow]"
                               id="nofollow"
                               @if(($seo->nofollow ?? '') == 'on') checked="checked" @endif>
                        صفحه nofollow شود
                    </label>
                    <br>
                    <label class="ms-4">
                        <input class="switch" type="checkbox" name="seo[is_pillar]"
                               id="is_pillar"
                               @if(($seo->is_pillar ?? '') == 'on') checked="checked" @endif>
                        محتوای پیلار است
                    </label>
                </div>
            </div>
        </div>
    </div>
    <div class="line-separator text-primary mt-4">سئو تگ‌های اپن‌گراف</div>
    {{--Open Graph--}}
    @php
        $og = $seo->og ?? [];
        $og = (array)$og;
    @endphp
    <div class="line-separator first">فیلدهای عمومی</div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="input-group">
                <label>عنوان صفحه</label>
                <input type="text" name="seo[og][title]"
                       value="{{ $og['title'] ?? '' }}">
            </div>
        </div>
    </div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="input textarea">
                                    <textarea
                                        name="seo[og][description]">{{ $og['description'] ?? '' }}</textarea>
            <label>توضیح</label>
        </div>
    </div>
    <div class="card padding bg-secondary-3 mb-2">
        <div class="px-0">
            <div class="input-group max-w-fit">
                <label>زبان محلی که برای آن محتوا نوشتید</label>
                <select name="seo[og][locale]" id="">
                    <option value="">انتخاب کنید</option>
                    <option @if($og['locale'] ?? '' == 'fa_IR') selected="selected"
                            @endif value="fa_IR">FA_IR - فارسی
                    </option>
                    <option @if($og['locale'] ?? '' == 'en') selected="selected"
                            @endif value="en">EN - انگلیسی
                    </option>
                    <option @if($og['locale'] ?? '' == 'de') selected="selected"
                            @endif value="de">DE - آلمانی
                    </option>
                    <option @if($og['locale'] ?? '' == 'ar') selected="selected"
                            @endif value="ar">AR - عربی
                    </option>
                </select>
            </div>
        </div>
        <span class="t-subtitle align-items-start px-0">به عنوان مثال برای زبان فارسی می توان از عبارت رو به رو استفاده کرد fa_IR</span>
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
                                @if($og['image:type'] ?? '' == 'image/avif') selected="selected"
                                @endif value="image/avif">image/avif
                            </option>
                            <option
                                @if($og['image:type'] ?? '' == 'image/jpeg') selected="selected"
                                @endif value="image/jpeg">image/jpeg
                            </option>
                            <option
                                @if($og['image:type'] ?? '' == 'image/jpg') selected="selected"
                                @endif value="image/jpg">image/jpg
                            </option>   
                            <option
                                @if($og['image:type'] ?? '' == 'image/jfif') selected="selected"
                                @endif value="image/jfif">image/jfif
                            </option>
                            <option
                                @if($og['image:type'] ?? '' == 'image/png') selected="selected"
                                @endif value="image/png">image/png
                            </option>
                            <option
                                @if($og['image:type'] ?? '' == 'image/svg+xml') selected="selected"
                                @endif value="image/svg+xml">image/svg+xml
                            </option>
                        </select>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-12 col-md-4">
                    <div class="input-group">
                        <label>ارتفاع تصویر</label>
                        <input type="number" name="seo[og][image:height]"
                               value="{{ $og['image:height'] ?? '' }}">
                    </div>
                </div>
                <div class="col-xl-4 col-lg-12 col-md-4">
                    <div class="input-group">
                        <label>عرض تصویر</label>
                        <input type="number" name="seo[og][image:width]"
                               value="{{ $og['image:width'] ?? '' }}">
                    </div>  
                </div>
                <div class="col-12">
                    <div class="input textarea">
                                                <textarea
                                                    name="seo[og][image:alt]">{{ $og['image:alt'] ?? '' }}</textarea>
                        <label>توضیحات کوتاه درباره تصویر</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button type="submit" class="btn-primary sm me-auto">
        <i class="si-diskette d-none d-sm-inline-flex"></i>
        ذخیره
    </button>