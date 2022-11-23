@extends('app.default.layout.base')
@section('title', 'دانشجویان')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('app.default.components.general.search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-3','input_class' => ''])
                <div class="col-9 d-flex d-lg-none me-auto ltr">
                    <button class="btn-circle sm si-filter-2 filter-btn"></button>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-2 col-sm-6 d-none d-lg-flex filter-content">
                    <div class="input sm">
                        <input type="text">
                        <label>حداقل پیشرفت</label>
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-2 col-6 d-none d-lg-flex filter-content">
                    <select name="" id="" class="select-js-course-header">
                        <option value=""><?=FAKER('course')?></option>
                        <option value=""><?=FAKER('course')?></option>
                        <option value=""><?=FAKER('course')?></option>
                        <option value=""><?=FAKER('course')?></option>
                        <option value=""><?=FAKER('course')?></option>
                    </select>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-2 col-6 d-none d-lg-flex filter-content">
                    <select name="" id="" class="select-js-subscription-header">
                        <option value="">رایگان</option>
                        <option value="">دمو</option>
                        <option value="">پولی</option>
                    </select>
                </div>
                <div class="col-xl-3 col-lg-12 col-sm-6 ltr d-none d-lg-flex filter-content">
                    <a href="" class="btn-circle sm si-plus-square"></a>
                    <a href="" class="btn-circle sm si-emotion-sad"></a>
                    <a href="" class="btn-circle sm si-plus-square"></a>
                    <a href="" class="btn-circle sm si-verified"></a>
                    <a href="" class="btn-circle sm si-user-plus"></a>
                    <button class="btn-circle sm si-filter-2 filter-btn d-inline-flex d-none"></button>
                </div>
            </div>
            <div class="content">
                <div class="list-row active">
                    <div class="content">
                        <div class="scrollable">
                            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ FAKER('full_name') }}">
                            <div class="list-col">
                                <span class="title"><?=FAKER('full_name') ?></span>
                                <small class="subtitle"><?=FAKER('email') ?></small>
                            </div>
                            <div class="list-col">
                                <span class="title">موبایل</span>
                                <small class="subtitle"><?=FAKER('mobile') ?></small>
                            </div>
                            <div class="separator"></div>
                            <div class="list-col">
                                <span class="subtitle">ثبت نام رایگان (نقدی:۰ تومان)</span>
                                <small class="title"><?=FAKER('course') ?></small>
                            </div>
                            <div class="list-col">
                                <small class="subtitle">seo:google</small>
                                <small class="title"><?=FAKER('date') ?></small>
                            </div>
                        </div>
                        @include('app.default.components.general.progress-circle', ['percent' => '25'])
                        <span class="title text-success d-none d-md-flex">فعال</span>
                        <a href="" class="row-icon btn-circle sm si-user-arrow-right" title="<?='ورود به اکانت '.FAKER('full_name') ?>"></a>
                        <a href="" class="row-icon active btn-circle sm si-info"></a>
                        <a href="" class="row-icon btn-circle sm si-edit-3"></a>
                    </div>
                    <div class="footer">
                        <div class="card-inline">
                            <table class="text-center">
                                <thead>
                                <tr>
                                    <th class="text-end">قیمت دوره</th>
                                    <th>تعهد پرداخت</th>
                                    <th>پرداختی کنونی</th>
                                    <th>تاریخ اتمام پشتیبانی</th>
                                    <th>تاریخ انقضا</th>
                                    <th class="text-start">دلیل غیرفعال بودن</th>
                                </tr>
                                </thead>
                                <tbody class="border-0">
                                <tr>
                                    <td class="text-end"><?=FAKER('price') ?></td>
                                    <td><?=FAKER('price') ?></td>
                                    <td><?=FAKER('price') ?></td>
                                    <td><?=FAKER('date') ?></td>
                                    <td>-</td>
                                    <td class="text-start">-</td>
                                </tr>
                                </tbody>
                            </table>
                            <table class="text-center">
                                <caption>فاکتورها:</caption>
                                <thead>
                                <tr>
                                    <th class="text-end">عنوان</th>
                                    <th>سررسید</th>
                                    <th>مبلغ</th>
                                    <th>تغیر مبلغ</th>
                                    <th class="text-start">تغیر وضعیت</th>
                                </tr>
                                </thead>
                                <tbody class="border-0">
                                <tr>
                                    <td class="text-end">پرداخت کامل</td>
                                    <td><?=FAKER('date') ?></td>
                                    <td><?=FAKER('price') ?></td>
                                    <td class="text-success">پرداخت شده</td>
                                    <td class="text-start text-success">
                                        <i class="si-check-circle icon"></i>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="footer active">
                        <div class="card-inline row justify-content-between align-items-start">
                            <div class="col-xl-5 col-lg-4">
                                <span class="card-title">نکات غیرفعالسازی اشتراک :</span>
                                <p class="card-text"> درشرایطی که از کاربر تخلفی دیده شود و یا در پرداخت تعهداد خود کوتاهی نماید، میتوانید اشتراک ایشان رو غیرفعال نمایید. دقت کنید که در صورت غیرفعالسازی حتما توضیحات و دلیل غیرفعالسازی را ثبت نمایید.</p>
                            </div>
                            <div class="col-xl-6 col-lg-7 mt-3 mt-lg-0">
                                <div class="row">
                                    <div class="col-12">
                                        <label> توضیحات فعالسازی یا غیرفعال سازی اشتراک را حتما وارد نمایید.</label>
                                    </div>
                                    <div class="col-12">
                                        <div class="input textarea">
                                            <textarea name=""></textarea>
                                            <label>دلیل غیرفعال سازی</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-6">
                                        <label class="input">
                                            <input type="radio" name="is_active" value="1" checked>
                                            فعالسازی
                                        </label>
                                    </div>
                                    <div class="col-sm-4 col-6">
                                        <label class="input">
                                            <input type="radio" name="is_active" value="0">
                                            غیرفعالسازی
                                        </label>
                                    </div>
                                    <div class="col-lg-3 col-sm-3 me-auto">
                                        <button class="btn-primary w-100">تایید</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-inline row justify-content-between align-items-start">
                            <div class="col-lg-5">
                                <div class="row">
                                    <div class="col-12">
                                        <span class="card-title">ثبت انصراف مستقیم و سریع:</span>
                                    </div>
                                    <div class="col-xl-9 col-lg-12 col-sm-9">
                                        <label>
                                            <input type="checkbox" name="check" value="">
                                            از انصراف و بازگشت وجه به کاربر مطمئنم
                                        </label>
                                    </div>
                                    <div class="col-xl-3 col-lg-12 col-sm-3">
                                        <button class="btn-primary w-100">تایید</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="row align-items-center">
                                    <div class="col-12 mt-3 mt-lg-0">
                                        <span class="card-title">انتقال ثبت نامی به فرد دیگر:</span>
                                    </div>
                                    <div class="col-lg-12 col-md-4">
                                        <div class="input">
                                            <input type="text" name="email">
                                            <label>ایمیل کاربر مقصد را وارد نمایید</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 col-md-5 col-sm-9">
                                        <label>
                                            <input type="checkbox" name="check" value="">
                                            از انتقال این ثبت نامی مطمئنم:
                                        </label>
                                    </div>
                                    <div class="col-lg-3 col-sm-3">
                                        <button class="btn-primary w-100">تایید</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @for($i=1;$i<=22;$i++)
                    @include('app.default.module.lms.enrollments.partials._enrollment-item')
                @endfor
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('app.default.module.lms.enrollments.partials._modal-active-gift')
    @include('app.default.module.lms.enrollments.partials._modal-certificate')
    @include('app.default.module.lms.enrollments.partials._modal-add-header-registration')
    @include('app.default.module.lms.enrollments.partials._modal-refund-link')
    @include('app.default.module.lms.enrollments.partials._modal-add-free-registration')
@endsection
@section('footer')
    @include('app.default.scripts.magic-suggest')
    <script>
        $('.select-js-course-header').magicSuggest({
            placeholder: 'دوره‌ها...',
            cls: 'select-js w-100 sm'
        });
        $('.select-js-subscription-header').magicSuggest({
            placeholder: 'نوع ثبت‌نام...',
            cls: 'select-js w-100 sm'
        });
        $('.select-js-certificate-user').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-certificate-course').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-chapter-user').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-chapter-index').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-refunds-user').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-refunds-course').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
