<section>
    <div class="header position-relative">
        <span class="title">Toast</span>
    </div>
    <div class="content padding-x">
        <div class="row mb-3">
            <div class="col-lg-2">
                <button class="btn-success w-100 ltr"
                        onclick="$('.toast-success').toggleClass('active')">toast success (click)
                </button>
                <span class="toast-top success toast-success">
                                    <i class="si-check-r"></i>
                                    با موفقیت ذخیره شد
                                </span>
            </div>
            <div class="col-lg-2">
                <button class="btn-danger w-100 ltr" onclick="$('.toast-danger').toggleClass('active')">
                    toast danger (click)
                </button>
                <span class="toast-top danger toast-danger">
                                    <i class="si-alert-circle-r"></i>
                                    خطا در پردازش
                                </span>
            </div>
            <div class="col-lg-2">
                <button class="btn-success w-100 ltr"
                        onclick="$('.toast-top.lg').toggleClass('active')">toast lg (click)
                </button>
                <span class="toast-top success lg">
                                    <i class="si-alert-circle-r"></i>
                                    خطا در پردازش
                                </span>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-lg-2">
                <button class="btn-primary w-100 ltr" onclick="$('#toast-top').toggleClass('active')">
                    .toast-top
                </button>
                <span class="toast-top danger" id="toast-top">
                                    <i class="si-alert-circle-r"></i>
                                    خطا در پردازش
                                </span>
            </div>
            <div class="col-lg-2">
                <button class="btn-primary w-100 ltr"
                        onclick="$('.toast-top-right').toggleClass('active')">.toast-top-right
                </button>
                <span class="toast-top-right danger">
                                    <i class="si-alert-circle-r"></i>
                                    خطا در پردازش
                                </span>
            </div>
            <div class="col-lg-2">
                <button class="btn-primary w-100 ltr"
                        onclick="$('.toast-top-left').toggleClass('active')">.toast-top-left
                </button>
                <span class="toast-top-left danger">
                                    <i class="si-alert-circle-r"></i>
                                    خطا در پردازش
                                </span>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-lg-2">
                <button class="btn-primary w-100 ltr"
                        onclick="$('.toast-bottom').toggleClass('active')">.toast-bottom
                </button>
                <span class="toast-bottom danger">
                                    <i class="si-alert-circle-r"></i>
                                    خطا در پردازش
                                </span>
            </div>
            <div class="col-lg-2">
                <button class="btn-primary w-100 ltr"
                        onclick="$('.toast-bottom-right').toggleClass('active')">.toast-bottom-right
                </button>
                <span class="toast-bottom-right danger">
                                    <i class="si-alert-circle-r"></i>
                                    خطا در پردازش
                                </span>
            </div>
            <div class="col-lg-2">
                <button class="btn-primary w-100 ltr"
                        onclick="$('.toast-bottom-left').toggleClass('active')">.toast-bottom-left
                </button>
                <span class="toast-bottom-left danger">
                                    <i class="si-alert-circle-r"></i>
                                    خطا در پردازش
                                </span>
            </div>
        </div>
        <div class="row">
            <label class="fw-600 mt-4">برای نمایش toast باید کلاس <span
                    class="text-primary">active</span> را پاس دهید</label>
            <label class="fw-600">با استفاده از کلاس <span class="text-primary">lg</span> می‌توانید سایز
                toast را بزرگتر کنید</label>
            <label class="fw-600">برای تولید toast با زمینه دلخواه، کافیست از کلاس‌های سری <span
                    class="text-primary">bg</span> استفاده کنید یا رنگ background را بصورت <span
                    class="text-primary">inline</span> وارد کنید</label>
            <label class="fw-600">دقت داشته باشید برای افزودن toast به درخواست های ajax نیازی به اضافه کردن تگی به فرم ندارید.</label>
        </div>
    </div>
</section>
