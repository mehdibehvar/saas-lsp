<section>
    <div class="header p-0 card-info sticky-header">
        <div class="item w-100">
            <div class="text">
                <span class="title justify-content-end">Select2</span>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="row padding">
            <div class="col-lg-12">
                <label class="fw-600">
                    استفاده از سلکت ۲  استاندارد:
                </label>
            </div>
            <div class="col-lg-6">
                <div class="input-group">
                    <label>دریافت کنندگان مجاز</label>
                    <select id="owner_candidates" name="distribution_plan[owner_candidates][]"
                           class="select2-standard"
                            data-ajax_url="{{ safe_route('hr.employees.getForSelect', ['key' => 'user_id']) }}">

                    </select>
                </div>
            </div>
        </div>
        <div class="row padding">
            <div class="col-lg-12">
                <label class="fw-600">
                    استفاده از سلکت ۲ با تمپلیت کاربران:
                </label>
            </div>
            <div class="col-lg-6">
                <div class="input-group">
                    <label>کاربران</label>
                    <select name="user_id[]" id="users_list" data-placeholder="انتخاب کاربر" class="select2-template"
                        data-template="users" data-ajax_url="{{ safe_route('core.user.getForSelect') }}">
                    </select>
                </div>
            </div>
        </div>
        <div class="row padding">
            <div class="col-lg-12">
                <label class="fw-600">
                    : استفاده از سلکت ۲ با تمپلیت کاربران و انتخاب چندتای
                </label>
            </div>
            <div class="col-lg-6">
                <div class="input-group">
                    <label>کاربران</label>
                    <select name="user_id[]" multiple data-placeholder="انتخاب کاربر" class="select2-template"
                        data-template="users" data-ajax_url="{{ safe_route('core.user.getForSelect') }}">
                    </select>
                </div>
            </div>
        </div>
        <div class="row padding">
            <div class="col-lg-12">
                <label class="fw-600">
                   : استفاده از سلکت ۲ با تمپلیت  ساده کاربران
                </label>
            </div>
            <div class="col-lg-6">
                <div class="input-group">
                    <label>کاربران</label>
                    <select data-placeholder="پیگیری کننده‌ها" name="owner" class="select2-template"
                        data-template="simple-users"
                        data-ajax_url="{{ safe_route('core.user.getForSelect') }}"
                        data-class="sm b-0" data-dropdown-class="b-0">
                    </select>
                </div>
            </div>
        </div>
        <div class="row padding">
            <div class="col-lg-12">
                <label class="fw-600">
                   : استفاده از سلکت ۲ با تمپلیت   ایکون ها
                </label>
            </div>
            <div class="col-lg-6">
                <div class="input-group">
                    <label style="min-width: auto">ایکون</label>
                    <select name="icon_class"
                     class="select2-template"
                     data-template="with-icon"
                     data-ajax-url="{{ safe_route('platform.icon.getForSelect') }}"

                     >

                    </select>
                </div>
            </div>
        </div>
        <div class="row padding">
            <div class="col-lg-12">
                <label class="fw-600">
                   : استفاده از سلکت ۲ با تمپلیت   دسته‌بندی ها
                </label>
            </div>
            <div class="col-lg-6">
                <div class="input-group">
                    <label>دسته‌بندی</label>
                    <select name="category_id" id="category_id" class="select2-standard" data-template="categories"
                        data-ajax-url='/core/term/list?type=category&module=shop'>

                    </select>
                </div>
            </div>
        </div>
        <div class="row padding">
            <div class="col-lg-12">
                <label class="fw-600">
                   : استفاده از سلکت ۲ با تمپلیت استاندارد و سایز sm
                </label>
            </div>
            <div class="col-lg-6">
                    <div class="col-sm-3 col-5">
                        <select id="product_search" name="pi" data-placeholder="انتخاب دوره" class="select2-standard" data-class="sm"
                        data-ajax_url="{{ safe_route('getAvailableForPurchase') }}"  >
                    </select>
                    </div>
            </div>
        </div>
    </div>
</section>
