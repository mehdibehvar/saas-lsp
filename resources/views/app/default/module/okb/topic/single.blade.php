@extends('app.default.layout.base')
@section('title', 'پشتیبانی | '.FAKER('question'))
@section('content')
    <div class="dash-content p-stable">
        <section class="parent pb-5">
            <div class="row d-lg-none">
                <div class="col-12 d-inline-flex justify-content-between">
                    <a href="#form" class="btn-primary">
                        ارسال پاسخ جدید
                        <i class="si-arrow-corner-ccw-lb-r"></i>
                    </a>
                    <button class="drawer-section-btn" style="border-color: white">
                        سایدبار
                        <i class="si-menu-r"></i>
                    </button>
                </div>
            </div>
            @relativeInclude('partials._single-replay')
            @relativeInclude('partials._single-timeline')
            <div class="line-separator transparent pe-md-5 me-lg-4 me-md-2" id="form">
                ارسال پاسخ جدید
            </div>
            @relativeInclude('partials._single-form-add-replay')
        </section>
        @relativeInclude('partials._single-sticky-section')
    </div>
    <div class="d-none">
        <div class="toast-bottom-left active tooltip-parent">
            <i class="si-check-circle-r"></i>
            با موفقیت در سون‌لرن لاگین شدی ...
            <div class="tooltip-top-left danger">سون‌لرن</div>
        </div>
        <div class="toast-bottom-right success active tooltip-parent">
            <i class="si-check-circle-r"></i>
            عملیات موفقیت آمیز بود
            <div class="tooltip-top-right">سون‌لرن</div>
        </div>
        <div class="toast-bottom danger active tooltip-parent">
            <i class="si-info-r"></i>
            عملیات موفقیت آمیز نبود
            <div class="tooltip-top success">سون‌لرن</div>
        </div>
        <div class="toast-top-left active tooltip-parent">
            <i class="si-check-circle-r"></i>
            با موفقیت در سون‌لرن لاگین شدی ...
            <div class="tooltip-bottom-left success">سون‌لرن</div>
        </div>
        <div class="toast-top-right lg success active tooltip-parent">
            <i class="si-check-circle-r"></i>
            عملیات موفقیت آمیز بود
            <div class="tooltip-bottom-right">سون‌لرن</div>
        </div>
        <div class="toast-top danger active tooltip-parent">
            <i class="si-info-r"></i>
            عملیات موفقیت آمیز نبود
            <div class="tooltip-bottom">و اینکه اگه بخوام بوردر دقیقا به طور متقارن ضخامتش بیشتر بشه ینی دقیقا وسط بوردر بیفته رو مرز باکس</div>
        </div>
    </div>
@endsection
@section('footer')
    @include('AppScript::editorjs')
@endsection
