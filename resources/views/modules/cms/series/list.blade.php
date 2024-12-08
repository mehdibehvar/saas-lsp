@extends('layouts.base')
@section('title', 'سری‌های محتوایی')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['سری‌های محتوایی'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="{{ safe_route('cms.series.list', ['module' => request()->get('module')]) }}"
                   class="item active">
                    <i class="icon si-stack-r"></i>
                    <div class="text">
                        <span class="title">سری‌های محتوایی</span>
                    </div>
                </a>
                @include('Component::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
                <div class="col-lg-1 col-sm-1 col-1 px-2">
                    <a class="btn-success sm" href="#" data-jsc="modal#createTerm">افزودن</a>
                </div>
            </div>
            <div class="content tab-content active">
                <div class="padding-x">
                    @if($series->count() > 0)
                        @foreach($series as $seriesItem)
                            @relativeInclude('partials._series-item', compact('seriesItem'))
                        @endforeach
                    @else
                        آیتمی یافت نشد!
                    @endif
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $series->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
    <div class="modal stable lg" id="createTerm">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials._series-form', ['series' => null])
            </div>
        </div>
    </div>
@endsection
