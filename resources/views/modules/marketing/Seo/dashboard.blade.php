@extends('layouts.base')
@section('title', 'تنظیمات سئو')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['تنظیمات سئو', 'مارکتینگ'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="{{ route('marketing.seo.dashboard') }}"
                   class="item @if(request()->url() == route('marketing.seo.dashboard')) active @endif">
                    <i class="icon si-google"></i>
                    <div class="text">
                        <span class="title">داشبورد</span>
                    </div>
                </a>
                <a href="{{ route('marketing.seo.cache.setting') }}"
                   class="item @if(request()->url() == route('marketing.seo.cache.setting')) active @endif">
                    <i class="icon si-rocket"></i>
                    <div class="text">
                        <span class="title">تنظیمات کش</span>
                    </div>
                </a>
                <a href="{{ route('marketing.seo.static.cache.setting') }}"
                   class="item @if(request()->url() == route('marketing.seo.static.cache.setting')) active @endif">
                    <i class="icon si-rocket-2"></i>
                    <div class="text">
                        <span class="title">تنظیمات استاتیک کش</span>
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

