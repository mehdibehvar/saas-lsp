@extends('layouts.base')
@section('title', 'پشتیبانی | '.$topic->title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('support.topic.list')=>'تاپیک‌های پشتیبانی','پشتیبانی | '.$topic->title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section class="parent pb-5">
            <div class="row d-lg-none">
                <div class="col-12 d-inline-flex justify-content-between">
                    <a href="#form" class="btn-primary">
                        ارسال پاسخ
                        <i class="si-arrow-corner-ccw-lb-r"></i>
                    </a>
                    <button class="drawer-section-btn" style="border-color: white">
                        سایدبار
                        <i class="si-menu-r"></i>
                    </button>
                </div>
            </div>
            @relativeInclude('partials._single-replay')
            @foreach($topic->replies as $reply)
                @relativeInclude('partials._single-timeline')
            @endforeach
            <div class="line-separator transparent pe-md-5 me-lg-4 me-md-2" id="form">
                ارسال پاسخ جدید
            </div>
            @relativeInclude('partials._single-form-add-replay')
        </section>
        @relativeInclude('partials._single-sticky-section')
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection
@section('footer')
    @include('Script::ckeditor-mini')
    <script src="{{ asset('js/jss.js') }}"></script>
@endsection
