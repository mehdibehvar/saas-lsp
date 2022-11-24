<div class="content tab-content active">
    <div class="row row-fix-m pb-2 pb-sm-4 align-items-center">
        <div class="col-lg-2 col-sm-3 col-6">
            <a href="" class="btn-success sm w-100">
                <i class="si-plus-r"></i>
                افزودن
            </a>
        </div>
        <div class="col-6 d-flex d-sm-none me-auto ltr">
            <button class="btn-circle sm si-filter-2 filter-btn"></button>
        </div>
        <div class="col-xxl-2 col-lg-3 col-sm-4 col-8 d-none d-sm-flex filter-content">
            <select name="" id="" class="sm">
                <option value="-1">کارهای دسته‌جمعی</option>
                <option value="delete">پاک کردن</option>
            </select>
        </div>
        <div class="col-lg-1 col-sm-2 col-4 d-none d-sm-flex filter-content">
            <button class="w-100 btn-outline-danger sm">اجرا</button>
        </div>
        <div class="col-xxl-7 col-lg-6 d-none d-lg-flex">
            @include('app.default.components.general.mini-pagination')
        </div>
    </div>
    @include('app.default.module.core.term.partials._form-add-category')
    <div class="row mx-0">
        <div class="col overflow-x-scroll px-0">
            <div class="list-row head">
                <div class="content align-items-center">
                    <input type="checkbox" name="" class="ms-4">
                    <div class="list-col flex-grow-1">
                        <span class="title">نام</span>
                    </div>
                    <div class="list-col flex-grow-1">
                        <span class="title">توضیح</span>
                    </div>
                    <div class="list-col md align-items-center">
                        <span class="title">نامک</span>
                    </div>
                    <div class="list-col sm">
                        <span class="title">والد</span>
                    </div>
                    <div class="list-col xs">
                        <span class="title justify-content-center">تعداد</span>
                    </div>
                </div>
            </div>
            @for ($i = 1; $i <= 10; $i++)
                @include('app.default.module.core.term.partials._category-item')
            @endfor
        </div>
    </div>
    <div class="row row-fix-m">
        <div class="col-12 pt-4">
            @include('app.default.components.general.pagination')
        </div>
    </div>
</div>
