@extends('app.default.layout.base')
@section('title', 'پرسونا')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['پرسونا'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="{{ route('core.persona.list') }}" class="item active">
                    <i class="icon si-file-text"></i>
                    <div class="text">
                        <span class="title">پرسونا</span>
                    </div>
                </a>
                <a href="{{ route('core.question.list') }}" class="item">
                    <i class="icon si-question"></i>
                    <div class="text">
                        <span class="title">سوالات پرسونا</span>
                    </div>
                </a>
                @include('AppComponent::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
            </div>
            <div class="content">
                <div class="row row-fix-m pb-4 align-items-center">
                    <div class="col-lg-2 col-sm-3 col-6">
                        <a href="{{ route('core.persona.add') }}" class="btn-success sm w-100">
                            <i class="si-plus-r"></i>
                            افزودن
                        </a>
                    </div>
                    <div class="col-6 d-flex d-sm-none me-auto ltr">
                        <button class="btn-circle sm si-filter-2 filter-btn"></button>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-4 col-8 d-none d-sm-flex filter-content"></div>
                    <div class="col-lg-1 col-sm-2 col-4 d-none d-sm-flex filter-content"></div>
                    <div class="col-xl-7 col-lg-6 d-none d-lg-flex">
                    </div>
                </div>
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        @foreach($personas as $persona)
                            @relativeInclude('partials._persona-item')
                        @endforeach
                    </div>
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $personas->appends(request()->all())->links('AppComponent::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('AppComponent::action-modal')
@endsection
