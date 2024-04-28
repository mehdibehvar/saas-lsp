@if(!isset($isUserParticipated) || !$isUserParticipated)
    <form action="{{ safe_route('core.quiz.participate.store', ['quiz' => $quiz->id]) }}" id="quiz-{{ $quiz->id }}" class="row g-4 mt-0"
          method="post" data-jsc="ajax-form" data-after-success="refresh">
        @csrf
        <input type="hidden" name="backurl" value="{{ url()->current().'#quiz-'.$quiz->id }}">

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
