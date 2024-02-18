@foreach($questions as $question)
    @relativeInclude('partials._question-item')
@endforeach

@section('modals')
    @include('Component::action-modal')
    @foreach(\App\Core\Quiz\Enums\QuestionType::items($quiz->type) as $type)
        <div class="modal stable lg" id="{{ $type->value }}">
            @relativeInclude('partials._question-form', ['question' => null, 'type' => $type, 'isModal' => true])
        </div>
    @endforeach
@endsection