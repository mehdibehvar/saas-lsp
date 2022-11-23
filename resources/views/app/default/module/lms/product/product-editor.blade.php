@extends('app.default.layout.base')
@section('title', 'ادیتور دوره '.FAKER('course'))
@section('content')
    <div class="dash-content position-relative">
        <section class="md drawer-lg drawer-section no-header min-h-fit sticky-top">
            <div class="content padding-x">
                <div class="list">
                    <?php for($i=1;$i<=rand(3,25);$i++): ?>
                    <a href="#">
                        <i class="icon si-chart-bar-r"></i>
                        <span class="truncate"><?=FAKER('lesson')?></span>
                    </a>
                    <?php endfor; ?>
                </div>
            </div>
        </section>
        <section>
            <div class="header row">
                <div class="col-xl-6 col-lg-12 d-inline-flex">
                    <button class="btn-circle sm drawer-section-btn ms-4 d-lg-none d-flex">
                        <i class="si-menu-r"></i>
                    </button>
                    <div class="list-separator sm overflow-x-scroll flex-grow-1 flex-nowrap">
                        <span>
                        <i class="si-align-left-r"></i>
                        ۱ بخش
                        </span>
                        <span>
                        <i class="si-play"></i>
                        ۲ ویدیو
                        </span>
                        <span>
                        <i class="si-checkbox-square"></i>
                       ۰ آزمون
                        </span>
                        <span>
                        <i class="si-code-r"></i>
                        ۰ کاتا
                        </span>
                        <span>
                        <i class="si-webcam"></i>
                        ۰ وبینار
                        </span>
                    </div>
                </div>
                <div class="col-xl-2 col-sm-4">
                    <a href="add.php" class="btn-primary sm w-100">
                        <i class="si-tv-r"></i>
                        مشاهده دوره
                    </a>
                </div>
                <div class="col-xl-2 col-sm-4 col-6">
                    <a href="add.php" class="btn sm w-100">
                        <i class="si-list-unordered-3"></i>
                        افزودن سرتیتر
                    </a>
                </div>
                <div class="col-xl-2 col-sm-4 col-6">
                    <a href="add.php" class="btn sm w-100">
                        <i class="si-playlist-plus"></i>
                        افزودن بخش
                    </a>
                </div>
            </div>
            <div class="content">
                <div class="list-row active">
                    <div class="content overflow-x-scroll">
                        <i class="icon sm si-arrows-move-2-r"></i>
                        <input type="checkbox" class="switch ms-2 ms-sm-4 me-sm-2">
                        <span class="title lg">مفاهیم پایه و پروتکل های وب</span>
                        <a target="_blank" href="add.php" class="row-icon btn-circle sm si-edit-3 me-auto"></a>
                        <a target="_blank" href="" class="row-icon btn-circle sm si-trash-2"></a>
                    </div>
                    <div class="footer active">
                        <div class="card-inline padding-0 table-responsive overflow-x-scroll">
                            <table class="flex-align-item-center gap-0 item-padding">
                                <tbody>
                                <tr>
                                    <td class="hover-action">
                                        <i class="icon si-arrows-move-2-r text-secondary-70"></i>
                                        <input type="checkbox" class="switch mx-sm-4 mx-3">
                                        <i class="icon sm si-clock ms-sm-4 text-secondary-70"
                                           title="منتشر شده در <?= FAKER('date') ?>"></i>
                                        <i class="icon sm si-play me-4 ms-2 text-secondary-70"></i>
                                        <span class="fw-600">پروتکل چیست؟</span>
                                        <a href="" class="btn sm ms-3 ha-show me-auto">
                                            <i class="si-export-r"></i>
                                            <span class="d-none d-lg-inline-flex">آپلود</span>
                                        </a>
                                        <a target="_blank" href="add.php"
                                           class="ha-show btn-circle xs si-edit-3 text-warning"></a>
                                        <a target="_blank" href=""
                                           class="ha-show btn-circle xs si-trash-2 text-danger"></a>
                                        <span class="badge-success sm ha-d-none me-2 me-lg-0">
                                            <?= PERSIAN_NUMBER(rand(1, 35)) ?> <i class="si-play-circle"></i>
                                        </span>
                                    </td>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="hover-action">
                                        <i class="icon si-arrows-move-2-r text-secondary-70"></i>
                                        <input type="checkbox" class="switch mx-sm-4 mx-3">
                                        <i class="icon sm si-clock ms-sm-4 text-secondary-70"
                                           title="منتشر شده در <?= FAKER('date') ?>"></i>
                                        <i class="icon sm si-play me-4 ms-2 text-secondary-70"></i>
                                        <span class="fw-600">مدل و معماری شبکه اینترنت</span>
                                        <a href="" class="btn sm ms-3 ha-show me-auto">
                                            <i class="si-export-r"></i>
                                            <span class="d-none d-lg-inline-flex">آپلود</span>
                                        </a>
                                        <a target="_blank" href="add.php"
                                           class="ha-show btn-circle xs si-edit-3 text-warning"></a>
                                        <a target="_blank" href=""
                                           class="ha-show btn-circle xs si-trash-2 text-danger"></a>
                                        <span class="badge-success sm ha-d-none me-2 me-lg-0">
                                            <?= PERSIAN_NUMBER(rand(1, 35)) ?> <i class="si-play-circle"></i>
                                        </span>
                                    </td>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="hover-action">
                                        <i class="icon si-arrows-move-2-r text-secondary-70"></i>
                                        <input type="checkbox" class="switch mx-sm-4 mx-3">
                                        <i class="icon sm si-clock ms-sm-4 text-secondary-70"
                                           title="منتشر شده در <?= FAKER('date') ?>"></i>
                                        <i class="icon sm si-play me-4 ms-2 text-secondary-70"></i>
                                        <span class="fw-600">آشنایی با مرورگرهای وب</span>
                                        <a href="" class="btn sm ms-3 ha-show me-auto">
                                            <i class="si-export-r"></i>
                                            <span class="d-none d-lg-inline-flex">آپلود</span>
                                        </a>
                                        <a target="_blank" href="add.php"
                                           class="ha-show btn-circle xs si-edit-3 text-warning"></a>
                                        <a target="_blank" href=""
                                           class="ha-show btn-circle xs si-trash-2 text-danger"></a>
                                        <span class="badge-success sm ha-d-none me-2 me-lg-0">
                                            <?= PERSIAN_NUMBER(rand(1, 35)) ?> <i class="si-play-circle"></i>
                                        </span>
                                    </td>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="hover-action">
                                        <i class="icon si-arrows-move-2-r text-secondary-70"></i>
                                        <input type="checkbox" class="switch mx-sm-4 mx-3">
                                        <i class="icon sm si-clock ms-sm-4 text-secondary-70"
                                           title="منتشر شده در <?= FAKER('date') ?>"></i>
                                        <i class="icon sm si-play me-4 ms-2 text-secondary-70"></i>
                                        <span class="fw-600">آشنایی با سرور و وب سرورها</span>
                                        <a href="" class="btn sm ms-3 ha-show me-auto">
                                            <i class="si-export-r"></i>
                                            <span class="d-none d-lg-inline-flex">آپلود</span>
                                        </a>
                                        <a target="_blank" href="add.php"
                                           class="ha-show btn-circle xs si-edit-3 text-warning"></a>
                                        <a target="_blank" href=""
                                           class="ha-show btn-circle xs si-trash-2 text-danger"></a>
                                        <span class="badge-success sm ha-d-none me-2 me-lg-0">
                                            <?= PERSIAN_NUMBER(rand(1, 35)) ?> <i class="si-play-circle"></i>
                                        </span>
                                    </td>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="hover-action">
                                        <i class="icon si-arrows-move-2-r text-secondary-70"></i>
                                        <input type="checkbox" class="switch mx-sm-4 mx-3">
                                        <i class="icon sm si-clock ms-sm-4 text-secondary-70"
                                           title="منتشر شده در <?= FAKER('date') ?>"></i>
                                        <i class="icon sm si-play me-4 ms-2 text-secondary-70"></i>
                                        <span class="fw-600">آشنایی با مدل های لایه بندی شبکه</span>
                                        <a href="" class="btn sm ms-3 ha-show me-auto">
                                            <i class="si-export-r"></i>
                                            <span class="d-none d-lg-inline-flex">آپلود</span>
                                        </a>
                                        <a target="_blank" href="add.php"
                                           class="ha-show btn-circle xs si-edit-3 text-warning"></a>
                                        <a target="_blank" href=""
                                           class="ha-show btn-circle xs si-trash-2 text-danger"></a>
                                        <span class="badge-success sm ha-d-none me-2 me-lg-0">
                                            <?= PERSIAN_NUMBER(rand(1, 35)) ?> <i class="si-play-circle"></i>
                                        </span>
                                    </td>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="hover-action">
                                        <i class="icon si-arrows-move-2-r text-secondary-70"></i>
                                        <input type="checkbox" class="switch mx-sm-4 mx-3">
                                        <i class="icon sm si-clock ms-sm-4 text-secondary-70"
                                           title="منتشر شده در <?= FAKER('date') ?>"></i>
                                        <i class="icon sm si-play me-4 ms-2 text-secondary-70"></i>
                                        <i class="icon sm si-checkbox-square ms-2 text-primary-70"></i>
                                        <span class="fw-600">آزمون سطح ساده</span>
                                        <a href="questions.php" class="btn sm ms-3 ha-show me-auto">
                                            <i class="si-list-ordered-r"></i>
                                            <span class="d-none d-lg-inline-flex">مدیریت سوالات</span>
                                        </a>
                                        <a href="" class="btn sm ms-3 ha-show">
                                            <i class="si-export-r"></i>
                                            <span class="d-none d-lg-inline-flex">آپلود</span>
                                        </a>
                                        <a target="_blank" href="add.php"
                                           class="ha-show btn-circle xs si-edit-3 text-warning"></a>
                                        <a target="_blank" href=""
                                           class="ha-show btn-circle xs si-trash-2 text-danger"></a>
                                        <span class="badge-success sm ha-d-none me-2 me-lg-0">
                                            <?= PERSIAN_NUMBER(rand(1, 35)) ?> <i class="si-play-circle"></i>
                                        </span>
                                    </td>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="hover-action">
                                        <i class="icon si-arrows-move-2-r text-secondary-70"></i>
                                        <input type="checkbox" class="switch mx-sm-4 mx-3">
                                        <i class="icon sm si-clock ms-sm-4 text-secondary-70"
                                           title="منتشر شده در <?= FAKER('date') ?>"></i>
                                        <i class="icon sm si-play me-4 ms-2 text-secondary-70"></i>
                                        <i class="icon sm si-code-r ms-2 text-primary-70"></i>
                                        <span class="fw-600">تمرین شماره ۱</span>
                                        <a href="kata-question.php" class="btn sm ms-3 ha-show me-auto">
                                            <i class="si-list-unordered-3-r"></i>
                                            <span class="d-none d-lg-inline-flex">سوالات</span>
                                        </a>
                                        <a href="" class="btn sm ms-3 ha-show">
                                            <i class="si-export-r"></i>
                                            <span class="d-none d-lg-inline-flex">آپلود</span>
                                        </a>
                                        <a target="_blank" href="add.php"
                                           class="ha-show btn-circle xs si-edit-3 text-warning"></a>
                                        <a target="_blank" href=""
                                           class="ha-show btn-circle xs si-trash-2 text-danger"></a>
                                        <span class="badge-success sm ha-d-none me-2 me-lg-0">
                                            <?= PERSIAN_NUMBER(rand(1, 35)) ?> <i class="si-play-circle"></i>
                                        </span>
                                    </td>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <form class="item-save-form input-group m-4 mt-0"
                                  action="https://dev.7learn.com/app/product/items" method="post" autocomplete="off">
                                <input type="hidden" name="course_id" value="60">
                                <input type="hidden" name="chapter_id" value="6967">
                                <select name="type" class="max-w-fit">
                                    <option value="video" selected="">افزودن جلسه ویدیویی</option>
                                    <option value="podcast">افزودن جلسه صوتی</option>
                                    <option value="text">افزودن جلسه متنی</option>
                                    <option value="kata">افزودن تمرین</option>
                                    <option value="quiz">افزودن آزمون</option>
                                    <option value="form">افزودن فرم (جمع آوری اطلاعات)</option>
                                    <option value="webinar">افزودن وبینار</option>
                                </select>
                                <input type="text" placeholder="یک عنوان گویا بین ۱۰ تا ۱۰۰ حرف برای جلسه بنویسید...">
                                <button type="submit" class="si-plus-r"></button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="list-row">
                    <div class="content overflow-x-scroll">
                        <i class="icon sm si-arrows-move-2-r"></i>
                        <input type="checkbox" class="switch ms-2 ms-sm-4 me-sm-2">
                        <span class="title lg">راه اندازی بستر برنامه نویسی جاوااسکریپت</span>
                        <a target="_blank" href="add.php" class="row-icon btn-circle sm si-edit-3 me-auto"></a>
                        <a target="_blank" href="" class="row-icon btn-circle sm si-trash-2"></a>
                    </div>
                </div>
                <div class="list-row">
                    <div class="content overflow-x-scroll">
                        <i class="icon sm si-arrows-move-2-r"></i>
                        <input type="checkbox" class="switch ms-2 ms-sm-4 me-sm-2">
                        <span class="title lg">جاوااسکریپت مقدماتی (جدید)</span>
                        <a target="_blank" href="add.php" class="row-icon btn-circle sm si-edit-3 me-auto"></a>
                        <a target="_blank" href="" class="row-icon btn-circle sm si-trash-2"></a>
                    </div>
                </div>
                <div class="list-row">
                    <div class="content overflow-x-scroll">
                        <i class="icon sm si-arrows-move-2-r"></i>
                        <input type="checkbox" class="switch ms-2 ms-sm-4 me-sm-2">
                        <span class="title lg">آموزش Git</span>
                        <a target="_blank" href="add.php" class="row-icon btn-circle sm si-edit-3 me-auto"></a>
                        <a target="_blank" href="" class="row-icon btn-circle sm si-trash-2"></a>
                    </div>
                </div>
                <div class="list-row">
                    <div class="content overflow-x-scroll">
                        <i class="icon sm si-arrows-move-2-r"></i>
                        <input type="checkbox" class="switch ms-2 ms-sm-4 me-sm-2">
                        <span class="title lg">وبینار اول دوره متخصص JS به همراه پرسش و پاسخ</span>
                        <a target="_blank" href="add.php" class="row-icon btn-circle sm si-edit-3 me-auto"></a>
                        <a target="_blank" href="" class="row-icon btn-circle sm si-trash-2"></a>
                    </div>
                </div>
                <div class="list-row">
                    <div class="content overflow-x-scroll">
                        <i class="icon sm si-arrows-move-2-r"></i>
                        <input type="checkbox" class="switch ms-2 ms-sm-4 me-sm-2">
                        <span class="title lg">جاوااسکریپت سطح متوسط</span>
                        <a target="_blank" href="add.php" class="row-icon btn-circle sm si-edit-3 me-auto"></a>
                        <a target="_blank" href="" class="row-icon btn-circle sm si-trash-2"></a>
                    </div>
                </div>
                <div class="list-row">
                    <div class="content overflow-x-scroll">
                        <i class="icon sm si-arrows-move-2-r"></i>
                        <input type="checkbox" class="switch ms-2 ms-sm-4 me-sm-2">
                        <span class="title lg">جاوااسکریپت سطح پیشرفته</span>
                        <a target="_blank" href="add.php" class="row-icon btn-circle sm si-edit-3 me-auto"></a>
                        <a target="_blank" href="" class="row-icon btn-circle sm si-trash-2"></a>
                    </div>
                </div>
                <div class="container">
                    <div class="row mt-4 px-0 px-md-4">
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-sm-4 col-6 me-auto">
                            <a href="add.php" class="btn w-100">
                                <i class="si-list-unordered-3 icon"></i>
                                افزودن سرتیتر
                            </a>
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-sm-4 col-6">
                            <a href="add.php" class="btn w-100">
                                <i class="si-playlist-plus icon"></i>
                                افزودن بخش
                            </a>
                        </div>
                        <div class="col-xxl-3 col-xl-4  col-lg-12 col-sm-4">
                            <a href="add.php" class="btn-secondary w-100">
                                <i class="si-tv-r icon"></i>
                                افزودن آزمون پایانی
                            </a>
                        </div>
                        <div class="col-12 d-flex align-items-center mt-md-4">
                            <form class="card" style="background: var(--primary-5)"
                                  action="/app/product/60/import-chapters" method="post" class="ajax-form"
                                  data-after-success="refre111sh">
                                <span class="header"
                                      style="background: var(--primary-3)">افزودن سرفصل از دوره های دیگر</span>
                                <div>
                                    <div class="row">
                                        <div class="col-xl-8">
                                            <div class="input-group">
                                                <label>جستجو در سرفصل ها</label>
                                                <select name="" id="" class="select-js-add">
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xl-4">
                                            <button class="btn-primary w-100">افزودن سرفصل ها به دوره</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('app.default.module.lms.product.partials._product-editor-modal-add-chapter')
    @include('app.default.module.lms.product.partials._product-editor-modal-add-head')
    @include('app.default.module.lms.product.partials._product-editor-modal-attachments')
    @include('app.default.module.lms.product.partials._product-editor-modal-delete-chapter')
    @include('app.default.module.lms.product.partials._product-editor-modal-edit-chapter')
    @include('app.default.module.lms.product.partials._product-editor-modal-edit-video')
    @include('app.default.module.lms.product.partials._product-editor-modal-kata')
@endsection
@section('footer')
    @include('app.default.scripts.magic-suggest')
    @include('app.default.scripts.quill-editor-multiple')
    <script>
        $('.select-js-add').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-items').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
