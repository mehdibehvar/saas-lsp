<div class="list-row hover-action">
    <div class="content">
        <div class="scrollable">
            <div class="full">
                <span class="badge-secondary-light sm">
                    {{ $question->type->toPersian() }}
                    @if($question->difficulty_level)
                        ( {{ $question->difficulty_level->toPersian() }} )
                    @endif
                </span>
                <span class="title">{{ $question->question }}</span>
            </div>
        </div>
        <div class="list-col sm">{{ $question->group }}</div>
        <div class="list-col sm">{{ $question->max_point }}</div>

        <label class="btn btn-rounded sm ms-2">
            <input type="checkbox" name="is_active" {{ $question->is_active ? 'checked' : '' }}
            data-ajax='{"route":"{{ route('core.quiz.question.toggleStatus', $question->id) }}","_token":"{{ csrf_token() }}"}'
                   data-jsc="ajax-request-onChange" data-after-success="refresh"><span>فعال</span>
        </label>
        <a href="#" class="row-icon btn-circle sm si-edit-3"></a>
        <a href="" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
           data-modal='{"action":"{{ route('core.quiz.question.delete', $question->id) }}","backurl":"{{ route('core.quiz.manager', ['et' => $quiz->entity_type, 'ei' => $quiz->entity_id]) }}","header":"حذف سوال","message":"آیا قصد دارید این سوال را حذف کنید؟","btn":"حذف"}'></a>
    </div>
</div>
