@extends('layouts.base')
@section('title', 'مدیریت ماژول')
@section('breadcrumb')
@component('Component::breadcrumbs')
@slot('items',['مانیتورینگ'])
@endcomponent
@endsection

@section('content')
    <div class="dash-content p-stable">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                <a class="item active">
                    <i class="icon si-activity"></i>
                    <div class="text">
                        <span class="title">تلسکوپ</span>
                    </div>
                </a>
                <a class="item">
                    <i class="icon si-gear-2"></i>
                    <div class="text">
                        <span class="title">تنظیمات</span>
                    </div>
                </a>
                <div class="mx-4 me-auto">
                    @if(config('telescope.enabled'))
                        <a href="{{ safe_route('telescope') }}" class="btn btn-secondary sm" target="_blank">Go To
                            Telescope</a>
                    @endif
                </div>
            </div>
            <div class="content tab-content padding active">
                @if(config('telescope.enabled'))
                    <iframe src="{{ safe_route('telescope') }}" loading="lazy" style="height:80vh;width:100%;"
                            title="telescope"></iframe>
                @else
                    <div class="bg-warning text-center padding text-white fw-600 rounded">تلسکوپ غیرفعال است - برای دیدن
                        این بخش
                        ابتدا
                        تلسکوپ را از تنظیمات فعال نمایید.
                    </div>
                @endif
            </div>
            <div class="content tab-content padding">
                @include('components._settings-render',[
                    'settings' => $telescopeSetting,
                    'module' => $module
                ])
            </div>
            <div class="content tab-content padding">
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::date-picker')
@endsection

