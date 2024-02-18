<div class="list-row">
    <div class="nestable padding-x">
        <div class="list-row sm grid">
            <div class="content nestable-collapse-toggle">
                <div class="scrollable">
                    <div class="list-col lg">
                        <span class="title">{{ $quiz->entity ? $quiz->entity->product->title.' ('.$quiz->entity->title.')' : 'سیستم آموزشی' }}</span>
                    </div>

                    <div class="separator"></div>

                    <a href="{{ route('core.quiz.manager', [
                        'entity_type' => $quiz->entity_type,
                        'entity_id' => $quiz->entity_id,
                        'type' => $quiz->type,
                        'is_wrapper' => $quiz->is_wrapper
                    ]) }}" class="list-col lg">
                        <small class="title">تعداد سوالات:</small>
                        <small class="subtitle">{{ $quiz->questions_count }}</small>
                    </a>

                    <div class="separator"></div>

                    <a href="{{ route('core.quiz.answersheet.list') }}" class="list-col lg">
                        <small class="title">تعداد پاسخ‌نامه‌ها:</small>
                        <small class="subtitle">{{ $quiz->answersheets_count }}</small>
                    </a>

                    <div class="separator"></div>

                    <div class="list-col sm align-items-end">
                        <small class="title">{{ $quiz->type->toPersian() }}</small>
                    </div>
                </div>

                <a href="{{ route('core.quiz.answersheet.list', [
            'quiz_id' => $quiz->id,
        ]) }}" data-tooltip="پاسخ نامه‌ها" class="row-icon btn-circle sm si-book-queue-r"></a>

                <a href="{{ route('core.quiz.manager', [
            'entity_type' => $quiz->entity_type,
            'entity_id' => $quiz->entity_id,
            'type' => $quiz->type,
            'is_wrapper' => $quiz->is_wrapper
        ]) }}" data-tooltip="سوالات" class="row-icon btn-circle sm si-question-r"></a>
            </div>
        </div>
    </div>
</div>
