@extends('app.default.layout.base')
@section('title', 'تقویم محتوا')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="{{ route('cms.post.list') }}" class="item">
                    <i class="icon si-chart-bar"></i>
                    <div class="text">
                        <span class="title">مقالات</span>
                    </div>
                </a>
                <a href="{{ route('cms.post.list', ['type' => 'page']) }}"
                   class="item">
                    <i class="icon si-note-text"></i>
                    <div class="text">
                        <span class="title">برگه‌ها</span>
                    </div>
                </a>
                <a href="{{ route('cms.content.calendar.list') }}" class="item active">
                    <i class="icon si-calendar-note"></i>
                    <div class="text">
                        <span class="title">تقویم محتوا</span>
                    </div>
                </a>
                @include('AppComponent::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
            </div>
            <div class="content">
                <form action="{{ request()->fullUrl() }}" class="row row-fix-m align-items-center pb-4">
                    <input type="hidden" name="s" value="{{ request()->get('s') ?? '' }}">
                    {{--                    <div class="col-4 d-flex d-md-none me-auto ltr">--}}
                    {{--                        <button class="btn-circle sm si-filter-2 filter-btn"></button>--}}
                    {{--                    </div>--}}
                    <div class="col-lg-2 col-md-3 col-sm-4 col-6 me-auto d-none d-md-flex filter-content">
                        <input type="text" name="start" class="datepicker sm" placeholder="تاریخ شروع"
                               value="{{ request()->get('start') ?? '' }}">
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-4 col-6 d-none d-md-flex filter-content">
                        <input type="text" name="end" class="datepicker sm" placeholder="تاریخ پایان"
                               value="{{ request()->get('end') ?? '' }}">
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-4 d-none d-md-flex filter-content">
                        <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                    </div>
                </form>
                @foreach($posts as $post)
                    @relativeInclude('partials._content-calendar-item', $post)
                @endforeach
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::date-picker')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-header').magicSuggest({
            placeholder: 'تایپ کنید...',
            cls: 'select-js w-100 sm'
        });
    </script>
@endsection
