@extends('layouts.base')
@section('title', 'آزمون ساز')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [
        safe_route('core.quiz.list') => 'کوئیزها',
        'آزمون ساز',
        ])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header justify-content-between" style="overflow: visible;">
                <div class="item active">
                    <i class="icon si-chart-bar"></i>
                    <div class="text">
                        <span class="title">مدیریت سوالات >{{ $title }}</span>
                    </div>
                </div>

                <div class="d-inline-flex mx-3">
                    <div class="title">{{ $questions->count() }} سوال <span
                                class="text-secondary-50">(مجموع نمرات {{ $questions->sum('max_point') }})</span>
                    </div>
                    <div class="mx-3">
                        <div class="me-auto ltr me-md-0 dropdown btn-outline-secondary sm" data-jsc="dropdown">
                            <span>افزودن سوال</span>
                            <i class="si-comment-2-question-r"></i>
                            <div class="menu rtl">
                                @foreach(\App\Core\Quiz\Enums\QuestionType::items($quiz->type) as $type)
                                    <a href="#" data-jsc="modal#{{ $type->value }}">{{ $type->toPersian() }}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content tab-content active">
                <div class="row padding-x pt-lg-3 justify-content-center">
                    @if(!$quiz->is_wrapper)
                        <div class="col-12">
                            @relativeInclude('partials._quiz-form')
                        </div>
                    @endif

                    <div class="col-12 {{ $quiz->is_wrapper ? 'mt-3' : 'mt-5' }}">
                        @relativeInclude('question.list')
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
    @foreach(\App\Core\Quiz\Enums\QuestionType::items($quiz->type) as $type)
        <div class="modal stable lg" id="{{ $type->value }}">
            @relativeInclude('question.partials._question-form', ['question' => null, 'type' => $type, 'isModal' => true])
        </div>
    @endforeach
@endsection

@section('footer')
    @include('Script::vue-uploader')
    @include('Script::ckeditor')
    <style>
        .ck-editor__editable {
            min-height: 155px;
        }
    </style>
    <script src="{{ Vite::asset('resources/assets/js/pages/quiz-form.js') }}" type="module">

    </script>
@endsection
