<form
    action="{{ isset($question) ? route('core.quiz.question.update', ['question' => $question->id, 'quiz' => $quiz->id]) : route('core.quiz.question.store', $quiz->id) }}"
    method="post" class="{{ isset($isModal) ? 'card' : '' }}" data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <input type="hidden" name="backurl"
           value="{{ route('core.quiz.manager', ['et' => $quiz->entity_type, 'ei' => $quiz->entity_id]) }}">
    <input type="hidden" name="type" value="{{ $type->value }}">

    @isset($isModal)
        <div class="header">
            <i class="icon si-question-r"></i>
            <span>افزودن {{ $type->toPersian() }}</span>
            <i class="close si-cross-r"></i>
        </div>
    @endisset

    <div class="{{ isset($isModal) ? 'content' : '' }}">
        <div class="row">
            @if(! $quiz->is_wrapper)
                <div class="col-lg-3 col-sm-6">
                    <div class="input-group">
                        <label style="min-width: auto">سختی سوال</label>
                        <select name="difficulty_level">
                            <option value="">انتخاب کنید ...</option>
                            @foreach(\App\Core\Quiz\Enums\DifficultyLevel::cases() as $case)
                                <option value="{{ $case->value }}"
                                    {{ old('type') == $case->value || (isset($quiz) && $quiz->difficulty_level == $case)  ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6">
                    <div class="input-group">
                        <label>گروه</label>
                        <input type="text" name="group" value="{{ $question->group ?? '' }}">
                    </div>
                </div>
            @endif

            @relativeInclude('types.'.$type->value)
        </div>
    </div>

    <div class="{{ isset($isModal) ? 'footer' : 'mt-4' }}">
        <div class="col-12">
            <div class="row d-flex align-items-center">
                <div class="col-sm-8"></div>

                <div class="col-sm-4 d-flex align-items-center">
                    <div class="input-group ms-3">
                        <label style="min-width: auto;">نمره</label>
                        <input type="number" name="max_point" value="{{ $question->max_point ?? '' }}">
                    </div>

                    <button type="submit" class="btn-primary px-4  me-auto">ذخیره
                        <i class="si-arrow-left-r"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
