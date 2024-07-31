<div class="modal lg" id="export-task-info">
    <div class="card">
        <div class="header">
            <i class="icon si-file-download"></i>
            <span>استخراج اطلاعات تسک های فرایند(<span class="text-success">اکسل</span>)</span>
            <i class="close si-cross-r"></i>
        </div>
        <div class="content">
            <form class="row export-task-form update-live-form" >

                <div class="col-12">
                    <div class="input-group step">
                        <label>مرحله</label>
                        <div class="d-flex align-items-center flex-wrap">
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" name="stage_lead">
                                    سر نخ
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" name="stage_negotiation">
                                    در حال مذاکره
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" name="stage_success" value="true">
                                    موفق
                                </label>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group flex-wrap export-fields">
                        <label>فیلدهای خروجی</label>
                        <div class="d-flex flex-wrap">
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" checked name="field_mobile">
                                    موبایل
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" checked name="field_username">
                                    نام کاربر
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" name="field_email">
                                    ایمیل
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" checked name="field_followup_count">
                                    تعداد پیگیری
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" name="field_last_followup_date">
                                    تاریخ آخرین پیگیری
                                </label>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group products">
                        <label>فیلتر محصول</label>
                        <select name="products_filter" id="update-form-select2" multiple class="select2-standard"
                            data-ajax_url="{{ safe_route('getAvailableForPurchase') }}"
                            data-placeholder="همه محصولات (می تواند چند محصول انتخاب شود)">
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group last-follow-up-date">
                        <label>بازه آخرین پیگیری</label>
                        <span class="mx-2">
                            <input type="text" name="followup_start_date" class="datepicker  datepicker-start sm" placeholder="تاریخ شروع"
                               >
                        </span>
                        <span class="mx-2">
                            <input type="text" name="followup_end_date" class="datepicker datepicker-end sm" placeholder="تاریخ پایان"
                               >
                        </span>
                    </div>
                </div>
                
                <div class="footer col-12 me-auto d-flex align-items-center">
                    <div class="text-primary p-2">
                        <span class="update-target tasks-number">۱۲۳</span>
                        <span>مورد</span>
                    </div>
                    <button type="submit" class="btn-primary px-5 me-auto">
                        <span>دریافت خروجی</span><i class="si-arrow-left-r"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
