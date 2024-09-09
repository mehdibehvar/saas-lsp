<form
    action="{{ isset($question) ?
        safe_route('core.quiz.question.update', ['question' => $question->id, 'quiz' => $quiz->id]) :
        safe_route('core.quiz.question.store', $quiz->id) }}"
    method="post" class="{{ isset($isModal) ? 'card' : '' }}" enctype="multipart/form-data" data-jsc="ajax-form"
    data-after-success="refresh">
    @csrf
    <input type="hidden" name="backurl"
        value="{{ safe_route('core.quiz.manager', [
            'entity_type' => $quiz->entity_type,
            'entity_id' => $quiz->entity_id,
            'type' => $quiz->type,
            'is_wrapper' => $quiz->is_wrapper
      ]) }}">
    <input type="hidden" name="type" value="{{ $type->value }}">
    @php($uniqueId = create_unique_id())
    <input type="hidden" name="unique_id" value="{{ $uniqueId }}">

    @isset($isModal)
        <div class="header">
            <i class="icon si-question-r"></i>
            <span> افزودن سوال {{ $type->toPersian() }}</span>
            <i class="close si-cross-r"></i>
        </div>
    @endisset

    <div class="{{ isset($isModal) ? 'content' : '' }}">
        <div class="row" style="--bs-gutter-x: calc(var(--base-gutter) * 2) !important;">
            @if (!$quiz->is_wrapper)
                <div class="col-sm-6 col-12">
                    <div class="input-group">
                        <label>گروه</label>
                        <input type="text" name="group" value="{{ $question->group ?? '' }}">
                    </div>
                </div>
            @endif

            @relativeInclude('types.' . $type->value)
        </div>
    </div>

    <div class="{{ isset($isModal) ? 'footer mt-4' : 'mt-4' }}">
        <div class="row d-flex justify-content-end w-100">
            @if ($type != \App\Core\Quiz\Enums\QuestionType::Likert)
                <div
                    class="col-lg-5 col-12 difficulty-level {{ isset($question) && $question->is_survey ? 'd-none' : '' }}">
                    <div class="input-group">
                        <label style="min-width: auto">سختی سوال</label>
                        <select name="difficulty_level">
                            <option value="">انتخاب کنید ...</option>
                            @foreach (\App\Core\Quiz\Enums\DifficultyLevel::cases() as $case)
                                <option value="{{ $case->value }}"
                                    {{ old('type') == $case->value || (isset($question) && $question->difficulty_level == $case) ? 'selected' : '' }}>
                                    {{ $case->toPersian() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-lg-4 col-12 max-point {{ isset($question) && $question->is_survey ? 'd-none' : '' }}">
                    <div class="input-group">
                        <label class="point-value">
                            <i class="si-star-r"></i>
                            <p>نمره: <span class="output">{{ $question->max_point ?? 0}}</span></p>
                        </label>
                        <input name="max_point"  class="point-slider" type="range" min="0" max="10"
                            step="1" value="{{ $question->max_point ?? 0}}"/>
                    </div>
                    @isset($question->max_point)
                        <span class="fs-13 text-warning-85">حداکثر نمره 10 می باشد</span>
                    @endisset
                </div>
            @endif

            <div class="col-lg-3 col-12 d-flex justify-content-end">
               <div>
                <button type="submit" class="btn-primary px-5">ذخیره
                    <i class="si-arrow-left-r"></i>
                </button>
               </div>
            </div>
        </div>
    </div>
</form>
