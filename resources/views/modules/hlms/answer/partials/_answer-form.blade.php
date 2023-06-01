@php($question = $answer->question)
<div class="row">
    <div class="col-6 px-3">
        @if($question->is_survey)
            <form action="">
                @include('modules.core.quiz.components._question-item', ['question' => $question, 'answer' => $answer])
            </form>
        @else
            <form action="{{ route('core.quiz.answer.update', $answer) }}" method="post"
                  data-jsc="ajax-form" data-after-success="refresh">
                @csrf
                @include('modules.core.quiz.components._question-item', ['question' => $question, 'answer' => $answer])
                <div class="col-12">
                    <button class="btn-primary sm">بروزرسانی پاسخ</button>
                </div>
            </form>
        @endif
    </div>

    <div class="col-6 px-3">
        @if($question->is_survey)
            <p class="text-secondary-70 mb-3">این سوال صرفا فقط یک نظرسنجی است.</p>
        @elseif($question->type->isDescriptive() && $question->answer_description)
            <p class="text-secondary-70 mb-3">پاسخ صحیح :</p>
            {!! $question->answer_description !!}
        @elseif($question->type->isMultiChoice())
            <p class="text-secondary-70 mb-3">پاسخ صحیح :</p>
            {{ implode(' ,', $question->correctOptions()) }}
        @endif
    </div>
</div>
