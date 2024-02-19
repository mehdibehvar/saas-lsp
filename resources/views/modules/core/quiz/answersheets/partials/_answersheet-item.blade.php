<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <x-user-info :user="$answersheet->user"></x-user-info>

            <div class="list-col lg">
                <span class="title fa-number">{{$answersheet->duration}} دقیقه/ {{$answersheet->point}} امتیاز</span>
                <small class="subtitle">{{$answersheet->quiz->entity->product->title . ' > ' .$answersheet->quiz->entity->title}}</small>
            </div>

            <div class="list-col lg">
                <span class="title {{ $answersheet->status->toClass() }}">{{ $answersheet->status->toPersian() }}</span>
                <small class="subtitle fa-number">تعداد سوالات: {{$answersheet->quiz->questions_count}}</small>
            </div>
        </div>

        <a target="_blank" href="{{ route('core.quiz.answersheet.show', $answersheet) }}"
           class="row-icon btn-circle sm si-info" title="نمایش فرم"></a>
    </div>
</div>
