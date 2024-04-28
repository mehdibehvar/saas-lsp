<div class="list-row">
    <div class="nestable">
        <div class="list-row sm grid">
            <div class="content nestable-collapse-toggle">
                <div class="scrollable">
                    <div class="list-col lg">
                        <small class="subtitle">
                            {{ $question->type->toPersian() }}
                            @if($question->difficulty_level)
                                ( {{ $question->difficulty_level->toPersian() }} )
                            @endif
                        </small>
                        <span class="title">{{ $question->question_short }}</span>
                        <small class="subtitle">
                            {{ $question->created_at_in_persian }}
                        </small>
                    </div>
                    <div class="separator"></div>

                    <div class="list-col sm">
                        <span class="title">{{ $question->group }}</span>
                        @switch($question->type)
                            @case(\App\Core\Quiz\Enums\QuestionType::Repository)
                                @foreach($question->payload['allowed_repos'] ?? [] as $item)
                                    <small class="badge xs badge-secondary-light">repos: {{ $item }}</small>
                                @endforeach
                                @break
                            @case(\App\Core\Quiz\Enums\QuestionType::File)
                                @foreach($question->payload['allowed_file_formats'] ?? [] as $item)
                                    <small class="badge xs badge-secondary-light">file_formats: {{ $item }}</small>
                                @endforeach
                                <small class="badge xs badge-secondary-light">min_file_size: {{ $question->payload['min_file_size'] ?? 0 }}</small>
                                <small class="badge xs badge-secondary-light">max_file_size: {{ $question->payload['max_file_size'] ?? 0 }}</small>
                                @break
                            @case(\App\Core\Quiz\Enums\QuestionType::Descriptive)
                                <small class="badge xs badge-secondary-light">{{ $question->answer_description ? 'دارای' : 'بدون'}}
                                    پاسخ</small>
                                <small class="badge xs badge-secondary-light">min_words: {{ $question->payload['min_words'] ?? 0 }}</small>
                                <small class="badge xs badge-secondary-light">max_words: {{ $question->payload['max_words'] ?? 0 }}</small>
                                @break
                        @endswitch
                    </div>
                    <div class="separator"></div>

                    <div class="list-col sm">
                <span class="subtitle">
                    اشتراک پاسخ:
                    <i class=" {{ $question->do_shared ? 'si-check-r text-success' : 'si-cross-r text-danger' }}"></i>
                </span>
                    </div>
                    <div class="separator"></div>

                    <div class="list-col sm">
                        <div class="d-flex">
                            <i class="si-star-r text-warning fs-19 ms-1"></i>
                            <span style="position: relative;top: -1px;">{{ $question->max_point }}</span>
                        </div>
                    </div>
                </div>


                <span data-jsc="footer.footer-edit" class="row-icon btn-circle sm si-edit-3"></span>
                <a href="" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ safe_route('core.quiz.question.delete', $question->id) }}","backurl":"{{ safe_route('core.quiz.manager', ['entity_type' => $quiz->entity_type, 'entity_id' => $quiz->entity_id, 'type' => $quiz->type, 'is_wrapper' => $quiz->is_wrapper]) }}","header":"حذف سوال","message":"آیا قصد دارید این سوال را حذف کنید؟","btn":"حذف"}'></a>
            </div>
            <div class="footer footer-edit">
                <div class="mt-3">
                    @relativeInclude('_question-form', ['type' => $question->type])
                </div>
            </div>
        </div>
    </div>
</div>
