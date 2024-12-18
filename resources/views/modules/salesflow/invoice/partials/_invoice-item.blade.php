<div class="nestable">
    <div class="list-row sm grid py-1">
        <div class="content">
            <div class="scrollable">
                <div data-tooltip="۲ از ۴ قسط پرداخت شده (۲.۳۰۰.۰۰/۴.۱۰۰.۰۰۰)">
                    <!-- این پایین درصد مبلغ پرداختی از کل رو محاسبه و رند کن. درصد تعداد اقساط رو نمی خوایمااا!!! -->
                    <!-- $percent = sum_pay_amounts/invoice_amount -->
                    @include('Component::progress-circle', ['class' => 'd-none nins d-sm-flex', 'percent' => 56])
                </div>
                <div class="list-col md">
                    <span class="title">لقمان آوند <small class="subtitle me-1">09171490166</small></span>
                    <small class="subtitle fs-11" data-tooltip="ایجاد شده در تاریخ ۱۷ بهمن ۱۴۰۳ ساعت ۱۸:۱۴">سیمین فیاض
                        بخش در ۷ ساعت قبل</small>
                </div>
                <div class="list-col">
                    @if(1)
                        <div class="workflow-states without-icon sm fs-12">
                            <span style="--theme: #5ca6f9;padding-right: 10px;min-width: 60px;">نقدی</span>
                            <span style="--theme: #c1deff; padding-right:5px;min-width: 130px;">۱۷۵.۰۰۰ تومان</span>
                        </div>
                        <span class="subtitle fs-11 me-1"><b class="fs-12 text-center" style="min-width: 12px;">۳</b><i
                                    style="margin-right: -4px;" class="si-shopping-cart fs-15"></i> | پرداخت در ۱۸ دی
                            ۱۴۰۳</span>
                    @else
                        <div class="workflow-states without-icon sm fs-12">
                            <span style="--theme: #ffc107;padding-right: 10px;min-width: 60px;">اقساطی</span>
                            <span style="--theme: #f6e6b5; padding-right:5px;min-width: 130px;">۹۴.۵۰۰.۰۰۰ تومان</span>
                        </div>
                        <span class="subtitle fs-11 me-1"><b class="fs-12 text-center" style="min-width: 12px;">۱</b><i
                                    style="margin-right: -4px;" class="si-shopping-cart fs-15"></i> | ۳ قسط ۱.۵۰۰.۰۰۰
                            تومانی</span>
                    @endif
                </div>

            </div>

            <span class="title d-none d-xl-block text-center">
                <!-- <span class="fs-14 d-block fw-700" style="color:#607D8B">پیش فاکتور</span>
                <span class="fs-12 text-secondary-50" data-tooltip="تاریخ انقضا: ۱۸ بهمن ۱۴۰۳ ساعت ۱۳:۴۰">معتبر تا ۳ روز دیگر</span>

                <span class="fs-14 d-block fw-700" style="color:#4CAF50">تکمیل شده</span>
                <span class="fs-12 text-secondary-50">در ۲۵ مهر ۱۴۰۳</span>

                <span class="fs-14 d-block fw-700" style="color:#ae3535">لغو شده</span>
                <span class="fs-12 text-secondary-50">در ۱۲ آبان ۱۴۰۳</span> -->

                <span class="fs-14 d-block fw-700" style="color:#ffc107">پرداخت قسطی</span>
                <span class="fs-12 text-secondary-50" data-tooltip="سررسید پرداخت بعدی: ۱۸ بهمن ۱۴۰۳ ساعت ۱۳:۴۰">قسط
                    دوم: ۵ روز دیگر</span>
            </span>
            <a href="" target="_blank" data-jsc="footer.payments"
               class="row-icon btn-circle lg si-invoice d-none d-md-flex" data-tooltip="پرداخت ها">
                <span class="badge xs">۳</span>
            </a>
            <span class="row-icon btn-circle lg si-history-r d-none d-md-flex" data-jsc="footer.history"
                  data-tooltip="تاریخچه اقدامات">
        </div>
        <div class="footer payments gap-1 pt-4">
            <div class="list-row grid mb-0 ">
                <div class="content">
                    <div class="scrollable">
                        <span class="numbox success">۱</span>
                        <div class="list-col"><span class="title">قسط اول</span></div>
                        <div class="list-col">
                            <span class="title">۲.۴۵۰.۰۰۰ تومان</span>
                            <span class="subtitle">سررسید: ۱۲ بهمن ۱۴۰۳</span>
                        </div>
                    </div>
                    <span class="title d-none d-xl-block text-center" style="min-width: 110px;">
                        <span class="title text-success d-none d-md-flex">پرداخت شده</span>
                        <span class="subtitle">۱۲ بهمن ۱۴۰۳</span>
                    </span>


                    <span class="row-icon btn-circle lg si-comment-plus" data-jsc="footer.comment"></span>
                </div>
                <div class="footer comment">
                    <!-- اینجا فرم ثبت کامنت با اتچمنت و تاریخ پیگیری -->
                </div>
            </div>
            <div class="list-row grid mb-0">
                <div class="content">
                    <div class="scrollable">
                        <span class="numbox danger">۲</span>
                        <div class="list-col"><span class="title">قسط دوم</span></div>
                        <div class="list-col">
                            <span class="title">۲.۵۰۰.۰۰۰ تومان</span>
                            <span class="subtitle">سررسید: ۱۲ اسفند ۱۴۰۳</span>
                        </div>
                    </div>
                    <span class="title d-none d-xl-block text-center" style="min-width: 110px;">
                        <div class="title text-danger d-none d-md-flex">تاخیر خورده</div>
                        <div class="subtitle">۴ روز عقب افتاده</div>
                    </span>
                    <span class="row-icon btn-circle lg si-comment-plus" data-jsc="footer.comment"></span>
                </div>
                <div class="footer comment">
                    <!-- اینجا فرم ثبت کامنت با اتچمنت و تاریخ پیگیری -->
                </div>
            </div>
            <div class="list-row grid mb-0">
                <div class="content">
                    <div class="scrollable">
                        <span class="numbox">۳</span>
                        <div class="list-col"><span class="title">قسط سوم</span></div>
                        <div class="list-col">
                            <span class="title">۲.۴۵۰.۰۰۰ تومان</span>
                            <span class="subtitle">سررسید: ۱۲ بهمن ۱۴۰۳</span>
                        </div>
                    </div>
                    <span class="title d-none d-xl-block text-center" style="min-width: 110px;">
                        <span class="title d-none d-md-flex">پرداخت نشده</span>
                    </span>
                    <span class="row-icon btn-circle lg si-comment-plus" data-jsc="footer.comment"></span>
                </div>
                <div class="footer comment">
                    <!-- اینجا فرم ثبت کامنت با اتچمنت و تاریخ پیگیری -->
                </div>
            </div>
        </div>
        <div class="footer history pt-4">
            <div id="timelines" class="padding-x" index="0">
                <div class="timeline-flow-parent">
                    <div class="timeline-flow-heading bg-white"></div>
                    <div class="timeline-flow-row" style="--line-bg: var(--primary-30); --bullet-bg: var(--primary);">
                        <div class="timeline-col w-fix gap-1">
                            <small class="microtitle" data-tooltip="۱۲ آذر ۱۴۰۳ ساعت ۱۴:۲۳">
                                <p>۵ دقیقه پیش</p>
                            </small>
                        </div>
                        <div class="timeline si-check-circle"></div>
                        <div class="timeline-col content">
                            <span class="title md">تکمیل پرداخت</span>
                            <div class="timeline-row lg-col">
                                <!---->
                                <div class="timeline-row justify-content-between flex-grow-1 lg-col">
                                    <small class="subtitle">کاربر تمامی تعهدات پرداخت خود برای این فاکتور را تسویه و
                                        تکمیل کرد.</small>
                                    <div class="timeline-row flex-wrap lg-gap-sm"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="timeline-flow-row" style="--line-bg: var(--primary-30); --bullet-bg: var(--primary);">
                        <div class="timeline-col w-fix gap-1">
                            <small class="microtitle" data-tooltip="۱۲ آذر ۱۴۰۳ ساعت ۱۴:۲۳">
                                <p>۴ ساعت پیش</p>
                            </small>
                        </div>
                        <div class="timeline si-dollar-r"></div>
                        <div class="timeline-col content">
                            <span class="title md">پرداخت کاربر</span>
                            <div class="timeline-row lg-col">
                                <div class="timeline-row justify-content-between flex-grow-1 lg-col">
                                    <small class="subtitle">مبلغ ۱.۵۰۰.۰۰۰ توسط کاربر به صورت آنلاین از درگاه فلان
                                        پرداخت شد</small>
                                    <div class="timeline-row flex-wrap lg-gap-sm"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="timeline-flow-row" style="--line-bg: var(--primary-30); --bullet-bg: var(--primary);">
                        <div class="timeline-col w-fix gap-1">
                            <small class="microtitle" data-tooltip="۱۲ آذر ۱۴۰۳ ساعت ۱۴:۲۳">
                                <p>۲۳ روز پیش</p>
                            </small>
                        </div>
                        <div class="timeline si-comment-text"></div>
                        <div class="timeline-col content">
                            <span class="title md">ثبت پیگیری</span>
                            <div class="timeline-row lg-col">
                                <div class="timeline-row justify-content-between flex-grow-1 lg-col">
                                    <small class="subtitle">با کاربر تماس گرفتم قرار شد تا ۴۸ ساعت آینده پرداختی خود را
                                        برای قسط سوم انجام دهند. تاریخ پیگیری بعدی را برای ۴۸ ساعت دیگر تنظیم
                                        کردم</small>
                                    <div class="timeline-row flex-wrap lg-gap-sm"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
