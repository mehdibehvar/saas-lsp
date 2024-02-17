<div class="col-12 d-flex align-items-center">
    <div class="title">{{ $questions->count() }} سوال (<span
            class="text-secondary-50">مجموع نمرات {{ $questions->sum('max_point') }}</span>)
    </div>
    <div class="me-auto">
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

<div class="col-12 mt-3">
    @foreach($questions as $question)
        @relativeInclude('partials._question-item')
    @endforeach
</div>

@section('modals')
    @include('Component::action-modal')
    @foreach(\App\Core\Quiz\Enums\QuestionType::items($quiz->type) as $type)
        <div class="modal stable lg" id="{{ $type->value }}">
            @relativeInclude('partials._question-form', ['question' => null, 'type' => $type, 'isModal' => true])
        </div>
    @endforeach
@endsection
