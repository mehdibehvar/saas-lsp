<form class="modal full" id="form-add-text" method="post" action="">
    @csrf
    <div class="card p-0">
        <div class="row flex-row px-0 mx-0">
            <div class="col-lg-3 px-0">
                <div class="card">
                    <div class="header bg-white">
                        <button class="justify-content-start ms-4">
                            <i class="square me-neg-8 si-chart-bar-r" style="background: #89f5e1"></i>
                            <span class="position-relative top-pos-2 me-1">۱</span>
                        </button>
                        متنی با پاسخ کوتاه
                        <i class="close si-cross-r"></i>
                    </div>
                    <div class="px-0">
                        <div class="list p-lg bordered border-0">
                            <div class="d-block">
                                <label class="fw-700 mb-3">سوال</label>
                                <div class="editor-sm" name="content"></div>
                                <label class="d-inline t-subtitle mt-3 mb-2">با تایپ @ از <a href="" class="fw-700 text-primary">پاسخ‌ها و متغیرها</a> استفاده کنید.
                                    <div class="dropdown left btn-circle xs" data-jsc="dropdown">
                                        <i class="si-chevron-down-r"></i>
                                        <div class="menu">
                                            <label class="fw-700">متغیرها</label>
                                            <a href="/">شناسه پاسخ‌دهنده</a>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <label class="fs-14 fw-700">
                                <span class="min-w-fit">توضیحات</span>
                                <input type="checkbox" class="switch me-auto">
                            </label>
                            <label class="fs-14 fw-700 border-0">
                                <span class="min-w-fit">الگوی پاسخ</span>
                                <select name="" id="" class="sm me-4">
                                    <option value="">متن آزاد</option>
                                    <option value="" selected>تاریخ شمسی</option>
                                    <option value="">تاریخ میلادی</option>
                                    <option value="">شماره موبایل</option>
                                    <option value="">شماره تلفن</option>
                                    <option value="">کاراکترهای عددی (شماره ملی، کد پستی و ...)</option>
                                    <option value="">حروف فارسی</option>
                                    <option value="">حروف انگلیسی</option>
                                    <option value="">زمان</option>
                                    <option value="">IP</option>
                                    <option value="">الگوی دلخواه</option>
                                </select>
                            </label>
                            <div class="p-0">
                                <div class="card p-0 max-w-100 bg-secondary-3 border-radius-0">
                                    <div class="py-3">
                                        <label class="fs-14 fw-700">نمونه پاسخ</label>
                                        <input class="sm" type="text" value="مثلا:‌ ۱۳۸۷/۰۴/۲۳">
                                        <label class="fs-14 fw-700">پیام اعتبار سنجی</label>
                                        <input class="sm" type="text" value="لطفا یک تاریخ شمسی معتبر وارد کنید.">
                                    </div>
                                </div>
                            </div>
                            <label class="fs-14 fw-700">
                                <span class="min-w-fit">عکس یا ویدیو</span>
                                <input type="checkbox" class="switch me-auto">
                            </label>
                            <label class="fs-14 fw-700">
                                <span class="min-w-fit">پاسخ به سوال اجباری باشد</span>
                                <input type="checkbox" class="switch me-auto">
                            </label>
                            <label class="fs-14 fw-700">
                                <span class="min-w-fit">عدم نمایش شماره‌ سوال</span>
                                <input type="checkbox" class="switch me-auto">
                            </label>
                        </div>
                    </div>
                    <div class="footer">
                        <button class="btn-primary px-5 me-auto">ذخیره</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-9 bg-primary-7 px-0">1</div>
        </div>
    </div>
</form>
