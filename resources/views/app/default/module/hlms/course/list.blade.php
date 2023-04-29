@extends('app.default.layout.base')
@section('title', 'دوره ها')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['دوره ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-lg-2 col-sm-2 col-2">
                    <a class="btn-success sm w-100" href="#" data-jsc="modal#createCourse">افزودن</a>
                </div>
                @include('AppComponent::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
            </div>
            <div class="content">
                @foreach($courses as $course)
                    @relativeInclude('partials._course-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $courses->appends(request()->all())->links('AppComponent::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('AppComponent::action-modal')
    <div class="modal stable lg" id="createCourse">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials._course-form', ['course' => null])
            </div>
        </div>
    </div>
@endsection
