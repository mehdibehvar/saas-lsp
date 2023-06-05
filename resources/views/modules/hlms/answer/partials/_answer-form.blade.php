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
                <div class="col-6 px-3 position-relative">
                    @if($answer->answer && $question->type->isDescriptive())
                        <i class="si-text-r fs-22 fw-700" data-tooltip="ترجمه متن"
                           data-jsc="ajax-request" data-after-success="closure" data-fn="showResult"
                           data-ajax='{"route":"{{ route('core.translate') }}","content":"{{ $answer->answer }}","_token":"{{ csrf_token() }}"}'
                           style="position: absolute;left: 25px;top: 60px;z-index: 999;cursor: pointer"></i>
                        <script>
                            function showResult(data) {
                                let _this = data.tag,
                                    responseData = data.response;

                                _this.parent().find('.result-box').removeClass('d-none')
                                _this.parent().find('textarea.result').html(responseData.html)
                                _this.parent().find('textarea.result').trigger('change')
                            }
                        </script>
                    @endif
                    @include('modules.core.quiz.components._question-item', ['question' => $question, 'answer' => $answer])
                    <div class="ltr mt-3 position-relative result-box d-none">
                        <textarea class="border-0 result"></textarea>
                        <i class="si-copy-r fw-500 fs-20 position-absolute" data-jsc="copy" data-value=""
                           style="right: 10px;top: 10px;z-index: 99"></i>
                    </div>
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
