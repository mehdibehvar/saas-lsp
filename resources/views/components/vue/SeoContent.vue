<script setup>
import { ref } from "vue";
import { post } from '../../../assets/js/app/utilities/httpClient/httpClient';
const formData = ref({});

const handleSubmitForm = async () => {
    try {
        const response = await post('marketing/seo/create',formData.value);
        console.log(response);
    } catch (error) {
        console.error(error)
    }
}

</script>

<template>
    <form @submit="handleSubmitForm">
        <div class="line-separator text-primary first">سئو تگ‌های عمومی</div>
        <!-- {{--عمومی--}} -->
        <div class="line-separator first">تگ‌های متا</div>
        <div class="card padding bg-secondary-3 mb-2">
            <div class="px-0">
                <div class="input-group">
                    <label>عنوان سئو</label>
                    <input type="text" name="seo[title]" value="">
                </div>
            </div>
            <span class="t-subtitle align-items-start px-0">این چیزی است که وقتی این نوشته در نتایج جستجو نشان داده می
                شود، در خط اول ظاهر می شود.</span>
        </div>
        <div class="card padding bg-secondary-3 mb-2">
            <div class="input textarea">
                <textarea name="seo[description]"></textarea>
                <label>توضیحات سئو</label>
            </div>
            <span class="t-subtitle align-items-start px-0">این همان توضیحی است که هنگام نمایش در نتایج جستجو دیده می
                شود.</span>
        </div>
        <div class="card padding bg-secondary-3 mb-2">
            <div class="px-0">
                <div class="input-group">
                    <label>کلمه کلیدی اصلی</label>
                    <input type="text" name="seo[focus_keyword]" value="">
                </div>
            </div>
        </div>
        <div class="card padding bg-secondary-3 mb-2">
            <div class="px-0">
                <div class="input-group">
                    <label>کیووردهای سئو</label>
                    <select class="select2-tags" name="seo[keywords][]" multiple="multiple">
                        <!-- @foreach($transformer['post']->seo['keywords'] ?? [] as $keyword) -->
                        <option value="" selected="selected">keyword </option>

                    </select>
                </div>
            </div>
        </div>
        <div class="card padding bg-secondary-3 mb-2">
            <div class="px-0">
                <div class="input-group ltr">
                    <label>Canonical Url</label>
                    <input type="text" name="seo[canonical_url]" value="">
                </div>
            </div>
        </div>
        <div class="card padding bg-secondary-3 mb-2">
            <div class="px-0">
                <div class="row align-items-center">
                    <div class="col-xl-12">
                        <label class="ms-4">
                            <input class="switch" type="checkbox" name="seo[noindex]" id="noindex" checked="checked">
                            صفحه noindex شود
                        </label>
                        <br>
                        <label class="ms-4">
                            <input class="switch" type="checkbox" name="seo[nofollow]" id="nofollow" checked="checked">
                            صفحه nofollow شود
                        </label>
                        <br>
                        <label class="ms-4">
                            <input class="switch" type="checkbox" name="seo[is_pillar]" id="is_pillar"
                                checked="checked">
                            محتوای پیلار است
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="line-separator text-primary mt-4">سئو تگ‌های اپن‌گراف</div>
        <!-- {{--Open Graph--}} -->
        <div class="line-separator first">فیلدهای عمومی</div>
        <div class="card padding bg-secondary-3 mb-2">
            <div class="px-0">
                <div class="input-group">
                    <label>عنوان صفحه</label>
                    <input type="text" name="seo[og][title]" value="">
                </div>
            </div>
        </div>
        <div class="card padding bg-secondary-3 mb-2">
            <div class="input textarea">
                <textarea name="seo[og][description]">transformer['post']->seo['og']['description'] ?? '' }}</textarea>
                <label>توضیح</label>
            </div>
        </div>
        <div class="card padding bg-secondary-3 mb-2">
            <div class="px-0">
                <div class="input">
                    <label>تصویر شاخص (سایز استاندارد لطفا)</label>
                    <input type="text" name="seo[og][image]" class="ltr" value="">
                    <a class="btn si-export-r" href="https://7learn.com/uploader/" target="_blank"></a>
                </div>
            </div>
            <span class="t-subtitle align-items-start px-0">به صورت پیش فرض تصویر شاخص هر صفحه است اما شما امکان تغییر
                تصویر را دارید</span>
        </div>
        <div class="card padding bg-secondary-3 mb-2">
            <div class="px-0">
                <div class="input-group max-w-fit">
                    <label>زبان محلی که برای آن محتوا نوشتید</label>
                    <select name="seo[og][locale]" id="">
                        <option value="">انتخاب کنید</option>
                        <option selected="selected" value="fa_IR">FA_IR - فارسی
                        </option>
                        <option selected="selected" value="en">EN - انگلیسی
                        </option>
                        <option selected="selected" value="de">DE - آلمانی
                        </option>
                        <option selected="selected" value="ar">AR - عربی
                        </option>
                    </select>
                </div>
            </div>
            <span class="t-subtitle align-items-start px-0">به عنوان مثال برای زبان فارسی می توان از عبارت رو به رو
                استفاده کرد fa_IR</span>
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
                                <option selected="selected" value="image/avif">image/avif
                                </option>
                                <option selected="selected" value="image/jpeg">image/jpeg
                                </option>
                                <option selected="selected" value="image/jpg">image/jpg
                                </option>
                                <option selected="selected" value="image/jfif">image/jfif
                                </option>
                                <option selected="selected" value="image/png">image/png
                                </option>
                                <option selected="selected" value="image/svg+xml">image/svg+xml
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-12 col-md-4">
                        <div class="input-group">
                            <label>ارتفاع تصویر</label>
                            <input type="number" name="seo[og][image:height]" value="">
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-12 col-md-4">
                        <div class="input-group">
                            <label>عرض تصویر</label>
                            <input type="number" name="seo[og][image:width]" value="">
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
        <button type="submit" class="btn-primary sm me-auto">
            <i class="si-diskette d-none d-sm-inline-flex"></i>
            ذخیره
        </button>
    </form>

</template>