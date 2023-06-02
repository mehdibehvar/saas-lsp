@php($question = $answer->question)
<div class="row">
    @if($question->is_survey)
        <div class="col-12 px-3">
            <form action="">
                @include('modules.core.quiz.components._question-item', ['question' => $question, 'answer' => $answer])
            </form>
        </div>
        <div class="col-12">
            <p class="text-secondary-70 mb-3">این سوال صرفا فقط یک نظرسنجی است.</p>
        </div>
    @else
        <div class="col-12">
            <form action="{{ route('core.quiz.answer.update', $answer) }}" method="post" class="row"
                  data-jsc="ajax-form" data-after-success="refresh">
                @csrf
                <div class="col-6 px-3">
                    @include('modules.core.quiz.components._question-item', ['question' => $question, 'answer' => $answer])
                </div>

                <div class="col-6 px-3">
                    @if($question->type->isDescriptive())
                        <p class="fw-600 mb-4">پاسخ صحیح شخصی سازی شده</p>
                        <textarea class="border-0" name="corrected_answer" style="max-height: 94px"
                                  rows="2">{!! $answer->corrected_answer ?? '' !!}</textarea>
                    @endif
                </div>

                <div class="col-12">
                    <p class="text-secondary-70 mb-3">
                        <span>
                            @if($question->type->isDescriptive() && $question->answer_description)
                                <span>پاسخ صحیح :</span>
                                {!! $question->answer_description !!}
                            @elseif($question->type->isMultiChoice())
                                <span>پاسخ صحیح :</span>
                                {{ implode(' ,', $question->correctOptions()) }}
                            @endif
                        </span>
                    </p>
                </div>

                <div class="col-12">
                    @if($question->type->isDescriptive() || $question->type->isRepository() || $question->type->isFile())
                        <div class="row">
                            <div class="col-6 me-auto ">
                                <div class="row d-flex align-items-center">
                                    <div class="col-8">
                                        <div class="input-group">
                                            <label style="min-width: auto;">
                                                <i class="si-star-r"></i>
                                                <span>نمره</span>
                                            </label>
                                            <input type="number" min="0" max="{{ $question->max_point ?? 10 }}"
                                                   name="point"
                                                   value="{{ $answer->point ?? null }}">
                                        </div>
                                    </div>
                                    <div class="col-4 me-auto">
                                        <button class="btn-primary w-100 me-1">بروزرسانی پاسخ</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <button class="btn-primary sm">بروزرسانی پاسخ</button>
                    @endif
                </div>
            </form>
        </div>
    @endif
</div>
