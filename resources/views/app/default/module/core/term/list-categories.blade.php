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
    <form method="post" action="" class="list-row-simple collapse collapsed">
        <input type="hidden" name="type" value="category">
        <div class="row align-items-center">
            <div class="col-md-3 col-sm-6">
                <div class="input">
                    <input type="text" name="name_fa">
                    <label>نام فارسی</label>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="input ltr">
                    <input type="text" name="name_en">
                    <label>english name</label>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="input ltr">
                    <input type="text" name="slug">
                    <label>slug</label>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="input-group">
                    <label>دسته‌بندی</label>
                    <select name="parent" id="">
                        <option value="">دسته مادر</option>
                        <option value=""><?=FAKER('cat_fa') ?></option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="input textarea">
                    <textarea name="content" id=""></textarea>
                    <label>توضیحات دسته بندی</label>
                </div>
            </div>
            <div class="col-md-3 col-7">
                <label><input class="switch" type="checkbox" name="is_tech"> تکنولوژی هست</label>
            </div>
            <div class="col-md-3 col-5">
                <button class="w-100 btn-success" type="submit">افزودن</button>
            </div>
        </div>
    </form>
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
            <?php for ($i = 1; $i <= 10; $i++): ?>
            <div class="list-row type-text post approved hover-action">
                <div class="content">
                    <input type="checkbox" name="" class="ms-4">
                    <div class="list-col flex-grow-1">
                        <a href="#" class="title"><?= FAKER('cat_fa') ?></a>
                        <div class="options ha-show">
                            <a href="#">ویرایش</a>
                            <a class="text-danger-dark" href="#">زباله‌دان</a>
                            <a href="#">پیش‌نمایش</a>
                        </div>
                    </div>
                    <div class="list-col flex-grow-1">
                        <span class="subtitle"><?= FAKER('cat_content') ?></span>
                    </div>
                    <div class="list-col md align-items-center">
                        <span class="subtitle"><?=FAKER('cat_slug')?></span>
                    </div>
                    <div class="list-col sm">
                        <a href="#" class="subtitle"><?=FAKER('cat_fa')?></a>
                    </div>
                    <div class="list-col xs align-items-center">
                        <a href="#" class="badge-message after-none"><?=PERSIAN_NUMBER(rand(1,100))?></a>
                    </div>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </div>
    <div class="row row-fix-m">
        <div class="col-12 pt-4">
            @include('app.default.components.general.pagination')
        </div>
    </div>
</div>
