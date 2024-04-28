@extends('layouts.base')
@section('title', 'تنظیمات ماژول پشتیبانی')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['تنظیمات ماژول پشتیبانی'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                <div class="item cursor-pointer active">
                    <i class="icon si-gear-2-r"></i>
                    <span class="title">تنظیمات کلی</span>
                </div>
                <div class="item cursor-pointer ">
                    <i class="icon si-megaphone-r"></i>
                    <span class="title">تنظیمات اطلاع رسانی</span>
                </div>
            </div>

            <div class="tab-content padding active">
                @include('modules.core.platform.setting.partials._setting-form')
            </div>
            <div class="tab-content padding">
                <form class="ajax-form" method="post" action="{{ safe_route('platform.setting.update') }}"
                      data-jsc="ajax-form" data-after-success="refresh">
                    @csrf
                    <input type="hidden" name="module" value="{{ $module }}">

                    @relativeInclude('setting-partials._new-topic')
                    @relativeInclude('setting-partials._new-reply-by-owner')
                    @relativeInclude('setting-partials._new-reply-by-other')
                    @relativeInclude('setting-partials._reminder')

                    <div class="col-12">
                        <button type="submit" class="btn-primary px-5">ذخیره</button>
                    </div>

                </form>
            </div>
        </section>
    </div>
@endsection
