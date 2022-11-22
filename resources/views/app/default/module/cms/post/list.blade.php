@extends('app.default.layout.base')
@section('title', 'لیست مقالات')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="index.php" class="item active">
                    <i class="icon si-chart-bar"></i>
                    <div class="text">
                        <span class="title">مقالات</span>
                    </div>
                </a>
                <a href="chapters.php" class="item">
                    <i class="icon si-note-text"></i>
                    <div class="text">
                        <span class="title">برگه‌ها</span>
                    </div>
                </a>
                <a href="chapters.php" class="item">
                    <i class="icon si-calendar-note"></i>
                    <div class="text">
                        <span class="title">تقویم محتوا</span>
                    </div>
                </a>

                <div class="item py-0 me-auto search-box-parent">
                    <div class="input-group sm search-box start">
                        <button class="close-btn btn sm si-cross-r"></button>
                        <input class="sm" type="text" name="" placeholder="جستجو کنید...">
                        <button class="search-btn sm si-search-r"></button>
                    </div>
                </div>
            </div>
            <!--مقالات-->
            <div class="content tab-content active">
                <div class="row row-fix-m align-items-center pb-4">
                    <div class="col-xxl-8">
                        <div class="list-separator sm responsive">
                            <a href="?all">
                                همه
                                <span><?= ' (' . PERSIAN_NUMBER(rand(10000, 100000)) . ')' ?></span>
                            </a>
                            <a class="current" href="?draft">
                                پیش‌نویس
                                <span><?= ' (' . PERSIAN_NUMBER(rand(500, 1000)) . ')' ?></span>
                            </a>
                            <a href="?pending">
                                در انتظار تایید
                                <span><?= ' (' . PERSIAN_NUMBER(rand(500, 1000)) . ')' ?></span>
                            </a>
                            <a href="?published">
                                منتشر‌شده
                                <span><?= ' (' . PERSIAN_NUMBER(rand(500, 1000)) . ')' ?></span>
                            </a>
                            <a href="?archived">
                                آرشیو‌شده
                                <span><?= ' (' . PERSIAN_NUMBER(rand(500, 1000)) . ')' ?></span>
                            </a>
                            <a href="?trash">
                                زباله‌دان
                                <span><?= ' (' . PERSIAN_NUMBER(rand(500, 1000)) . ')' ?></span>
                            </a>
                        </div>
                    </div>
                    <div class="col-xxl-4 d-none d-xxl-flex">
                        @include('app.default.components.general.mini-pagination')
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-4 col-6">
                        <a href="{{route('cms-post-add')}}" class="btn-success sm w-100">
                            <i class="si-plus-r"></i>
                            افزودن
                        </a>
                    </div>
                    <div class="col-6 d-flex d-md-none me-auto ltr">
                        <button class="btn-circle sm si-filter-2 filter-btn"></button>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-6 col-9 d-none d-md-flex filter-content">
                        <select name="" id="" class="sm">
                            <option value="-1">کارهای دسته‌جمعی</option>
                            <option value="delete">پاک کردن</option>
                        </select>
                    </div>
                    <div class="col-xl-1 col-lg-3 col-sm-6 col-3 d-none d-md-flex filter-content">
                        <button class="w-100 sm btn-outline-danger">اجرا</button>
                    </div>
                    <div class="col-xl-2 col-md-3 col-6 d-none d-md-flex filter-content">
                        <select name="published_at" class="sm">
                            <option selected="selected" value="0">همهٔ تاریخ‌ها</option>
                            <option value="202206">ژوئن 2022</option>
                            <option value="202205">می 2022</option>
                            <option value="202203">مارس 2022</option>
                            <option value="202201">ژانویه 2022</option>
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-3 col-6 d-none d-md-flex filter-content">
                        <select name="cat" class="sm">
                            <option value="0">همه دسته‌ها</option>
                            <option class="level-0" value="3">آموزش</option>
                            <option class="level-0" value="14193">برنامه نویسی</option>
                            <option class="level-1" value="14410">&nbsp;&nbsp;&nbsp;ASP.NET</option>
                            <option class="level-1" value="14204">&nbsp;&nbsp;&nbsp;HTML و CSS</option>
                            <option class="level-1" value="14206">&nbsp;&nbsp;&nbsp;PHP</option>
                            <option class="level-1" value="14208">&nbsp;&nbsp;&nbsp;اندروید</option>
                            <option class="level-1" value="14210">&nbsp;&nbsp;&nbsp;پایتون</option>
                            <option class="level-1" value="14397">&nbsp;&nbsp;&nbsp;
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-3 col-sm-6 col-9 d-none d-md-flex filter-content">
                        <select name="seo-filter" class="sm">
                            <option value="" selected="selected">Rank Math</option>
                            <option value="great-seo">امتیاز سئو: خوب</option>
                            <option value="good-seo">امتیاز سئو: قبول</option>
                            <option value="bad-seo">امتیاز سئو: بد</option>
                            <option value="empty-fk">کلمه کلیدی اصلی تنظیم نشده</option>
                            <option value="noindexed">مقالات نمایه نشده</option>
                        </select>
                    </div>
                    <div class="col-xl-1 col-md-3 col-sm-6 col-3 d-none d-md-flex filter-content">
                        <button class="w-100 sm btn-outline-danger">صافی</button>
                    </div>
                </div>
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        <div class="list-row head">
                            <div class="content align-items-center">
                                <input type="checkbox" name="" class="ms-4">
                                <div class="list-col flex-grow-1">
                                    <span class="title">عنوان</span>
                                </div>
                                <div class="list-col sm">
                                    <span class="title">نویسنده</span>
                                </div>
                                <div class="list-col sm">
                                    <span class="title">دسته‌بندی</span>
                                </div>
                                <div class="list-col sm">
                                    <span class="title">وضعیت</span>
                                </div>
                                <div class="list-col xs align-items-center">
                                    <span class="title">نظرات</span>
                                </div>
                                <div class="list-col xs align-items-end ps-2 ms-0">
                                    <span class="title">سئو</span>
                                </div>
                            </div>
                        </div>
                        @for($i = 1; $i <= 10; $i++)
                        @include('app.default.module.cms.post.partials._post-item')
                        @endfor
                    </div>
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        <div class="pagination">
                            <span><?= PERSIAN_NUMBER(rand(100, 300)) . ' مورد' ?></span>
                            <a href="#" class="si-chevrons-right-r"></a>
                            <a href="#" class="si-chevron-right-r"></a>
                            <input type="text" value="<?= PERSIAN_NUMBER(rand(1, 5)) ?>">
                            <span><?= 'از ' . PERSIAN_NUMBER(rand(7, 35)) ?></span>
                            <a href="#" class="si-chevron-left-r"></a>
                            <a href="#" class="si-chevrons-left-r"></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--برگه‌ها-->
            <div class="content tab-content">
                <div class="row row-fix-m align-items-center pb-4">
                    <div class="col-xxl-8">
                        <div class="list-separator sm responsive">
                            <a href="?all">
                                همه
                                <span><?= ' (' . PERSIAN_NUMBER(rand(10000, 100000)) . ')' ?></span>
                            </a>
                            <a class="current" href="?draft">
                                پیش‌نویس
                                <span><?= ' (' . PERSIAN_NUMBER(rand(500, 1000)) . ')' ?></span>
                            </a>
                            <a href="?pending">
                                در انتظار تایید
                                <span><?= ' (' . PERSIAN_NUMBER(rand(500, 1000)) . ')' ?></span>
                            </a>
                            <a href="?published">
                                منتشر‌شده
                                <span><?= ' (' . PERSIAN_NUMBER(rand(500, 1000)) . ')' ?></span>
                            </a>
                            <a href="?archived">
                                آرشیو‌شده
                                <span><?= ' (' . PERSIAN_NUMBER(rand(500, 1000)) . ')' ?></span>
                            </a>
                            <a href="?trash">
                                زباله‌دان
                                <span><?= ' (' . PERSIAN_NUMBER(rand(500, 1000)) . ')' ?></span>
                            </a>
                        </div>
                    </div>
                    <div class="col-xxl-4 d-none d-xxl-flex">
                        <div class="pagination">
                            <span><?=PERSIAN_NUMBER(rand(100,300)).' مورد' ?></span>
                            <a href="#" class="si-chevrons-right-r"></a>
                            <a href="#" class="si-chevron-right-r"></a>
                            <input type="text" value="<?=PERSIAN_NUMBER(rand(1,5)) ?>">
                            <span><?='از '.PERSIAN_NUMBER(rand(7,35)) ?></span>
                            <a href="#" class="si-chevron-left-r"></a>
                            <a href="#" class="si-chevrons-left-r"></a>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-4 col-6">
                        <a href="{{route('cms-post-add')}}" class="btn-success sm w-100">
                            <i class="si-plus-r"></i>
                            افزودن
                        </a>
                    </div>
                    <div class="col-6 d-flex d-md-none me-auto ltr">
                        <button class="btn-circle sm si-filter-2 filter-btn"></button>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-6 col-9 d-none d-md-flex filter-content">
                        <select name="" id="" class="sm">
                            <option value="-1">کارهای دسته‌جمعی</option>
                            <option value="delete">پاک کردن</option>
                        </select>
                    </div>
                    <div class="col-xl-1 col-lg-3 col-sm-6 col-3 d-none d-md-flex filter-content">
                        <button class="w-100 sm btn-outline-danger">اجرا</button>
                    </div>
                    <div class="col-xl-2 col-md-3 col-6 d-none d-md-flex filter-content">
                        <select name="published_at" class="sm">
                            <option selected="selected" value="0">همهٔ تاریخ‌ها</option>
                            <option value="202206">ژوئن 2022</option>
                            <option value="202205">می 2022</option>
                            <option value="202203">مارس 2022</option>
                            <option value="202201">ژانویه 2022</option>
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-3 col-6 d-none d-md-flex filter-content">
                        <select name="cat" class="sm">
                            <option value="0">همه دسته‌ها</option>
                            <option class="level-0" value="3">آموزش</option>
                            <option class="level-0" value="14193">برنامه نویسی</option>
                            <option class="level-1" value="14410">&nbsp;&nbsp;&nbsp;ASP.NET</option>
                            <option class="level-1" value="14204">&nbsp;&nbsp;&nbsp;HTML و CSS</option>
                            <option class="level-1" value="14206">&nbsp;&nbsp;&nbsp;PHP</option>
                            <option class="level-1" value="14208">&nbsp;&nbsp;&nbsp;اندروید</option>
                            <option class="level-1" value="14210">&nbsp;&nbsp;&nbsp;پایتون</option>
                            <option class="level-1" value="14397">&nbsp;&nbsp;&nbsp;
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-3 col-sm-6 col-9 d-none d-md-flex filter-content">
                        <select name="seo-filter" class="sm">
                            <option value="" selected="selected">Rank Math</option>
                            <option value="great-seo">امتیاز سئو: خوب</option>
                            <option value="good-seo">امتیاز سئو: قبول</option>
                            <option value="bad-seo">امتیاز سئو: بد</option>
                            <option value="empty-fk">کلمه کلیدی اصلی تنظیم نشده</option>
                            <option value="noindexed">مقالات نمایه نشده</option>
                        </select>
                    </div>
                    <div class="col-xl-1 col-md-3 col-sm-6 col-3 d-none d-md-flex filter-content">
                        <button class="w-100 sm btn-outline-danger">صافی</button>
                    </div>
                </div>
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        <div class="list-row head">
                            <div class="content align-items-center">
                                <input type="checkbox" name="" class="ms-4">
                                <div class="list-col flex-grow-1">
                                    <span class="title">عنوان</span>
                                </div>
                                <div class="list-col sm">
                                    <span class="title">نویسنده</span>
                                </div>
                                <div class="list-col sm">
                                    <span class="title">دسته‌بندی</span>
                                </div>
                                <div class="list-col sm">
                                    <span class="title">وضعیت</span>
                                </div>
                                <div class="list-col xs align-items-center">
                                    <span class="title">نظرات</span>
                                </div>
                                <div class="list-col xs align-items-end ps-2 ms-0">
                                    <span class="title">سئو</span>
                                </div>
                            </div>
                        </div>
                        @for($i = 1; $i <= 10; $i++)
                            @include('app.default.module.cms.post.partials._post-item')
                        @endfor
                    </div>
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        @include('app.default.components.general.pagination')
                    </div>
                </div>
            </div>
        </section>
    </div>
    @include('app.default.module.cms.post.partials.post-delete-modal')
@endsection
@section('footer')
    @include('app.default/scripts/magic-suggest')
    @include('app.default/scripts/date-picker')
@endsection
