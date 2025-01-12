@extends('layouts.base')
@section('title', 'دوره‌های من')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['دوره‌های من'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section data-jsc="tabs">
            <div class="header card-info p-0">
                <a class="item active">
                    <i class="icon si-play-circle"></i>
                    <span class="title">دوره های من</span>
                </a>
            </div>
            <div class="content tab-content active">
                <div class="row row-fix-m">
                    @foreach($enrollments as $enrollment)
                        <div class="col-xl-4 col-sm-6">
                            @include('modules._partials._enrollment-item-with-thumbnail')
                        </div>
                    @endforeach
                </div>

                @if(!is_null($freeProductsForCurrentUser) && !$freeProductsForCurrentUser->isEmpty())
                    <div class="row row-fix-m mt-5">
                        <span class="title">دوره های رایگان آماده ثبت نام</span>

                        @foreach($freeProductsForCurrentUser as $product)
                            @relativeInclude('partials._free-enrollment-by-position-item')
                        @endforeach
                    </div>
                @endif
            </div>
{{--            <div class="padding tab-content">--}}
{{--                <div class="row align-items-stretch">--}}
{{--                    <div class="col-12">--}}
{{--                <span class="t-title mb-4">--}}
{{--                    <i class="si-alert-circle"></i>--}}
{{--                    دوره‌های زیر بصورت رایگان برای نقش کاربری شما قابل ثبت‌نام است.--}}
{{--                </span>--}}
{{--                    </div>--}}
{{--                    <div class="col-xl-4 col-sm-6">--}}
{{--                        <div class="card-enrollment success" style="--theme: #464989">--}}
{{--                            <div class="header">--}}
{{--                                <div class="icon">--}}
{{--                                    <img src="https://up.7learn.com/dev/s/2023/07/php(2)-15Ye.svg" alt="الگوهای طراحی حرفه ای - PHP">--}}
{{--                                </div>--}}
{{--                                <div class="text">--}}
{{--                                    <span class="title">الگوهای طراحی حرفه ای - PHP</span>--}}
{{--                                    <small class="subtitle">لقمان آوند</small>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div>--}}
{{--                                <span class="t-title">ارزش دوره: ۲ میلیون تومان</span>--}}
{{--                            </div>--}}
{{--                            <div class="footer">--}}
{{--                                <button href="#" class="btn-success w-100">--}}
{{--                                    <i class="si-gift-r"></i>--}}
{{--                                    ثبت نام رایگان--}}
{{--                                </button>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
        </section>
    </div>
@endsection
@section('footer')
@endsection
