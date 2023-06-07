@if(!$isUserParticipated)
    <form action="{{ route('core.quiz.participate.store', ['quiz' => $quiz->id]) }}" class="row g-4 mt-0"
          method="post" data-jsc="ajax-form" data-after-success="replace" data-target=".question-box">
        @csrf

        @foreach($questions as $question)
            @relativeInclude('_question-item')
        @endforeach

        <div class="col-12">
            <button class="btn-primary sm float-start">ارسال پاسخ</button>
        </div>
    </form>
@else
    <div class="row g-4 mt-0">
        @foreach($questions as $question)
            @relativeInclude('_question-item')
        @endforeach
    </div>
@endif
