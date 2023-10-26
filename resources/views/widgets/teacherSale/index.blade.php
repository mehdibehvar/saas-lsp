@extends('layouts.base')
@section('title', 'teacher-sale-details')
@section('header')
@endsection
@section('content')
<div class="dash-content p-stable">
    <section class="parent">
        <div class="header row d-flex justify-content-between py-4 ">
            <div class="col-lg-3 col-sm-2 col-4 d-md-flex filter-content ">
                <select class="sm" data-placeholder="دوره">
                    <option value="php">php</option>
                    <option value="javascript">javascript</option>
                    <option value="audio">paython</option>
                    <option value="video">laravel</option>
                </select>
            </div>
            <form class="col-lg-4  col-3 search-box-parent sm" method="get">
                <div class="input-group sm search-box start">
                    <button class="close-btn btn sm si-cross-r"></button>
                    <input class="sm" type="text" name="s" placeholder="جستجو کنید..." value="">
                    <button class="search-btn sm si-search-r"></button>
                </div>
            </form>
        </div>
        <div class="content  padding-x">
            <div class="card-info grid row row-fix mb-4">
                <div class="col-xl-3 col-6">
                    <div class="item sm bg-primary-10  active" style="--color-active: var(--primary)">
                        <i class="icon  si-dollar-circle-r md"></i>
                        <div class="text">
                            <span class="title">{{to_persian(rand(100,300))}} سند فروش</span>
                            <div class="subtitle">
                                <span>برای {{to_persian(rand(1,10))}} دوره</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-6">
                    <div class="item bg-success-10 sm active" style="--color-active: var(--success)">
                        <i class="icon si-comments-2-r md"></i>
                        <div class="text">
                            <span class="title">{{to_persian(rand(1,300))}} پاسخ</span>
                            <div class="subtitle">
                                <span>برای {{to_persian(rand(1,150))}} تاپیک</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-6">
                    <div class="item bg-warning-10 sm active" style="--color-active: var(--warning)">
                        <i class="icon si-alert-octagon-r md"></i>
                        <div class="text">
                            <span class="title">{{to_persian(rand(1,100))}} انصرافی</span>
                            <div class="subtitle">
                                <span>(نرخ {{to_persian(rand(1,100))}}%)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-6">
                    <div class="item bg-danger-10 sm active" style="--color-active: var(--danger)">
                        <i class="icon si-user-arrow-bottom-r md"></i>
                        <div class="text truncate">
                            <span class="title">{{to_persian(rand(1,100))}} میلیون تومان درامد </span>
                            <div class="subtitle">
                                <span>{{to_persian(rand(1,100))}} میلیون تومان قابل برداشت</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="list-row sm grid">
                <div class="content">
                    <div class="scrollable">
                        <i class="icon si-alert-circle-r lg text-primary ms-1"></i>
                        <span class="title md">درامد قابل برداشت شما در هفته اول هر
                            ماه
                            واریز میگردد </span>
                    </div>
                </div>
            </div>
            <div class="list-row sm grid">
                <div class="content">
                    <div class="scrollable">

                        <img class="avatar lg d-none d-sm-inline" title="MGazori" src="https://www.gravatar.com/avatar/40bbde0e1bf5643f1d7a5c73031eeaa5.jpg?s=80&amp;d=mp&amp;r=g">

                        <div class="list-col md">
                            <span class="title md">مهرداد اکبری</span>
                            <small class="subtitle">
                                <span>دوره متخصص PHP </span>
                            </small>
                        </div>
                        <div class="separator"></div>

                        <div class="list-col">
                            <span class="title md">{{to_persian(rand(400,800))}} هزار تومان</span>
                        </div>

                    </div>


                    <div class="list-col">
                        <span class="subtitle">{{Faker('date')}}</span>

                        <span class="subtitle"> {{to_persian('12:40')}}</span>

                    </div>
                    <span class="subtitle d-none d-lg-flex">
                        <i class="si-alert-circle fs-24 py-2 py-md-0 sm" style="color: var(--warning);"></i>
                    </span>
                </div>
            </div>


            <div class="list-row sm grid">
                <div class="content">
                    <div class="scrollable">
                        <i class="icon si-dollar-circle-r text-success lg ms-1"></i>
                        <div class="list-col md">
                            <span class="title md">واریز درامد</span>
                        </div>
                        <div class="separator"></div>
                        <div class="list-col">
                            <span class="title md"> {{to_persian(rand(400,800))}} هزار تومان</span>
                        </div>
                    </div>
                    <div class="list-col">
                        <span class="subtitle">{{Faker('date')}}</span>

                        <span class="subtitle"> {{to_persian('12:40')}} </span>

                    </div>
                    <span class="subtitle d-none d-lg-flex">
                        <i class="si-alert-circle fs-24 py-2 py-md-0 sm" style="color: var(--warning);"></i>
                    </span>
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
