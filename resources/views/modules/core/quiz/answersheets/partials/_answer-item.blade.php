<div class="list-row hover-action">
    <div class="justify-content-between align-items-baseline">
        <div class="mb-3 pt-3 align-items-baseline">
            <div class="question d-flex justify-content-between fw-700 fs-20">
                <span>
                    {!! 'سوال '.++$index.' ('. $question->max_point .' نمره)' !!}
                </span>

                <div>
                    <span class="badge-{{ $answer ? str($answer->status->toClass())->between('-', '-') : 'secondary' }}-light">{{ $answer?->status?->toPersian() ?? 'بدون پاسخ' }}</span>
                    @if($answer)
                        <span class="mx-1 badge-primary-light ltr">
                        <i class="si-star-r"></i>
                        <span class="">{{ $answer->point ?? 0 }}</span>
                    </span>
                        <span data-jsc="footer.footer-edit" class="row-icon btn-circle sm si-edit-3"></span>
                    @endif
                </div>
            </div>

            <div>
                {!! $question->question !!}
            </div>

            <div class="mt-5">
                <h3>پاسخ:</h3>
                @if($answer)
                    @foreach($answer->answer as $ans)
                        {!! $question->payload['options'][$ans]['text'] ?? $ans !!}
                        <br>
                    @endforeach
                @else
                    پاسخی ثبت نشده است
                @endif
            </div>
        </div>
    </div>

    @if($answer)
        @if($question->type === \App\Core\Quiz\Enums\QuestionType::MultiChoice)
            <div class="footer footer-edit">
                <div class="mt-3">
                    @foreach($question->payload['options'] ?? [] as $key => $option)
                        <div class="my-2">
                            <input class="form-check-input select-type hide"
                                   {{ !$option['is_correct'] ? 'disabled' : '' }}
                                   {{ $option['is_correct'] ? 'checked=checked' : '' }}
                                   type="radio" name="answer[{{ $question->id }}]" value="{{ $key }}">
                                {{ $option['text'] }} {{ $answer->answer == [$key] ? '(گزینه انتخاب شده)' : '' }}
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="footer footer-edit">
                <div class="mt-3">
                    @relativeInclude('_answer-form')
                </div>
            </div>
        @endif
    @endif
</div>
