@extends('app.default.layout.base')
@section('title', 'نظرات')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-comment-text"></i>
                    <div class="text">
                        <span class="title">نظرات</span>
                    </div>
                </div>

                <div class="item py-0 me-auto search-box-parent">
                    <div class="input-group sm search-box start">
                        <button class="close-btn btn sm si-cross-r"></button>
                        <input class="sm" type="text" name="" placeholder="جستجو کنید...">
                        <button class="search-btn sm si-search-r"></button>
                    </div>
                </div>
            </div>
            <div class="content">
                <div class="row row-fix-m pb-1 pb-md-4 align-items-center">
                    <div class="col-lg-7 col-10">
                        <div class="list-separator sm responsive">
                            <a href="?all">
                                همه
                                <span><?= ' (' . PERSIAN_NUMBER(rand(100000, 1000000)) . ')' ?></span>
                            </a>
                            <a class="current" href="?mine">
                                مال من
                                <span><?= ' (' . PERSIAN_NUMBER(rand(5000, 100000)) . ')' ?></span>
                            </a>
                            <a href="?pending">
                                در انتظار تایید
                                <span><?= ' (' . PERSIAN_NUMBER(rand(5000, 100000)) . ')' ?></span>
                            </a>
                            <a href="?approved">
                                تاییدشده
                                <span><?= ' (' . PERSIAN_NUMBER(rand(5000, 100000)) . ')' ?></span>
                            </a>
                            <a href="?spam">
                                جفنگ
                                <span><?= ' (' . PERSIAN_NUMBER(rand(5000, 100000)) . ')' ?></span>
                            </a>
                            <a href="?trash">
                                زباله‌دان
                                <span><?= ' (' . PERSIAN_NUMBER(rand(5000, 100000)) . ')' ?></span>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5 me-auto d-none d-lg-flex">
                        @include('app.default.components.general.mini-pagination')
                    </div>
                    <div class="col-2 d-flex d-lg-none me-auto ltr">
                        <button class="btn-circle sm si-filter-2 filter-btn"></button>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-4 col-9 d-none d-lg-flex filter-content">
                        <select name="" id="" class="sm">
                            <option value="-1">کارهای دسته‌جمعی</option>
                            <option value="delete">پاک کردن</option>
                        </select>
                    </div>
                    <div class="col-xl-1 col-sm-2 col-3 d-none d-lg-flex filter-content">
                        <button class="w-100 sm btn-outline-danger">اجرا</button>
                    </div>
                </div>
                <div class="list-row head">
                    <div class="content align-items-center">
                        <input type="checkbox" name="" class="ms-4">

                        <i class="avatar lg icon si-comment-text op-0 d-none d-sm-flex"></i>
                        <div class="list-col md">
                            <span class="title">نویسنده</span>
                        </div>
                        <div class="list-col flex-grow-1">
                            <span class="title">دیدگاه</span>
                        </div>
                    </div>
                </div>
                @for($i = 1; $i <= 10; $i++)
                        <?php rand(1,100) % 2 == 0 ? $pending = 1 : $pending = 0 ?>
                    <div class="list-row type-text comment approved hover-action <?=$pending == 1 ? 'bg-warning-5' : '' ?>">
                        <div class="content flex-wrap">
                                <?=$pending == 1 ? '<span class="status bg-warning"></span>' : '' ?>
                            <input type="checkbox" name="" class="ms-3 ms-sm-4">
                            <img class="avatar lg position-sm-absolute start-pos-8" src="<?= app_asset_url('img/demo/avatar').'/'.FAKER('avatar') ?>" title="<?= rand(100,200).'.'.rand(40,90).'.'.rand(100,200).'.'.rand(100,200)?>">
                            <div class="list-col md">
                                <span class="title"><?= FAKER('full_name') ?> <small class="microtitle pe-1"><?= '('.FAKER('date').')' ?></small></span>
                                <a href="#" class="subtitle text-primary-dark"><?= FAKER('email') ?></a>
                            </div>
                            <div class="list-col flex-grow-1 pe-4 me-2 pe-sm-0 me-sm-0">
                                <a href="#" class="subtitle text-primary-dark truncate d-block"><i class="si-chart-bar text-primary-dark ps-2 top-pos-3 position-relative"></i><?= FAKER('article') ?></a>
                                <p class="subtitle"><?= FAKER('comment') ?></p>
                                <div class="options ha-show">
                                    <a class="text-warning-dark" href="#">نپذیرفتن</a>
                                    <a href="#">پاسخ</a>
                                    <a href="#">ویرایش</a>
                                    <a class="text-danger-dark" href="#">جفنگ</a>
                                    <a class="text-danger-dark" href="#">زباله‌دان</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endfor
                <div class="row row-fix-m pt-4">
                    <div class="col-lg-3 col-md-4 col-8">
                        <select name="" id="" class="sm">
                            <option value="-1">کارهای دسته‌جمعی</option>
                            <option value="delete">پاک کردن</option>
                        </select>
                    </div>
                    <div class="col-lg-1 col-md-2 col-4">
                        <button class="w-100 sm btn-outline-danger">اجرا</button>
                    </div>
                    <div class="col-lg-8 col-md-6">
                        @include('app.default.components.general.pagination')
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('app.default/scripts/magic-suggest')
    @include('app.default/scripts/date-picker')
@endsection
