<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ $enrollment->user->real_name }}">
            <div class="list-col">
                <span class="title">{{ $enrollment->user->real_name }}</span>
                <small class="subtitle">{{ $enrollment->user->email }}</small>
            </div>
            <div class="list-col">
                <span class="title">موبایل</span>
                <small class="subtitle">{{ $enrollment->user->mobile }}</small>
            </div>
            <div class="separator"></div>
            <div class="list-col">
                <span class="subtitle">ثبت نام {{ $enrollment->type->toPersian() }} (نقدی:{{ $enrollment->current_paid_in_persian }} تومان)</span>
                <small class="title">{{ $enrollment->product->title }}</small>
            </div>
            <div class="list-col">
                <small class="subtitle">seo:google</small>
                <small class="title">{{ $enrollment->created_at_in_persian }}</small>
            </div>
        </div>
        @include('AppComponent::progress-circle', ['percent' => $enrollment->progressPercent()])
        <span class="title text-success d-none d-md-flex">{{ $enrollment->is_active_in_persian }}</span>
        <a href="{{ route('core.user.login-as', $enrollment->user->id) }}" class="row-icon btn-circle sm si-user-arrow-right" title="ورود به اکانت {{ $enrollment->user->real_name }}"></a>
{{--        <a href="" class="row-icon btn-circle sm si-info"></a>--}}
{{--        <a href="" class="row-icon btn-circle sm si-edit-3"></a>--}}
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
                    <td class="text-end"><?= FAKER('price') ?></td>
                    <td><?= FAKER('price') ?></td>
                    <td><?= FAKER('price') ?></td>
                    <td><?= FAKER('date') ?></td>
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
                    <td><?= FAKER('date') ?></td>
                    <td><?= FAKER('price') ?></td>
                    <td class="text-success">پرداخت شده</td>
                    <td class="text-start text-success">
                        <i class="si-check-circle icon"></i>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
    {{--                    active--}}
    <div class="footer collapse-content">
        <div class="card-inline row justify-content-between align-items-start">
            <div class="col-xl-5 col-lg-4">
                <span class="card-title">نکات غیرفعالسازی اشتراک :</span>
                <p class="card-text"> درشرایطی که از کاربر تخلفی دیده شود و یا در پرداخت تعهداد خود
                    کوتاهی نماید، میتوانید اشتراک ایشان رو غیرفعال نمایید. دقت کنید که در صورت
                    غیرفعالسازی حتما توضیحات و دلیل غیرفعالسازی را ثبت نمایید.</p>
            </div>
            <form action="{{ route('lms.enrollment.update-activation', $enrollment->id ?? 1) }}" class="col-xl-6 col-lg-7 mt-3 mt-lg-0">
                <div class="row">
                    <div class="col-12">
                        <label> توضیحات فعالسازی یا غیرفعال سازی اشتراک را حتما وارد نمایید.</label>
                    </div>
                    <div class="col-12">
                        <div class="input textarea">
                            <textarea name="inactivation_description"></textarea>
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
            </form>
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
