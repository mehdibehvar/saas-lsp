@extends('layouts.base')
@section('title', 'تنظیمات')
@section('content')
    <div class="dash-content p-stable">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-gear-2"></i>
                    <div class="text">
                        <span class="title">تنظیمات</span>
                    </div>
                </div>
            </div>
            <div class="content padding">
                <form class="ajax-form" method="post" action="http://ada.static//app/product/save">
                    <div class="line-separator first">لیبل جداکننده بخش‌ها</div>

                    <div class="row mb-3 align-items-center">
                        <div class="col-sm-4">
                            <label>اینپوت مدل ۱ </label>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" name="title" placeholder="مثال: آموزش پایتون مقدماتی" value="">
                        </div>
                    </div>
                    <div class="row mb-3 align-items-center">
                        <div class="col-sm-4">
                            <label>اینپوت مدل ۲</label>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input type="text" name="title" value="">
                                <label>عنوان محصول</label>
                            </div>
                        </div>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-sm-4">
                            <label>slug</label>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" name="slug" class="ltr" placeholder="ex: python-beginner" value="">
                        </div>
                    </div>

                    <div class="row my-3 align-items-center">
                        <div class="col-sm-4">
                            <label>تاریخ شروع دوره</label>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" name="starts_at" class="datepicker ltr pdp-el" pdp-id="pdp-8367329">
                        </div>
                        <div class="col-sm-4">
                            <label>تاریخ انتشار اولین جلسه دوره</label>
                        </div>
                    </div>

                    <div class="row my-3 align-items-center">
                        <div class="col-sm-4">
                            <label>مدت زمان پیشهادی برای یادگیری</label>
                        </div>
                        <div class="col-sm-4">
                            <select name="estimated_time">
                                <option>انتخاب کنید ...ption>
                                <option value="7">یک هفته</option>
                                <option value="14">دو هفته</option>
                            </select>
                        </div>
                    </div>

                    <div class="row my-3 align-items-center">
                        <div class="col-sm-4">
                            <label>مصاحبه کننده گان اختصاصی:</label>
                        </div>
                        <div class="col-sm-4">
                            <div class="select-js"></div>
                        </div>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-sm-4">
                            <label>نوع محصول</label>
                        </div>
                        <div class="col-sm-8">
                            <label class="ms-3"><input type="radio" name="type" value="expert_course" checked="checked">دوره
                                جامع، ترمی</label>
                            <label class="ms-3"><input type="radio" name="type" value="mini_course">دوره کوتاه</label>
                            <label class="ms-3"><input type="radio" name="type" value="webinar">وبینار</label>
                        </div>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-sm-4">
                            <label>محافظت از دوره (با اسپات پلیر)</label>
                        </div>
                        <div class="col-sm-8">
                            <input class="switch" type="checkbox" name="is_protected">
                        </div>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-sm-4">
                            <label>محافظت از دوره (با اسپات پلیر)</label>
                        </div>
                        <div class="col-sm-8">
                            <label>
                                <input class="switch" type="checkbox" name="is_protected">
                                محافظت کن
                            </label>
                        </div>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-sm-4">
                            <label>محافظت از دوره</label>
                        </div>
                        <div class="col-sm-8">
                            <label>
                                <input type="checkbox" name="is_protected">
                                محافظت کن
                            </label>
                        </div>
                    </div>

                    <div class="row my-3 align-items-center">
                        <div class="col-sm-4">
                            <label>تعداد جلسات دموی دوره؟</label>
                        </div>
                        <div class="col-sm-1">
                            <input class="text-center" type="number" min="3" max="15" name="demo_items" value="3"
                                   autocomplete="off">
                        </div>
                        <div class="col-sm-4">
                            <label>جلسه</label>
                        </div>
                    </div>

                    <div class="col-12 border-bottom border-light my-4"></div>
                    <div class="my-3 row align-items-center">
                        <div class="col-sm-4">
                            <label>آدرس بنر (سایز استاندارد لطفا)</label>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-group">
                                <input type="text" name="banner_file" id="banner_file" class="ltr"
                                       placeholder="https://..." value="">
                                <a class="btn si-export-r" href="https://7learn.com/uploader/" target="_blank"></a>
                            </div>
                        </div>
                    </div>
                    <div class="my-3 row align-items-center">
                        <div class="col-lg-9">
                            <textarea name="" id="" cols="30" rows="2" placeholder="مدل ۱: textarea"></textarea>
                        </div>
                    </div>
                    <div class="my-3 row align-items-center">
                        <div class="col-lg-9">
                            <div class="input textarea">
                                <textarea name="" id="" cols="30" rows="2"></textarea>
                                <label>مدل ۲: textarea</label>
                            </div>
                        </div>
                    </div>
                    <div class="my-3 row align-items-center">
                        <div class="col-lg-9">
                            <div class="editor" name="desc"></div>
                        </div>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-12">
                            <button type="submit" class="btn-primary px-5">ذخیره و ارسال</button>
                        </div>
                    </div>
                    <div class="ajax-response mt-4"></div>
                </form>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::date-picker')
    @include('Script::magic-suggest')
@endsection
