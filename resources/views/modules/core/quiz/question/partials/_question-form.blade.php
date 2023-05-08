<form action="{{ isset($question) ? route('core.quiz.question.update', ['question' => $question->id, 'quiz' => $quiz->id]) : route('core.quiz.question.store', $quiz->id) }}"
      method="post" class="row" data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <input type="hidden" name="backurl"
           value="{{ route('core.quiz.manager', ['et' => $quiz->entity_type, 'ei' => $quiz->entity_id]) }}">

    <input type="hidden" name="type" value="{{ $type->value }}">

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

{{--    <div class="col-12">
        <div class="row align-items-center">
            <div class="col-sm-4">
                <label>نمره و میزان اهمیت</label>
            </div>
            <div class="col-sm-8 d-inline-flex align-items-center">
                <input type="range" min="1" max="10" name="max_point"
                       value="{{ $question->max_point ?? '' }}"
                       oninput="this.nextElementSibling.value = this.value">
                <output class="me-4 fw-700 text-primary">{{ $question->max_point ?? '-' }}</output>
            </div>
        </div>
    </div>--}}

    {{--TODO: align--}}
    <div class="col-sm-8">
        @if(! isset($question))
            <label>
                <input class="switch" type="checkbox"
                       name="is_active" checked="checked">
                <span>وضعیت فعال</span>
            </label>
        @endisset
    </div>

    {{--TODO: use footer--}}
    <div class="col-sm-4 d-flex align-items-center mt-4">
        <div class="input-group ms-3">
            <label>نمره</label>
            <input type="number" name="max_point" value="{{ $question->max_point ?? '' }}">
        </div>

        <button type="submit" class="btn-primary px-4 sm me-auto">ذخیره
            <i class="si-arrow-left-r"></i>
        </button>
    </div>
</form>
