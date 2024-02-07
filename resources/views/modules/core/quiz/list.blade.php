@extends('layouts.base')
@section('title', 'لیست کوئیزها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['کوئیزها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <a href="{{ route('core.quiz.manager') }}" class="btn btn-success sm">
                    <i class="si-plus-r"></i>
                    افزودن پرسش
                </a>
                <div class="col-lg-2 col-sm-6 me-auto">
                    @include('Component::search-box', ['parent_class' => 'col-12','input_class' => ''])
                </div>
            </div>
            <div class="content">
                @foreach($quizzes as $quiz)
                    @relativeInclude('partials._quiz-item', ['quiz' => $quiz])
                @endforeach
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection

