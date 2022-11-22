@extends('app.default.layout.base')
@section('title', 'ویرایش مقاله')
@section('content')
    <div class="dash-content p-stable">
        <section class="parent">
            <div class="row d-lg-none">
                <div class="col-12 d-flex align-items-center">
                    <button class="btn-primary sm me-auto">
                        <i class="si-diskette d-none d-sm-inline-flex"></i>
                        ذخیره
                    </button>
                    <button class="btn-success sm me-2">
                        <i class="si-check-circle d-none d-sm-inline-flex"></i>
                        انتشار نهایی
                    </button>
                    <button class="btn-circle sm si-filter-2 me-2 filter-btn drawer-section-btn"></button>
                </div>
            </div>
            <section>
                <div class="header padding-bottom flex-wrap">
                    <span class="title w-100 w-sm-fit">
                        <i class="icon si-edit-3"></i>
                        ویرایش محتوا</span>
                    <button class="btn-primary sm me-auto mt-2 mt-sm-0 d-none d-lg-inline-flex">
                        <i class="si-diskette"></i>
                        ذخیره
                    </button>
                    <button class="btn-success sm me-2 mt-2 mt-sm-0 d-none d-lg-inline-flex">
                        <i class="si-check-circle"></i>
                        انتشار نهایی
                    </button>
                </div>
                <div class="content padding-x">
                    <div class="row g-2 align-items-center">
                        <div class="col-12">
                            <div class="input-group">
                                <label>عنوان</label>
                                <input type="text" name="title" placeholder="عنوان را اینجا بنویسید...">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-group">
                                <input class="ltr" type="text" name="title" placeholder="type...">
                                <label class="ltr">slug</label>
                            </div>
                        </div>
                        <div class="col-12 mt-4">
                            <div class="editor" name="content" style="min-height: 650px"></div>
                        </div>
                    </div>
                </div>
            </section>
            <section style="margin-bottom: calc(var(--gutter) * 15)">
                <div class="header p-0 card-info ">
                    <a href="" class="item active">
                        <i class="icon si-chart-bar"></i>
                        <div class="text">
                            <span class="title">سئو</span>
                        </div>
                    </a>
                    <a href="" class="item">
                        <i class="icon si-chart-bar"></i>
                        <div class="text">
                            <span class="title">مقالات مرتبط</span>
                        </div>
                    </a>
                    <div class="item">
                        <i class="icon si-chart-bar"></i>
                        <div class="text">
                            <span class="title">مدیای اختصاصی</span>
                        </div>
                    </div>
                </div>
                <div class="content padding-x tab-content active">
                    <div class="header pt-2">
                        <a href="#" class="btn-outline-primary active mb-1"><i class="si-gear-2"></i> عمومی</a>
                        <a href="#" class="btn-outline-primary mb-1"><i class="si-briefcase"></i> پیشرفته</a>
                        <a href="#" class="btn-outline-primary mb-1"><i class="si-star"></i>schema</a>
                        <a href="#" class="btn-outline-primary mb-1"><i class="si-share"></i> شبکه‌های اجتماعی</a>
                    </div>
                    <div class="tab-content active padding-top">

                        <div class="card padding bg-secondary-3 mb-2">
                            <div class="input">
                                <input type="text" name="">
                                <label>عنوان</label>
                            </div>
                            <span class="t-subtitle align-items-start px-0">این چیزی است که وقتی این نوشته در نتایج جستجو نشان داده می شود، در خط اول ظاهر می شود.</span>
                        </div>
                        <div class="card padding bg-secondary-3 mb-2">
                            <div class="input">
                                <input type="text" name="">
                                <label>پیوندیکتا</label>
                            </div>
                            <span class="t-subtitle align-items-start px-0">این URL یونیک این صفحه است که در نتایج جستجو در زیر عنوان نوشته نمایش داده می شود.</span>
                        </div>
                        <div class="card padding bg-secondary-3">
                            <div class="input">
                                <input type="text" name="">
                                <label>توضیح</label>
                            </div>
                            <span class="t-subtitle align-items-start px-0">این همان توضیحی است که هنگام نمایش در نتایج جستجو دیده می شود.</span>
                        </div>
                    </div>
                </div>
                <div class="content tab-content">
                    <div class="list hoverable-list">
                        @for($i = 1; $i <= 6; $i++)
                        <a href="#"><i class="si-chart-bar-r icon"></i><?= FAKER('article') ?></a>
                        @endfor
                    </div>
                </div>
                <div class="content padding-x tab-content">
                    <div class="input-group mt-2">
                        <select name="" id="" class="max-w-fit">
                            <option value="">فرمت</option>
                            <option value="">فایل ویدیویی</option>
                            <option value="">فایل صوتی</option>
                        </select>
                        <input type="text" name="" placeholder="اسم فایل" class="max-w-fit">
                        <input type="text" name="" class="ltr" placeholder="https://...">
                        <a class="btn si-export-r" href="https://7learn.com/uploader/" target="_blank"></a>
                    </div>
                </div>
            </section>
        </section>
        <section class="parent radius sm drawer-lg drawer-section">
            <section style="padding: calc(var(--gutter) * 1.25) calc(var(--gutter) * 1.5) !important;">
                <div class="row g-0">
                    <div class="col-4">
                        <span class="t-subtitle fw-700 text-primary">پیش‌نویس</span>
                    </div>
                    <div class="col-8 me-auto text-start">
                        <span class="t-subtitle sm">
                            <?= 'ددلاین: ' . FAKER('date') ?>
                        </span>
                    </div>
                </div>
            </section>
            <section class="collapse collapsed">
                <div class="header">
                    <span class="title">راهنمای نویسنده</span>
                    <button class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"></button>
                </div>
                <div class="content collapse-content">
                    <p class="padding-x t-subtitle lh-1-75"><?= FAKER('article') ?></p>
                    <p class="padding-x t-subtitle lh-1-75"><?= FAKER('article') ?></p>
                    <p class="padding-x t-subtitle lh-1-75"><?= FAKER('article') ?></p>
                    <p class="padding-x t-subtitle lh-1-75"><?= FAKER('article') ?></p>
                </div>
            </section>
            <section class="collapse">
                <div class="header">
                    <span class="title">نوع مقاله</span>
                    <button class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"></button>
                </div>
                <div class="content collapse-content">
                    <div class="list hoverable-list p-sm">
                        <label>
                            <input type="radio" name="type" value="post">
                            مقاله
                            <i class="icon si-chart-bar me-auto ms-0"></i>
                        </label>
                        <label>
                            <input type="radio" name="type" value="page">
                            برگه
                            <i class="icon si-book me-auto ms-0"></i>
                        </label>
                        <label>
                            <input type="radio" name="type" value="video">
                            ویدیو
                            <i class="icon si-video-camera me-auto ms-0"></i>
                        </label>
                        <label>
                            <input type="radio" name="type" value="podcast">
                            پادکست
                            <i class="icon si-music-note-2 me-auto ms-0"></i>
                        </label>
                        <label>
                            <input type="radio" name="type" value="qa">
                            سوالات متداول
                            <i class="icon si-comment-text me-auto ms-0"></i>
                        </label>
                    </div>
                </div>
            </section>
            <section class="collapse">
                <div class="header">
                    <span class="title">دسته‌بندی</span>
                    <button class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"></button>
                </div>
                <div class="content collapse-content">
                    <form action="" class="padding-x mb-2 mb-sm-4">
                        <div class="input-group sm">
                            <input class="sm" type="text" placeholder="جستجو...">
                            <button class="sm si-search-r" type="submit"></button>
                        </div>
                    </form>
                    <div class="list hoverable-list p-xs t-sm scrollable" style="max-height: 250px;">
                        @for($i = 1; $i <= 50; $i++)
                        <label>
                            <input type="checkbox" name="category" value="post">
                                <?= rand(1, 100) % 2 == 0 ? '<span><span class="text-secondary-30">---</span>'.FAKER('cat_fa').'</span>' : '<span class="fw-700">'.FAKER('cat_fa').'</span>' ?>
                            <input type="radio" name="category_primary" value="" class="me-auto show-after-check"
                                   title="دسته اصلی">
                        </label>
                        @endfor
                    </div>
                </div>
            </section>
            <section class="collapse">
                <div class="header">
                    <span class="title">برچسب‌ها</span>
                    <button class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"></button>
                </div>
                <div class="content collapse-content padding-x padding-bottom">
                    <div class="">
                        @for($i = 1; $i <= 6; $i++)
                        <a href="" class="badge-secondary-light sm"><i
                                class="si-cross-r"></i><?= FAKER('cat_fa') ?></a>
                        @endfor
                    </div>
                </div>
            </section>
            <section class="collapse">
                <div class="header">
                    <span class="title">تصویر شاخص</span>
                    <button class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"></button>
                </div>
                <div class="content collapse-content padding-x padding-bottom">
                    <label class="btn sm w-100" for="file-thumbnail">
                        <i class="si-image-download"></i>
                        قرار دادن به‌عنوان تصویر شاخص
                        <input type="file" name="file" id="file-thumbnail" class="d-none">
                    </label>
                    <div class="progress mt-4">
                        <div class="progress-bar" style="--bg:var(--primary);width: 74%">در حال آپلود</div>
                    </div>
                    <span class="t-subtitle mt-4">
                        <i class="si-info fs-18"></i>
                         حداکثر اندازه پرونده برای بارگذاری: 500 مگابایت.
                    </span>
                </div>
            </section>
            <span class="t-subtitle pb-4 pb-md-5 pe-3 pe-sm-0">
                <i class="si-arrow-swap-r" style="transform: rotate(90deg)"></i>
                می‌توانید سکشن‌های بالا را جابجا کنید
            </span>
        </section>
    </div>
@endsection
@section('footer')
    @include('app.default/scripts/magic-suggest')
    @include('app.default/scripts/date-picker')
@endsection
