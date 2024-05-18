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
            <div class="header row d-flex">
                @include('Component::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2','input_class' => 'start'])
                <div class="col-lg-9 col-sm-11 col-10 d-flex">
                    <div class="me-auto">
                        <a href="{{ safe_route('core.quiz.manager', ['entity_type' => 'core_personas', 'type' => \App\Core\Quiz\Enums\QuizType::Hybrid->value]) }}"
                           class="btn-primary sm px-5">
                            <i class="si-question-r"></i>
                            سوالات پرسونا
                        </a>
                        <a href="{{ safe_route('core.persona.add') }}" class="btn-success sm px-5">
                            <i class="si-plus-r"></i>
                            افزودن پرسونا
                        </a>
                    </div>
                </div>
            </div>
            <div class="content mt-3">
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
