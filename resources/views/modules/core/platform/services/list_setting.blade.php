@extends('layouts.base')
@section('title', 'تنظیمات سرویس‌ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['تنظیمات سرویس ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable" id="app">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                <div class="tab item active">
                    <i class="icon si-comment-text"></i>
                    <div class="text">
                        <span class="title">پیامک</span>
                    </div>
                </div>
                <div class="tab item">
                    <i class="icon si-email"></i>
                    <div class="text">
                        <span class="title">ایمیل</span>
                    </div>
                </div>
                <div class="tab item">
                    <i class="icon si-megaphone"></i>
                    <div class="text">
                        <span class="title">اطلاعیه ها</span>
                    </div>
                </div>
                <div class="tab item">
                    <i class="icon si-google"></i>
                    <div class="text">
                        <span class="title">گوگل ریکپچا</span>
                    </div>
                </div>
                <div class="tab item">
                    <i class="icon si-video-library"></i>
                    <div class="text">
                        <span class="title">استریم ویدیو</span>
                    </div>
                </div>
                <div class="tab item">
                    <i class="icon si-cut"></i>
                    <div class="text">
                        <span class="title">لینک شورتنر</span>
                    </div>
                </div>
                <div class="tab item">
                    <i class="icon si-bug"></i>
                    <div class="text">
                        <span class="title">سنتری</span>
                    </div>
                </div>
                <div class="tab item">
                    <i class="icon si-elements-2"></i>
                    <div class="text">
                        <span class="title">کلاینت‌ها</span>
                    </div>
                </div>
            </div>
            <div class="content padding tab-content active">
                @include('components._settings-render', [
                    'module' => $module,
                    'settings' => $smsSettings
                ])
            </div>
            <div class="content padding tab-content">
                @include('components._settings-render', [
                    'module' => $module,
                    'settings' => $mailSettings
                ])
            </div>
            <div class="content padding tab-content">
                @include('components._settings-render', [
                    'module' => $module,
                    'settings' => $notificationSettings
                ])
            </div>
            <div class="content padding tab-content">
                @include('components._settings-render', [
                    'module' => $module,
                    'settings' => $googleRecaptchaV3Setting
                ])
            </div>
            <div class="content padding tab-content">
                @include('components._settings-render', [
                    'module' => $module,
                    'settings' => $videoStreamingSettings
                ])
            </div>
            <div class="content padding tab-content">
                @include('components._settings-render', [
                    'module' => $module,
                    'settings' => $linkShortenerSettings
                ])
            </div>
            <div class="content padding tab-content">
                @include('components._settings-render', [
                    'module' => $module,
                    'settings' => $sentrySettings
                ])
            </div>
            <div class="content padding tab-content">
                @include('components._settings-render', [
                    'module' => $module,
                    'settings' => $clientSettings
                ])
            </div>
        </section>
    </div>
@endsection

@section('footer')
    @include('Script::date-picker')
@endsection

