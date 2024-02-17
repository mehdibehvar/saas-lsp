<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <span class="title">{{ $quiz->entity ? $quiz->entity->product->title.' ('.$quiz->entity->title.')' : 'سیستم آموزشی' }}</span>
                <small class="subtitle">تعداد سوالات: {{ $quiz->questions_count }}</small>
                <small class="subtitle">تعداد پاسخ‌نامه‌ها: {{ $quiz->answersheets_count }}</small>
            </div>
        </div>

        <div class="list-col sm align-items-end">
            <small class="title">{{ $quiz->type->toPersian() }}</small>
        </div>

        <a href="{{ route('core.quiz.answersheet.list', [
            'quiz_id' => $quiz->id,
        ]) }}" data-tooltip="پاسخ نامه‌ها" class="row-icon btn-circle sm si-question"></a>

        <a href="{{ route('core.quiz.manager', [
            'entity_type' => $quiz->entity_type,
            'entity_id' => $quiz->entity_id,
            'type' => $quiz->type,
            'is_wrapper' => $quiz->is_wrapper
        ]) }}" data-tooltip="سوالات" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
