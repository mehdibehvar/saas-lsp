@extends('app.default.layout.base')
@section('title', 'تقویم کاری')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 text-start','input_class' => ''])
                <div class="col-xl-2 col-lg-3 col-md-2 col-sm-3 col-6">
                    <a href="/" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>
                        افزودن <span class="d-none d-lg-inline-flex">مسیر شغلی</span>
                    </a>
                </div>
                <div class="col-4 d-flex d-md-none me-auto ltr">
                    <button class="btn-circle sm si-filter-2 filter-btn"></button>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 me-auto d-none d-md-flex filter-content">
                    <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 d-none d-md-flex filter-content">
                    <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 d-none d-md-flex filter-content">
                    <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                </div>
            </div>
            <div class="content">
                @for($i=1;$i<=9;$i++)
                    @relativeInclude('partials._work-calendar-item')
                @endfor
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @relativeInclude('partials._modal-add-work-calendar')
@endsection
@section('footer')
    @include('AppScript::quill-editor-multiple')
    @include('AppScript::date-picker')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-header').magicSuggest({
            placeholder: 'تایپ کنید...',
            cls: 'select-js w-100 sm'
        });
    </script>
@endsection
