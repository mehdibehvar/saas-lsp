@extends('layouts.base')
@section('title', 'تاپیک‌های پایگاه دانش')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['تاپیک‌های پایگاه دانش'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @if($userCanAuthorTopics)
                    <div class="col-lg-2 col-sm-2 col-2">
                        <a class="btn-success sm w-100" href="{{ safe_route('okb.topic.add') }}">افزودن</a>
                    </div>
                @endif
                @include('Component::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
                @if(!$userCanAuthorTopics)
                    <div class="col-lg-2 col-sm-2 col-2"></div>
                @endif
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
                <div class="col-lg-7 col-sm-9 col-8 ltr filter-content">
                    @if($userCanReadTopics)
                        <a href="{{ safe_route('okb.topic.list', array_merge(request()->query(), ['me' => 1])) }}"
                           class="btn-circle m-0 sm si-user" title="تاپیک‌های ایجاد شده توسط من"></a>
                    @endif
                    @foreach($customTypes as $type)
                        <a href="{{ safe_route('okb.topic.list', array_merge(request()->query(), ['type' => $type->name_en])) }}"
                           class="btn-circle m-0 sm {{ $type->payload['icon'] ?? 'si-user' }} {{ request('type') == $type->name_en ? 'active' : '' }}"
                           style="color: {{ $type->payload['color'] ?? '#e7f1fd' }}" title="{{ $type->name_fa }}"></a>
                    @endforeach
                </div>
            </div>
            <div class="content">
                @foreach($topics as $topic)
                    @relativeInclude('partials._topic-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $topics->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
@endsection
