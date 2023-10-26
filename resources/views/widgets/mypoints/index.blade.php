@extends('layouts.base')
@section('title', 'teacher-sale-details')
@section('header')
@endsection
@section('content')
<div class="dash-content p-stable">
    <section class="parent">
        <div class="header row py-4">
            <div class="col-lg-2 col-sm-2 col-2 d-md-flex filter-content">
                <select class="sm" data-placeholder="نوع امتیاز">
                    <option value="ip">ip</option>
                    <option value="xp">xp</option>
                    <option value="pp">pp</option>
                    <option value="lp">lp</option>
                </select>
            </div>
            <div class="col-lg-2 col-sm-2 col-2 d-md-flex filter-content">
                <select class="sm" data-placeholder="محصول">
                    <option value="ip">php</option>
                    <option value="xp">java</option>
                    <option value="pp">Go</option>
                    <option value="lp">javascript</option>
                </select>
            </div>

            <form class="col-xl-3 col-lg-3 col-sm-1 col-2 text-start search-box-parent sm" action="http://panel.mg/shop/product/list" method="get">
                <div class="input-group sm search-box ">
                    <button class="close-btn btn sm si-cross-r"></button>
                    <input class="sm" type="text" name="s" placeholder="جستجو کنید..." value="">
                    <button class="search-btn sm si-search-r"></button>
                </div>
            </form>
        </div>
        <div class="content padding-x">
            <div class="card-info grid row row-fix mb-4   align-items-stretch ">
                <div class="col-xl-3 col-6">
                    <div class="item bg-primary-10 md justify-content-center active gap-1" style="--color-active: var(--primary)">
                        <i class="icon si-dollar-circle md"></i>
                        <span class="title">{{to_persian(rand(200,800))}}</span>
                        <div class="overlay">
                            تعداد سکه هایی که دریافت کرده اید
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-6">
                    <div class="item bg-warning-10 md justify-content-center active gap-1" style="--color-active: var(--warning)">
                        <i class="icon icon si-comment-2-text md"></i>
                        <span class="title">{{to_persian(rand(100,300))}}</span>
                        <div class="overlay">
                            میزان تعامل شما در ... </div>
                    </div>
                </div>
                <div class="col-xl-3 col-6">
                    <div class="item bg-success-10 md justify-content-center active gap-1" style="--color-active: var(--success)">
                        <i class="icon si-progress md"></i>
                        <span class="title">{{to_persian(rand(200,800))}}</span>
                        <div class="overlay">
                            میزان پیشرفت شما در </div>
                    </div>
                </div>
                <div class="col-xl-3 col-6">
                    <div class="item md bg-danger-10 justify-content-center active gap-1" style="--color-active: var(--danger)">
                        <i class="icon si-heart md"></i>
                        <span class="title">{{to_persian(rand(100,500))}}</span>
                        <div class="overlay">
                            تعداد لایک های شما
                        </div>
                    </div>
                </div>

            </div>


                <div class="list-row sm grid">
                    <div class="content">
                        <div class="scrollable">
                            <i class="icon si-comment-2-text-r text-success sm ms-1"></i>

                            <div class="list-col full">
                                <span class="title md">ارسال پاسخ برای تاپیک فلان</span>
                            </div>
                        </div>
                        <div class="separator"></div>
                        <div class="list-col">
                            <span class="subtitle">{{Faker('date')}}</span>
                            <span class="subtitle"> {{to_persian('12:40')}} </span>
                        </div>
                        <div class="list-col ltr md-fit">
                            <span class="badge-success-light w-md-100 w-fit">
                                <span class="d-none d-md-inline">{{to_persian(rand(1,50))}}</span>
                                <i class="py-2 py-md-0">xp</i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="list-row sm grid">
                    <div class="content">
                        <div class="scrollable">
                            <i class="icon  si-heart-r text-danger sm ms-1"></i>

                            <div class="list-col full">
                                <span class="title md">لقمان اوند پاسخ شما را لایک کرد</span>
                            </div>
                        </div>
                        <div class="separator"></div>
                        <div class="list-col">
                            <span class="subtitle">{{Faker('date')}}</span>
                            <span class="subtitle"> {{to_persian('12:40')}} </span>
                        </div>
                        <div class="list-col ltr md-fit">
                            <span class="badge-danger-light w-md-100 w-fit">
                                <span class="d-none d-md-inline">{{to_persian(rand(1,50))}}</span>
                                <i class="py-2 py-md-0">xp</i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="list-row sm grid">
                    <div class="content">
                        <div class="scrollable">
                            <i class="icon si-check-circle-r text-success sm ms-1"></i>

                            <div class="list-col full">
                                <span class="title md">حل کردن تاپیک فلان</span>
                            </div>
                        </div>
                        <div class="separator"></div>
                        <div class="list-col">
                            <span class="subtitle">{{Faker('date')}}</span>
                            <span class="subtitle"> {{to_persian('12:40')}} </span>
                        </div>
                        <div class="list-col ltr md-fit">
                            <span class="badge-success-light w-md-100 w-fit">
                                <span class="d-none d-md-inline">{{to_persian(rand(1,50))}}</span>
                                <i class="py-2 py-md-0">xp</i>
                            </span>
                        </div>
                    </div>
                </div>

        </div>

    </section>
</div>
@endsection
@section('footer')
@include('Script::date-picker')
@include('Script::apexcharts')

@endsection
