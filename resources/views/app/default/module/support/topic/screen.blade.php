@extends('app.default.layout.base')
@section('title', 'پشتیبانی | '.$topic->title)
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
    <style>
        .upload-progress {
            width: 100%;
            position: absolute;
            height: 46px;
            background-color: #fff;
        }

        .upload-progress .progress-percent {
            position: absolute;
            width: 100%;
            height: 46px;
            text-align: center;
            line-height: 46px;
            z-index: 9;
        }

        .upload-progress .progress {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 46px;
        }

    </style>
@endsection
@section('modals')
    @include('AppComponent::action-modal')
@endsection
@section('footer')
    @include('AppScript::quill-editor-multiple')
    <script src="{{ app_asset_url('js/jss.js') }}"></script>
@endsection
