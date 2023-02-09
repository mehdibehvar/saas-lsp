@extends('app.default.layout.base')
@section('title', 'مدیریت ماژول'))
@section('content')
    <div class="dash-content p-stable">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                <a class="item active">
                    <i class="icon si-chart-column"></i>
                    <div class="text">
                        <span class="title">اکشن لاگ</span>
                    </div>
                </a>
                <a class="item">
                    <i class="icon si-activity"></i>
                    <div class="text">
                        <span class="title">منابع سرور</span>
                    </div>
                </a>
                <a class="item">
                    <i class="icon si-arrow-bottom-circle"></i>
                    <div class="text">
                        <span class="title">آیپی و درخواست ها</span>
                    </div>
                </a>
            </div>
            <div class="content tab-content padding active">
            </div>
            <div class="content tab-content padding">
            </div>
            <div class="content tab-content padding">
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::date-picker')
    @include('AppScript::magic-suggest')
@endsection

