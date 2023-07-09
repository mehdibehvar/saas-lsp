<div class="list-row hover-action">
    <div class="content">
        <div class="scrollable">
            <div class="full">
                <span class="text-secondary-50 fs-14">
                    {{ $question->type->toPersian() }}
                    @if($question->difficulty_level)
                        ( {{ $question->difficulty_level->toPersian() }} )
                    @endif
                </span>
                <span class="title">{!!  $question->question !!}</span>
            </div>
        </div>
        <div class="list-col sm">{{ $question->group }}</div>
        <div class="list-col sm">
            <div class="d-flex">
                <i class="si-star-r text-warning fs-19 ms-1"></i>
                <span style="position: relative;top: -1px;">{{ $question->max_point }}</span>
            </div>
        </div>

        <span data-jsc="footer.footer-edit" class="row-icon btn-circle sm si-edit-3"></span>
        <a href="" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
           data-modal='{"action":"{{ route('core.quiz.question.delete', $question->id) }}","backurl":"{{ route('core.quiz.manager', ['entity_type' => $quiz->entity_type, 'entity_id' => $quiz->entity_id]) }}","header":"حذف سوال","message":"آیا قصد دارید این سوال را حذف کنید؟","btn":"حذف"}'></a>
    </div>
    <div class="footer footer-edit">
        <div class="mt-3">
            @relativeInclude('_question-form', ['type' => $question->type])
        </div>
    </div>
</div>
