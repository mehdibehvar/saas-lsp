@extends('layouts.base')
@section('title', 'پرسونا')
@section('breadcrumb')
    @component('Component::breadcrumbs')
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
                @include('Component::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
            </div>
            <div class="content">
                <div class="row row-fix-m pb-4 align-items-center">
                    <div class="col-xl-7 col-lg-6 d-none d-lg-flex"></div>
                    <div class="col-6 d-flex d-sm-none me-auto ltr"></div>
                    <div class="col-lg-1 col-sm-2 col-4 d-none d-sm-flex filter-content"></div>
                    <div class="col-lg-2 col-sm-3 col-6 d-flex">
                        <a href="{{ route('core.quiz.manager', ['et' => 'Persona']) }}" class="btn-primary sm px-5 me-auto">
                            <i class="si-question-r"></i>
                            سوالات پرسونا
                        </a>
                    </div>
                    <div class="col-lg-2 col-sm-3 col-6 d-flex">
                        <a href="{{ route('core.persona.add') }}" class="btn-success sm px-5 me-auto">
                            <i class="si-plus-r"></i>
                            افزودن پرسونا
                        </a>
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
                        {{ $personas->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection
