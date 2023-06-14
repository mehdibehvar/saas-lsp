@extends('layouts.base')
@section('title', 'دوره‌های من')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('me.enrollment.list') => 'دوره‌های من','دوره'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content section-enrollment-screen">
        <section class="gap-0" data-jsc="tabs">
            <div class="header p-0 card-info sticky-top bg-white" id="header">
                <div class="item tab active">
                    <i class="icon si-play d-flex d-md-none"></i>
                    <div class="text">
                        <span class="title">ویدیو</span>
                    </div>
                </div>
                <div class="item tab">
                    <i class="icon si-question d-flex d-md-none"></i>
                    <div class="text">
                        <span class="title">سوالات</span>
                    </div>
                </div>
                <div class="item tab ms-auto">
                    <i class="icon si-comment-text d-flex d-md-none"></i>
                    <div class="text">
                        <span class="title">نظرات</span>
                    </div>
                </div>
            </div>
            @relativeInclude('partials.tab-video.index')
            @relativeInclude('partials.tab-topic.index')
            @relativeInclude('partials.tab-review.index')
        </section>
        @relativeInclude('partials.sidebar.index')
    </div>
@endsection
@section('footer')
    @include('Script::ckeditor-mini')
@endsection
