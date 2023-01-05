@extends('app.default.layout.base')
@section('title', 'پشتیبانی')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2','input_class' => ''])
                <div class="col-10 ltr d-flex d-sm-none">
                    <button class="btn-circle sm si-filter-2 filter-btn"></button>
                </div>
                <div class="col-xl-2 col-md-3 col-sm-4 d-none d-sm-inline filter-content">
                    <a href="{{ route('okb.topic.add') }}" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>
                        افزودن تاپیک
                    </a>
                </div>
                <div class="col-lg-5 col-sm-6 ltr d-none d-sm-inline filter-content me-auto">
                    <a href="" class="btn-circle m-0 sm si-user" title="تاپیک‌های ایجاد شده توسط من"></a>
                    <a href="" class="btn-circle m-0 sm si-check-circle" title="حل شده"></a>
                    <a href="" class="btn-circle m-0 sm si-folder" title="بسته شده"></a>
                    <a href="" class="btn-circle m-0 sm si-timer" title="پاسخ سوال‌کننده"></a>
                    <a href="" class="btn-circle m-0 sm si-email" title="پاسخ داده‌شده"></a>
                    <a href="" class="btn-circle m-0 sm si-folder-open" title="باز شده"></a>
                </div>
            </div>
            <div class="content">
                @relativeInclude('partials._topic-item-1')
                @relativeInclude('partials._topic-item-2')
                @relativeInclude('partials._topic-item-3')
                @relativeInclude('partials._topic-item-4')
                @relativeInclude('partials._topic-item-5')
                @relativeInclude('partials._topic-item-6')
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-filter').magicSuggest({
            placeholder: 'فیلتر دوره',
            cls: 'select-js w-100'
        });
    </script>
@endsection
