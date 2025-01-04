<div class="modal stable md" id="export-modal">
    <div class="card">
        <div class="header">
            <i class="icon si-plus-square"></i>
            <span>خروجی شرطی</span>
            <i class="close si-cross-r"></i>
        </div>
        <form action="{{safe_route('lms.enrollment.export')}}">
            <div class="content">
                <p class="text">فیلد ها</p>
                <div class="row d-flex align-items-center">
                    <div class="col-md-3">
                        <label class="position-relative">
                            موبایل
                            <input type="checkbox" name="columns[]" value="mobile">
                        </label>
                    </div>
                    <div class="col-md-3">
                        <label class="position-relative">
                            ایمیل
                            <input type="checkbox" name="columns[]" value="email">
                        </label>
                    </div>
                    <div class="col-md-3">
                        <label class="position-relative">
                            نام کاربر
                            <input type="checkbox" name="columns[]" value="full_name">
                        </label>
                    </div>
                    <div class="col-md-3">
                        <label class="position-relative">
                            تاریخ ثبت نام
                            <input type="checkbox" name="columns[]" value="created_at">
                        </label>
                    </div>
                    <div class="col-md-3">
                        <label class="position-relative">
                            درصد پیشرفت
                            <input type="checkbox" name="columns[]" value="progress_percent">
                        </label>
                    </div>
                    <div class="col-md-3">
                        <label class="position-relative">
                            مبلغ پرداختی
                            <input type="checkbox" name="columns[]" value="pay_amount">
                        </label>
                    </div>
                </div>
                <div class="row d-flex align-items-center mt-2">
                    <div class="col-lg-6 col-12">
                        <div class="input-group">
                            <label>حداقل درصد پیشرفت</label>
                            <input type="text" name="progress_percent" value="60">
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="input-group">
                            <label>حداقل مبلغ پرداخت</label>
                            <input type="text" name="pay_amount" value="70000">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="input-group">
                            <label>بازه ثبت نام</label>
                            <input type="text" name="starts_at" value="{{now()->subYears(5)}}" class="datepicker-start ltr">
                            <label class="min-w-fit">تا</label>
                            <input type="text" name="ends_at" value="{{now()}}" class="datepicker-end ltr">
                        </div>
                    </div>
                    <input type="hidden" name="entity_id" value="">
                    <input type="hidden" name="entity_type" value="lms_products">
                    <div class="col-12 col-sm-4 me-auto d-flex">
                        <button type="submit" class="btn-primary px-5 me-auto">دریافت خروجی
                            <i class="si-file-download-r"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
