<form action="{{ route('core.quiz.answersheet.store', ['quiz' => $quiz->id]) }}" class="row g-4 mt-0"
      method="post" data-jsc="ajax-form" data-after-success="replace" data-target=".question-box">
    @csrf

    @foreach($questions as $question)
        <div class="col-12 mb-2">
            <div class="d-flex mb-4 fw-700">
                <span class="ms-2">{{ $loop->iteration }}- </span>
                <div>{!! $question->question !!}</div>
            </div>
            @if($question->type->isMultiChoice() && $question->hasSeveralCorrectOptions())
                <span class="text-secondary-50 fs-14">(توجه: این سوال چند گزینه صحیح دارد)</span>
            @endif
            <div class="">
                @php($answer = $question->answers->first())
                @relativeInclude('types.'.$question->type->value)
            </div>
        </div>
    @endforeach

    <div class="col-12">
        <button class="btn-primary sm float-start">ارسال پاسخ</button>
    </div>
</form>
