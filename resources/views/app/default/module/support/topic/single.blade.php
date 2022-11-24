@extends('app.default.layout.base')
@section('title', 'پشتیبانی | '.FAKER('question'))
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
            @include('app.default.module.support.topic.partials._single-replay')
            @include('app.default.module.support.topic.partials._single-timeline')
            <div class="line-separator transparent pe-md-5 me-lg-4 me-md-2" id="form">
                ارسال پاسخ جدید
            </div>
            @include('app.default.module.support.topic.partials._single-form-add-replay')
        </section>
        @include('app.default.module.support.topic.partials._single-sticky-section')
    </div>
@endsection
@section('footer')
    @include('app.default.scripts.quill-editor-multiple')
@endsection
