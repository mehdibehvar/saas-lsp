@extends('app.default.layout.base')
@section('title', 'ویرایش فایل '.$attachment->title)
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', [route('core.file.manager.list') => 'فایل منیجر', 'ویرایش فایل '.$attachment->title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-chart-bar"></i>
                    <div class="text">
                        <span class="title">ویرایش فایل</span>
                    </div>
                </div>
                <div class="item py-0 me-auto search-box-parent sm">
                    <a class="btn btn-outline-secondary py-0 px-3 fs-14" href="{{ route('core.file.manager.list') }}">بازگشت</a>
                </div>
            </div>
            <div class="content tab-content active">
                <p class="ltr fs-13 text-primary mb-3 px-4">
                    <a target="_blank" href="{{ Storage::url($attachment->url) }}">دانلود فایل کنونی</a>
                </p>
                @relativeInclude('partials._form-add-file')
            </div>
        </section>
    </div>
@endsection
