@extends('layouts.base')
@section('title', 'دوره‌های من')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('me.enrollment.list') => 'دوره‌های من','دوره'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable section-enrollment-screen position-relative">
        @if(isset($chapter))
            <section class="gap-0" data-jsc="tabs">
                <div class="header p-0 card-info" id="header">
                    <div class="item tab active">
                        <span class="title">ویدیو</span>
                    </div>
                    <div class="item tab">
                        <span class="title">سوالات</span>
                    </div>
                    <div class="item tab ms-auto">
                        <span class="title">نظرات</span>
                    </div>
                    <div class="tab p-0 ps-2 d-flex d-xl-none">
                        <button class="btn-circle sm si-menu-r" onclick="toggleClass(this, '.section-chapters', 'show')"></button>
                    </div>
                </div>
                @relativeInclude('partials.tab-video.index')
                @relativeInclude('partials.tab-topic.index')
                @relativeInclude('partials.tab-review.index')
            </section>
            @relativeInclude('partials.sidebar.index')
        @elseif(sizeof($chapters) > 0)
        <section>
            <div class="screen-alert">
                <i class="si-alert-circle-r icon"></i>
                <p class="text">{{ 'برای دوره '.$enrollment->product->title.' محتوا یافت نشد' }}</p>
            </div>        </section>
        @relativeInclude('partials.sidebar.index')
        @else
            <section>
                <div class="screen-alert">
                    <i class="si-alert-circle-r icon"></i>
                    <p class="text">{{ 'برای دوره '.$enrollment->product->title.' محتوا یافت نشد' }}</p>
                </div>        </section>
        @endif
    </div>
@endsection
@section('footer')
    @include('Script::ckeditor-mini')
@endsection
