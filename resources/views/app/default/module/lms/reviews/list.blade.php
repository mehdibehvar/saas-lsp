@extends('app.default.layout.base')
@section('title', 'ریویوها')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('app.default.components.general.search-box', ['parent_class' => 'col-lg-3 col-md-5 col-8','input_class' => ''])
                <div class="col-xl-2 col-md-3 col-4 me-auto">
                    <a href="#" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>ثبت
                        <span class="d-none d-sm-flex"> ریویوی جدید</span>
                    </a>
                </div>
            </div>
            <div class="content">
                <div class="list-row active">
                    <div class="content">
                        <div class="scrollable">
                            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ FAKER('full_name') }}">
                            <div class="list-col">
                                <span class="title"><?=FAKER('full_name') ?></span>
                                <small class="subtitle"><?='ثبت شده در '.FAKER('date') ?></small>
                            </div>
                            <div class="separator si-star-r d-none d-md-flex"></div>
                            <div class="list-col sm">
                                <small class="subtitle">امتیاز</small>
                                <span class="title"><?=rand(5,10) ?></span>
                            </div>
                            <div class="list-col lg">
                                <small class="subtitle">دوره</small>
                                <span class="title"><?=FAKER('course') ?></span>
                            </div>
                        </div>
                        <span class="title text-success d-none d-lg-flex">عمومی - تایید شده</span>
                        <a href="" class="row-icon active btn-circle sm si-comment-text"></a>
                    </div>
                    <div class="footer active">
                        <form class="card-inline row ajax-form" method="post" action="/app/mentors/3/changeLevel">
                            <div class="col-sm-6">
                                <select name="rate">
                                    <option value="" selected="selected">امتیاز</option>
                                    <option value="1">۱ - شاکی ناجور</option>
                                    <option value="2">۲ - شاکی</option>
                                    <option value="3">۳ - خیلی ناراضی</option>
                                    <option value="4">۴ - ناراضی</option>
                                    <option value="5">۵ - خنثی</option>
                                    <option value="6">۶ - خنثی</option>
                                    <option value="7">۷ - نیمه راضی</option>
                                    <option value="8">۸ - راضی</option>
                                    <option value="9">۹ - پروموتر</option>
                                    <option value="10" selected="">۱۰ - پروموتر</option>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <select name="status">
                                    <option value="" selected="selected">وضعیت نمایش</option>
                                    <option value="0">منتظر بررسی</option>
                                    <option value="1" selected="">قابل نمایش در سایت</option>
                                    <option value="2">عدم نمایش در سایت</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <div class="input textarea">
                                    <textarea name="comment">به عنوان یکی از دانشجوهای دوره ری اکت می‌خوام تشکر کنم از مجموعه سون لرن. من از این دوره خیلی راضیم ‌. یکی از دلایلی که دوره ری اکت رو از مجموعه سون لرن انتخاب کردم، کامل بودن سرفصل‌ها و پوشش کامل نکات در مباحث بود ‌و اینکه دوره پشتیبانی داره. یکی دیگه از امتیازهای این دوره  علم بالای استاد و لحن بیان ایشون بود که واقعا عالی بود. پروژه محور بودن و وجود مثال‌های زیاد واقعا کار یادگیری رو آسان می‌کنه که در این دوره رعایت شده. در کل از مجموعه سون لرن و این دوره بسیار راضی هستم.</textarea>
                                    <label>توضیحات درخواست کاربر را بنویسید</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input textarea">
                                    <textarea name="criticism"></textarea>
                                    <label>اگر کاربر نقدی به دوره داشته بنویسید</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <input type="text" class="ltr" name="audio_url" value="" placeholder="فایل صوتی ریویو">
                                    <a href="https://7learn.com/uploader/" class="btn si-export-r"></a>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <input type="text" class="ltr" name="video_url" value="" placeholder="فایل ویدیویی ریویو">
                                    <a href="https://7learn.com/uploader/" class="btn si-export-r"></a>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-3 me-auto">
                                <button class="btn-primary w-100">ثبت تغییرات</button>
                            </div>
                        </form>
                    </div>
                </div>
                @for($i=1;$i<=9;$i++)
                    @include('app.default.module.lms.reviews.partials._review-item')
                @endfor
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('app.default.module.lms.reviews.partials._modal-add')
@endsection
@section('footer')
    @include('app.default.scripts.magic-suggest')
    <script>
        $('.select-js-user').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-courses').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
