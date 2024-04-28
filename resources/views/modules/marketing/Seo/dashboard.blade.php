@extends('layouts.base')
@section('title', 'تنظیمات سئو')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['مدیریت سئو'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="{{ safe_route('marketing.seo.dashboard') }}"
                   class="item @if(request()->url() == safe_route('marketing.seo.dashboard')) active @endif">
                    <i class="icon si-google"></i>
                    <div class="text">
                        <span class="title">داشبورد</span>
                    </div>
                </a>
                <a href="{{ safe_route('marketing.seo.general') }}"
                   class="item @if(request()->url() == safe_route('marketing.seo.general')) active @endif">
                    <i class="icon si-gear"></i>
                    <div class="text">
                        <span class="title">عمومی</span>
                    </div>
                </a>
                <a href="{{ safe_route('marketing.seo.cache.setting') }}"
                   class="item @if(request()->url() == safe_route('marketing.seo.cache.setting')) active @endif">
                    <i class="icon si-rocket"></i>
                    <div class="text">
                        <span class="title">Api Cache</span>
                    </div>
                </a>
                <a href="{{ safe_route('marketing.seo.static.cache.setting') }}"
                   class="item @if(request()->url() == safe_route('marketing.seo.static.cache.setting')) active @endif">
                    <i class="icon si-rocket-2"></i>
                    <div class="text">
                        <span class="title">Static Cache</span>
                    </div>
                </a>
                <a href="{{ safe_route('marketing.seo.robots-txt') }}"
                   class="item @if(request()->url() == safe_route('marketing.seo.robots-txt')) active @endif">
                    <i class="icon si-flag-2"></i>
                    <div class="text">
                        <span class="title">Robot.Txt</span>
                    </div>
                </a>
                <a href="{{ safe_route('marketing.seo.monitor-404') }}"
                   class="item @if(request()->url() == safe_route('marketing.seo.monitor-404')) active @endif">
                    <i class="icon si-bug"></i>
                    <div class="text">
                        <span class="title">404</span>
                    </div>
                </a>
            </div>
            <div class="content padding tab-content active">
                @yield('tab-content', '')
            </div>
        </section>
    </div>
@endsection

@section('footer')
    @include('Script::date-picker')
@endsection

