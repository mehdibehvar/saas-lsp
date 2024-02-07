<div class="list-row hover-action">
    <div class="content">
        <div class="scrollable">
            <div class="full">
                <span>
                    {{$answersheet->user->full_name}}
                </span>
                <span class="title text-secondary-50 fs-14">{{$answersheet->quiz->id}}</span>
            </div>
        </div>
        <div class="scrollable">
            <div class="full">
                <span>
                    {{ $answersheet->point }} امتیاز
                </span>
                <span class="title text-secondary-50 fs-14">
                    دوره {{$answersheet->quiz->entity->product->title}} > ({{$answersheet->quiz->entity->title}})
                </span>
            </div>
        </div>
        <span class="title d-none d-xl-block text-center">
            <span class="fs-14 d-block {{ $answersheet->status->toClass() }}">{{ $answersheet->status->toPersian() }}</span>
        </span>

        <a href="{{ route('core.quiz.answer.list', ['answer_sheet_id' => $answersheet->id]) }}"
           class="row-icon btn-circle sm si-comment-2-question" data-tooltip="تمام دوره‌های خریداری شده کاربر"
           target="_blank"></a>
    </div>
{{--    <div class="footer footer-edit">--}}
{{--        <div class="mt-3">--}}
{{--            @relativeInclude('_answer-form', ['type' => $answersheet->type])--}}
{{--        </div>--}}
{{--    </div>--}}
</div>
