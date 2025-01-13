<div class="modal stable md" id="export-modal">
    <div class="card">
        <div class="header">
            <i class="icon si-plus-square"></i>
            <span>خروجی شرطی</span>
            <i class="close si-cross-r"></i>
        </div>
        <div class="content">
            <form class="row" action="{{safe_route('lms.enrollment.export')}}">
                <div class="col-12">
                    <div class="input-group">
                        <label>فیلدها</label>
                        <div class="d-flex align-items-center flex-wrap">
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" name="columns[]" value="mobile">
                                    موبایل
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" name="columns[]" value="email">
                                    ایمیل
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" name="columns[]" value="full_name">
                                    نام کاربر
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" name="columns[]" value="created_at">
                                    تاریخ ثبت نام
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" name="columns[]" value="progress_percent">
                                    درصد پیشرفت
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" name="columns[]" value="pay_amount">
                                    مبلغ پرداختی
                                </label>
                            </span>
                        </div>
                    </div>
                </div>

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
                <div class="col-12">
                    <div class="input-group">
                        <label>بازه ثبت نام</label>
                        <input type="text" name="starts_at" value="{{now()->subYears(5)}}"
                               class="datepicker-start ltr">
                        <label style="min-width: 50px;">تا</label>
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
            </form>
        </div>
    </div>
</div>
