<div class="nestable padding-x">
    <div class="list-row sm grid">
        <div class="content nestable-collapse-toggle">
            <div class="scrollable">
                <div class="list-col lg">
                    <span class="title">{{ $quiz->entity_title }}</span>
                    <a href="{{ $quiz->entity_subtitle_page_link }}" class="subtitle">{{ $quiz->entity_subtitle }}</a>
                </div>

                <div class="separator"></div>

                <div href="{{ $quiz->question_page_link }}" class="list-col lg">
                    <small class="title fa-number">{{ $quiz->questions_count }} سوال</small>
                    <small class="subtitle fa-number">{{ $quiz->answersheets_count }} پاسخ نامه</small>
                </div>

                <div class="separator"></div>

                <div href="{{ $quiz->answersheet_page_link }}" class="list-col lg">
                    <small class="title fa-number">تصحیح نشده {{ $quiz->answersheets_no_correction_count }}</small>
                    <small class="subtitle fa-number">میانگین نمره: {{ $quiz->answersheets_avg_point }} از {{ $quiz->questions_sum_max_point }}</small>
                </div>

                <div class="separator"></div>

                <div class="list-col sm align-items-end">
                    <small class="title">{{ $quiz->type_in_persian }}</small>
                </div>
            </div>

            <a href="{{ $quiz->answersheet_page_link }}" data-tooltip="پاسخ نامه‌ها" class="row-icon btn-circle sm si-book-queue-r"></a>

            <a href="{{ $quiz->question_page_link }}" data-tooltip="سوالات" class="row-icon btn-circle sm si-question-r"></a>
        </div>
    </div>
</div>
