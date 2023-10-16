<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <x-user-info :user="$enrollment->user"></x-user-info>
            <div class="separator"></div>
            <div class="list-col">
                <span class="subtitle">{{ $enrollment->pay_amount_in_persian }} تومان</span>
                <small class="title">{{ $enrollment->entity->title }}</small>
            </div>
            <div class="list-col">
                <small class="subtitle">seo:google</small>
                <small class="title">{{ $enrollment->created_at_in_persian }}</small>
            </div>
        </div>
        <label class="ms-4 d-none d-sm-flex" data-tooltip="فعال/غیرفعال">
            <form action="{{ route('lms.enrollment.toggle-active', $enrollment->id)}}" data-jsc="ajax-form-onChange"
                  method="post">
                @method('put')
                @csrf
                <input type="checkbox" class="switch success" name="is_active"
                       @if($enrollment->is_active == 1) checked @endif>
            </form>
        </label>
        @include('Component::progress-circle', ['class'=>'d-none d-sm-flex','percent' => $enrollment->progress_percent])
        <a href="{{ route('core.user.login-as', $enrollment->user->id) }}"
           class="row-icon btn-circle sm si-user-arrow-right d-none d-md-flex" data-tooltip="ورود به اکانت {{ $enrollment->user->real_name }}"></a>
        <a href="{{ route('lms.assessment.report', $enrollment->user->id) }}" target="_blank"
           class="row-icon btn-circle sm si-activity d-none d-md-flex" data-tooltip="گزارش عملکرد"></a>
<<<<<<< HEAD
        <span class="row-icon btn-circle sm si-shopping-bag d-none d-md-flex" data-jsc="footer.info" data-tooltip="خریدها"></span>
        <span class="row-icon btn-circle sm si-edit-3 d-none d-md-flex" data-jsc="footer.collapse-content" data-tooltip="ویرایش"></span>
        <div class="dropdown left border-radius-50">
            <button class="row-icon btn-circle sm si-info"></button>
=======
        <span class="row-icon btn-circle sm si-info d-none d-md-flex" data-jsc="footer.info" data-tooltip="خریدها"></span>
        <span class="row-icon btn-circle sm si-edit-3 d-none d-md-flex" data-jsc="footer.collapse-content" data-tooltip="ویرایش"></span>
        <div class="dropdown left border-radius-50">
            <button class="row-icon btn-circle sm si-edit-3"></button>
>>>>>>> 57a2b0419 (lms/enrollment/list)
            <div class="menu">
                <div class="sm d-sm-none pb-0">
                    @include('Component::progress-circle', ['size'=>'xs','margin'=>'','percent' => $enrollment->progress_percent])
                    میزان پیشرفت
                </div>
                <form class="sm d-sm-none"
                      action="{{ route('lms.enrollment.toggle-active', $enrollment->id)}}" data-jsc="ajax-form-onChange"
                      method="post">
                    @method('put')
                    @csrf
                    <input type="checkbox" class="switch success" name="is_active"
                           @if($enrollment->is_active == 1) checked @endif>
                    {{ $enrollment->is_active == 1 ? 'فعال' : 'غیرفعال' }}
                </form>
                <div class="separator d-sm-none"></div>
                <a href="{{ route('core.user.login-as', $enrollment->user->id) }}" class="sm">
                    <i class="si-user-arrow-right sm"></i>
                    ورود به اکانت
                </a>
                <a href="{{ route('lms.assessment.report', $enrollment->user->id) }}" class="sm">
                    <i class="si-activity sm"></i>
                    گزارش عملکرد
                </a>
                <a href="#" class="sm" data-jsc="footer.info">
<<<<<<< HEAD
                    <i class="si-shopping-bag sm"></i>
=======
                    <i class="si-info sm"></i>
>>>>>>> 57a2b0419 (lms/enrollment/list)
                    خریدها
                </a>
                <a href="#" class="sm" data-jsc="footer.collapse-content">
                    <i class="si-edit-3 sm"></i>
                    ویرایش
                </a>
            </div>
        </div>
    </div>
    <div class="footer info">
        <div class="card-inline">
            <table class="text-center">
                <thead>
                <tr>
                    <th class="text-end">قیمت دوره</th>
                    <th>تاریخ اتمام پشتیبانی</th>
                    <th>تاریخ انقضا</th>
                </tr>
                </thead>
                <tbody class="b-0">
                <tr>
                    <td class="text-end">{{ $enrollment->pay_amount_in_persian }} تومان</td>
                    <td>{{ $enrollment->support_expiration_date_in_persian }}</td>
                    <td>{{ $enrollment->expiration_date_in_persian }}</td>
                    {{--                    <td>-</td>--}}
                    {{--                    <td class="text-start">-</td>--}}
                </tr>
                </tbody>
            </table>
            {{--            <table class="text-center">--}}
            {{--                <caption>فاکتورها:</caption>--}}
            {{--                <thead>--}}
            {{--                <tr>--}}
            {{--                    <th class="text-end">عنوان</th>--}}
            {{--                    <th>سررسید</th>--}}
            {{--                    <th>مبلغ</th>--}}
            {{--                    <th>تغیر مبلغ</th>--}}
            {{--                    <th class="text-start">تغیر وضعیت</th>--}}
            {{--                </tr>--}}
            {{--                </thead>--}}
            {{--                <tbody class="b-0">--}}
            {{--                <tr>--}}
            {{--                    <td class="text-end">پرداخت کامل</td>--}}
            {{--                    <td><?= FAKER('date') ?></td>--}}
            {{--                    <td><?= FAKER('price') ?></td>--}}
            {{--                    <td class="text-success">پرداخت شده</td>--}}
            {{--                    <td class="text-start text-success">--}}
            {{--                        <i class="si-check-circle icon"></i>--}}
            {{--                    </td>--}}
            {{--                </tr>--}}
            {{--                </tbody>--}}
            {{--            </table>--}}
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
            <form action="{{ route('lms.enrollment.update-activation', $enrollment->id) }}" method="post"
                  class="col-xl-6 col-lg-7 mt-3 mt-lg-0" data-jsc="ajax-form">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-12">
                        <label> توضیحات فعالسازی یا غیرفعال سازی اشتراک را حتما وارد نمایید.</label>
                    </div>
                    <div class="col-12">
                        <div class="input textarea">
                            <textarea
                                name="inactivation_description">{{ $enrollment->inactivation_description }}</textarea>
                            <label>دلیل غیرفعال سازی</label>
                        </div>
                    </div>
                    <div class="col-sm-4 col-6">
                        <label class="input">
                            <input type="radio" name="is_active"
                                   value="1" {{ $enrollment->is_active ? 'checked' : '' }}>
                            فعالسازی
                        </label>
                    </div>
                    <div class="col-sm-4 col-6">
                        <label class="input">
                            <input type="radio" name="is_active"
                                   value="0" {{ !$enrollment->is_active ? 'checked' : '' }}>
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
            <form action="{{ route('lms.enrollment.emergency-refund', $enrollment->id) }}" data-jsc="ajax-form"
                  method="post"
                  class="col-lg-5">
                @csrf
                @method('PUT')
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
            </form>
            <form class="col-lg-6" method="post" action="{{ route('lms.enrollment.transfer', $enrollment->id) }}"
                  data-jsc="ajax-form">
                @csrf
                @method('PUT')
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
                            <input type="checkbox" name="check">
                            از انتقال این ثبت نامی مطمئنم:
                        </label>
                    </div>
                    <div class="col-lg-3 col-sm-3">
                        <button class="btn-primary w-100">تایید</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
