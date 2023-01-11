@extends('app.default.layout.base')
@section('title', 'پشتیبانی')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2','input_class' => ''])
                {{--<div class="col-10 ltr d-flex d-sm-none">
                        <button class="btn-circle sm si-filter-2 filter-btn"></button>
                    </div>
                    <div class="col-lg-2 col-sm-3 col-8 d-none d-sm-inline filter-content">
                        <select name="courses" class="select-js-filter"></select>
                    </div>
                    <div class="col-sm-2 col-4 d-none d-sm-inline filter-content">
                        <a href="/app/support/all" class="btn-primary w-100 sm gap-1">
                            همه <span class="d-none d-md-inline">سوالات</span>
                        </a>
                    </div>--}}
                <div class="col-lg-9 col-sm-11 col-8 ltr filter-content">
                    <a href="{{ route('okb.topic.list', array_merge(request()->query(), ['me' => 1])) }}"
                       class="btn-circle m-0 sm si-user" title="تاپیک‌های ایجاد شده توسط من"></a>
                    @foreach($customTypes as $type)
                        @php
                            $class = $type->meta['class'] ?? 'badge-primary-light';
                            $class = str_replace('badge-', '', $class);
                            $class = str_replace('-light', '', $class);
                        @endphp
                        <a href="{{ route('okb.topic.list', array_merge(request()->query(), ['type' => $type->name_en])) }}"
                           class="btn-circle m-0 sm {{ $type->meta['icon'] ?? 'si-user' }} text-{{ $class }}"
                           title="{{ $type->name_fa }}"></a>
                    @endforeach
                </div>
                <div class="col-12">
                    <div class="row">
                        <div class="col-lg-2 col-sm-4 col-6">
                            <a class="btn-success sm w-100" href="{{ route('okb.topic.add') }}">افزودن</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content">
                @foreach($topics as $topic)
                    @relativeInclude('partials._topic-item')
                @endforeach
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
