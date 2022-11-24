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

                @include('app.default.components.general.search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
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
                        @include('app.default.module.cms.comment.partials._comment-item')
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
    @include('app.default.scripts.magic-suggest')
@endsection
