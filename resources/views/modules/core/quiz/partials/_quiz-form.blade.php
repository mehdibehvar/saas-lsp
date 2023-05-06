<form class="content" method="post" data-after-success="refresh" data-jsc="ajax-form"
      action="{{ route('core.quiz.update', $quiz->getKey()) }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ route('core.quiz.manager', ['et' => $entityType, 'ei' => $entityId]) }}">
    <input type="hidden" name="et" value="{{ $entityType }}">
    <input type="hidden" name="ei" value="{{ $entityId }}">
    <input type="hidden" name="is_wrapper" value="{{ $isWrapper }}">

    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-sm-6">
                    <div class="input-group">
                        <label style="min-width: auto">نوع</label>
                        <select name="type" id="type">
                            <option value="">انتخاب کنید ...</option>
                            @foreach(\App\Core\Quiz\Enums\QuizType::cases() as $case)
                                <option value="{{ $case->value }}"
                                    {{ old('type') == $case->value || (isset($quiz) && $quiz->type == $case)  ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                @if(! $isWrapper)
                    <div class="col-sm-6">
                        <div class="input-group">
                            <label style="min-width: auto">سختی آزمون</label>
                            <select name="difficulty_level" id="difficulty_level">
                                <option value="">انتخاب کنید ...</option>
                                @foreach(\App\Core\Quiz\Enums\DifficultyLevel::cases() as $case)
                                    <option value="{{ $case->value }}"
                                        {{ old('type') == $case->value || (isset($quiz) && $quiz->difficulty_level == $case)  ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="input-group">
                            <label>حداکثر نمره</label>
                            <input type="number" name="max_point" value="{{ $quiz->max_point ?? '' }}">
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="input-group">
                            <label>حداکثر مدت پاسخگویی (دقیقه)</label>
                            <input type="number" name="max_duration"
                                   value="{{ $quiz->max_duration ?? '' }}">
                        </div>
                    </div>
                @endif

                <div class="col-sm-8">
                    <label>
                        <input class="switch" type="checkbox"
                               name="is_active" {{ ! isset($quiz) || $quiz->is_active ? 'checked="checked"' : '' }}>
                        <span>وضعیت فعال</span>
                    </label>
                </div>

                <div class="col-sm-4 d-flex">
                    <button type="submit" class="btn-primary px-4 sm me-auto">ذخیره
                        <i class="si-arrow-left-r"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
