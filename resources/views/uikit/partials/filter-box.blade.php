<section class="no-header">
    <div class="content padding-x">
        <p class="mb-3"><span class="fw-600">استاندارد بخش فیلتر ها (رسپانسیو بررسی شود)</span></p>
        <div class="row row-fix-m pb-2 pb-sm-4">
            <div class="col-12 d-flex d-md-none me-auto ltr">
                <button class="btn-circle sm si-filter-2 filter-btn"
                        onclick="toggleClass(this, '.filter-content', 'd-none')"></button>
            </div>
            <div class="col-xxl-2 col-lg-3 col-md-3 col-sm-3 col-6 d-md-flex filter-content d-none">
                <select class="sm">
                    <option value="all">همهٔ موارد رسانه‌ای</option>
                    <option value="image">تصویرها</option>
                    <option value="audio">صوت</option>
                    <option value="video">ویدئو</option>
                    <option value="">مستندات</option>
                    <option value="">صفحه‌های گسترده</option>
                    <option value="">بایگانی‌ها</option>
                    <option value="unattached">پیوست‌نشده</option>
                    <option value="mine">رسانه‌های من</option>
                </select>
            </div>
            <div class="col-xxl-2 col-lg-2 col-md-2 col-sm-3 col-6 d-md-flex filter-content d-none">
                <select class="sm">
                    <option value="all">همهٔ تاریخ‌ها</option>
                    <option value="0">ژوئن 2022</option>
                    <option value="1">می 2022</option>
                </select>
            </div>
            <div class="col-xxl-2 col-lg-3 col-md-3 col-sm-3 col-6 d-md-flex filter-content d-none">
                <select class="sm" name="action">
                    <option value="-1">کارهای دسته‌جمعی</option>
                    <option value="delete">حذف برای همیشه</option>
                </select>
            </div>
            <div class="col-xxl-1 col-lg-2 col-md-2 col-sm-3 col-6 d-md-flex filter-content d-none">
                <button class="w-100 sm btn-outline-danger">صافی</button>
            </div>
            <div class="col-lg-4 me-auto d-none d-xxl-flex">
                <div class="pagination">
                    <span>۱۵۶ مورد</span>
                    <a href="#" class="si-chevrons-right-r"></a>
                    <a href="#" class="si-chevron-right-r"></a>
                    <input type="text" value="۵">
                    <span>از ۸</span>
                    <a href="#" class="si-chevron-left-r"></a>
                    <a href="#" class="si-chevrons-left-r"></a>
                </div>
            </div>
        </div>
        <div class="row">
            <p class="d-flex align-items-center">
                <span class="fw-600">استاندارد انتخاب همه checkbox ها</span>
                <label class="btn btn-outline-secondary sm me-auto">
                    <input type="checkbox" data-jsc="checked-all">
                    <span class="fs-14">انتخاب همه</span>
                </label>
            </p>
            <div class="col-6 col-lg-3 col-sm-4">
                <div class="card-checked">
                    <p class="text">دانشجویان</p>
                    <input class="hide" type="checkbox" name="transfer_conditions[roles][]"
                           value="user">
                </div>
            </div>
            <div class="col-6 col-lg-3 col-sm-4">
                <div class="card-checked">
                    <p class="text">مدرسین</p>
                    <input class="hide" type="checkbox" name="transfer_conditions[roles][]"
                           value="teacher">
                </div>
            </div>
            <div class="col-6 col-lg-3 col-sm-4">
                <div class="card-checked">
                    <p class="text">مشاورین</p>
                    <input class="hide" type="checkbox" name="transfer_conditions[roles][]"
                           value="mentor">
                </div>
            </div>
        </div>
    </div>
</section>
