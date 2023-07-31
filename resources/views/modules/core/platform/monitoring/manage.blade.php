@extends('layouts.base')
@section('title', 'مدیریت ماژول')
@section('content')
    <div class="dash-content p-stable">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                <a class="item active">
                    <i class="icon si-gear-2"></i>
                    <div class="text">
                        <span class="title">تنظیمات</span>
                    </div>
                </a>
                <a class="item">
                    <i class="icon si-activity"></i>
                    <div class="text">
                        <span class="title">تلسکوپ</span>
                    </div>
                </a>
            </div>
            <div class="content tab-content padding active">
                @include('components._settings_render',[
                    'settings' => $telescopeSetting,
                    'module' => $module
                ])
            </div>
            <div class="content tab-content padding">
                @if(config('telescope.enabled'))
                    <div class="row mb-4 flex-row-reverse">
                        <a href="{{ route('telescope') }}" class="btn btn-primary" target="_blank">Telescope</a>
                    </div>
                    <iframe src="{{ route('telescope') }}" style="height:70vh;width:100%;" title="telescope"></iframe>
                @else
                    <div class="bg-warning text-center padding text-white fw-600 rounded">تلسکوپ غیرفعال است - برای دیدن
                        این بخش
                        ابتدا
                        تلسکوپ را از تنظیمات فعال نمایید.
                    </div>
                @endif
            </div>
            <div class="content tab-content padding">
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::date-picker')
@endsection

