<form class="modal lg" id="add-condition" method="post" action="">
    @csrf
    <div class="card">
        <div class="header">
            افزودن شرط به سوال
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="row">
                <div class="col-12">
                    <span>
                <button class="justify-content-start ms-4">
                    <i class="square me-neg-8 si-chart-bar-r" style="background: #89f5e1"></i>
                    <span class="position-relative top-pos-2 me-1">۱</span>
                </button>
                    <span class="fw-700">نام کسب و کاری که در آن فعال هستید را وارد نمایید</span>
                    </span>
                </div>
                <div class="col-12">
                    <div class="row mt-2">
                        <div class="col-lg-1">
                            <label class="fw-700">اگر</label>
                        </div>
                        <div class="col-lg-3">
                            <div class="input-group sm">
                                <label class="min-w-fit">در سوال</label>
                                <select name="" class="select2">
                                    <option></option>
                                    <option value="1">نام کسب و کاری که در آن فعال هستید را وارد نمایید</option>
                                    <option value="2">نام خانوادگی</option>
                                    <option value="3">در کدام یک از تیم های مشغول به کار هستید؟</option>
                                    <option value="4">در حال حاضر در چقدر حس و حالت خوبه؟ یه امتیاز حسی از ۱ تا ۱۰ بده</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="input-group sm">
                                <label class="min-w-fit">پاسخ</label>
                                <select name="" class="select2">
                                    <option></option>
                                    <option value="1">معادل است با</option>
                                    <option value="2">معادل نیست با</option>
                                    <option value="3">شروع می‌شود با</option>
                                    <option value="4">تمام می‌شود با</option>
                                    <option value="5">شامل می‌شود</option>
                                    <option value="6">شامل نمی‌شود</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <input class="sm" type="text">
                        </div>
                        <div class="col-lg-2 d-flex align-items-center">
                            <a class="hoverable si-plus-circle fs-29 text-secondary-50"></a>
                            <a class="hoverable si-minus-circle fs-29 text-secondary-50"></a>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-lg-1">
                            <select class="sm" name="">
                                <option value="">و</option>
                                <option value="">یا</option>
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <div class="input-group sm">
                                <label class="min-w-fit">در سوال</label>
                                <select name="" class="select2">
                                    <option></option>
                                    <option value="1">نام کسب و کاری که در آن فعال هستید را وارد نمایید</option>
                                    <option value="2">نام خانوادگی</option>
                                    <option value="3">در کدام یک از تیم های مشغول به کار هستید؟</option>
                                    <option value="4">در حال حاضر در چقدر حس و حالت خوبه؟ یه امتیاز حسی از ۱ تا ۱۰ بده</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="input-group sm">
                                <label class="min-w-fit">پاسخ</label>
                                <select name="" class="select2">
                                    <option></option>
                                    <option value="1">معادل است با</option>
                                    <option value="2">معادل نیست با</option>
                                    <option value="3">شروع می‌شود با</option>
                                    <option value="4">تمام می‌شود با</option>
                                    <option value="5">شامل می‌شود</option>
                                    <option value="6">شامل نمی‌شود</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <input class="sm" type="text">
                        </div>
                        <div class="col-lg-2 d-flex align-items-center">
                            <a class="hoverable si-plus-circle fs-29 text-secondary-50"></a>
                            <a class="hoverable si-minus-circle fs-29 text-secondary-50"></a>
                        </div>
                    </div>
                    <div class="row mt-4 pt-2">
                        <div class="col-lg-1">
                            <label class="fw-700">برو به</label>
                        </div>
                        <div class="col-lg-6">
                            <select name="" class="select2">
                                <option></option>
                                <option value="1">نام کسب و کاری که در آن فعال هستید را وارد نمایید</option>
                                <option value="2">نام خانوادگی</option>
                                <option value="3">در کدام یک از تیم های مشغول به کار هستید؟</option>
                                <option value="4">در حال حاضر در چقدر حس و حالت خوبه؟ یه امتیاز حسی از ۱ تا ۱۰ بده</option>
                            </select>
                        </div>
                    </div>
                    <div class="row py-4">
                        <div class="col-12 py-4 border-bottom">
                            <button class="btn-success sm">افزودن محاسبه</button>
                            <button class="btn-danger sm">حذف این محاسبه</button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <label class="fw-700">پس از پاسخ به این سوال، همیشه برو به</label>
                        </div>
                        <div class="col-lg-7">
                            <select name="" class="select2">
                                <option></option>
                                <option value="1">نام کسب و کاری که در آن فعال هستید را وارد نمایید</option>
                                <option value="2">در کدام یک از تیم های مشغول به کار هستید؟</option>
                                <option value="3">در حال حاضر در چقدر حس و حالت خوبه؟ یه امتیاز حسی از ۱ تا ۱۰ بده</option>
                                <option value="4">نام ۲ نفر از افرادی که در خیلی قبولشون داری رو برامون بنویس</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="footer">
            <button class="btn-primary px-5 me-auto">ذخیره</button>
        </div>
    </div>
</form>
