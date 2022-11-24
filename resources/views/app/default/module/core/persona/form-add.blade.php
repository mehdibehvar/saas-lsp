@extends('app.default.layout.base')
@section('title', 'افزودن پرسونا')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">افزودن پرسونا</span>
                    </div>
                </div>
                <div class="item">
                    <i class="icon si-question"></i>
                    <div class="text">
                        <span class="title">
                            لیست سوالات پرسونا
                            <?='('.PERSIAN_NUMBER(rand(10,40)).' سوال)' ?>
                        </span>
                    </div>
                </div>
            </div>
            <form class="content ajax-form tab-content" method="post" action="<?= site_url('/app/product/save') ?>">
                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-7 col-lg-9">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-12">
                                <div class="input">
                                    <input type="text" name="name">
                                    <label>عنوان پرسونا</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group">
                                    <label>تصویر</label>
                                    <label class="btn primary full" for="file-image">
                                        <i class="si-user-circle"></i> انتخاب تصویر پروفایل <span class="d-none d-sm-inline-flex"> پرسونا</span>
                                        <input type="file" name="image" id="file-image" class="d-none">
                                    </label>
                                </div>
                            </div>
                            <div class="col-12 mt-xxl-4">
                                <div class="editor" name="description" placeholder="نکات مهم برای نویسنده مقاله"></div>
                            </div>
                            <div class="col-sm-8">
                                <label>
                                    <input class="switch" type="checkbox" name="status">
                                    وضعیت فعال / غیرفعال باشد
                                </label>
                            </div>
                            <div class="col-sm-4">
                                <button type="submit" class="btn-primary w-100">ایجاد پرسونا
                                    <i class="si-arrow-left-r"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <div class="content tab-content active">
                <div class="row row-fix-m align-items-center">
                    <div class="col-xl-2 col-md-3 col-sm-4 col-6">
                        <a href="" class="btn-success sm w-100">
                            <i class="si-plus-r"></i>
                            افزودن سوال
                        </a>
                    </div>
                    <div class="col-6 d-flex d-md-none me-auto ltr">
                        <button class="btn-circle sm si-filter-2 filter-btn"></button>
                    </div>
                    <div class="col-xl-2 col-md-3 col-sm-5 col-8 d-none d-md-flex filter-content">
                        <select name="" id="" class="sm">
                            <option value="-1">کارهای دسته‌جمعی</option>
                            <option value="delete">پاک کردن</option>
                        </select>
                    </div>
                    <div class="col-xl-1 col-md-2 col-sm-2 col-4 d-none d-md-flex filter-content">
                        <button class="w-100 sm btn-outline-danger">اجرا</button>
                    </div>
                </div>
                <div class="list-row head">
                    <div class="content">
                        <div class="scrollable">
                            <input type="checkbox" name="" class="ms-4">
                            <div class="separator si-edit-3-r op-0"></div>
                            <div class="list-col w-max-content">
                                <span class="subtitle">عنوان سوال</span>
                            </div>
                        </div>
                        <span class="subtitle d-none d-sm-inline-flex">میزان اهمیت</span>
                        <a href="" class="row-icon btn-circle sm op-0"></a>
                        <a href="" class="row-icon btn-circle sm op-0"></a>
                    </div>
                </div>

                <?php for($i=1;$i<=35;$i++): ?>
                <div class="list-row hover-action">
                    <div class="content">
                        <div class="scrollable">
                            <input type="checkbox" name="" class="ms-4">
                            <div class="separator <?=rand(0,100) % 2 == 0 ? 'si-elements-2' : 'si-chart-bar' ?>"></div>
                            <div class="list-col w-max-content">
                                <span class="subtitle"><?=FAKER('article') ?></span>
                            </div>
                        </div>
                        <span class="subtitle d-none d-sm-inline-flex">خیلی مهم</span>
                        <a href="" class="row-icon ha-show btn-circle sm si-trash"></a>
                        <a href="" class="row-icon ha-show btn-circle sm si-edit-3"></a>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('app.default.scripts.date-picker')
    @include('app.default.scripts.quill-editor-multiple')
    @include('app.default.scripts.magic-suggest')
    <script>
        $('.select-js-category').magicSuggest({
            placeholder: 'دسته‌بندی را انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-author').magicSuggest({
            placeholder: 'نویسنده را انتخاب کنید...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
