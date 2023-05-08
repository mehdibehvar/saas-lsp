<div class="modal stable lg" id="{{ $type }}">
    <div class="card">
        <div class="header">
            <i class="icon si-question-r"></i>
            <span>افزودن سوال تشریحی</span>
            <i class="close si-cross-r"></i>
        </div>
        <div class="content">
            <form action="{{ route('core.quiz.question.store', $quiz->id) }}" method="post" class="row"
                  data-jsc="ajax-form" data-after-success="refresh">
                @csrf
                <input type="hidden" name="backurl"
                       value="{{ route('core.quiz.manager', ['et' => $quiz->entity_type, 'ei' => $quiz->entity_id]) }}">

                <input type="hidden" name="type" value="{{ $type }}">

                @if(! $quiz->is_wrapper)
                    <div class="col-lg-3 col-sm-6">
                        <div class="input-group">
                            <label style="min-width: auto">سختی سوال</label>
                            <select name="difficulty_level" id="difficulty_level">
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
                            <label>حداکثر نمره</label>
                            <input type="number" name="max_point" value="{{ $question->max_point ?? '' }}">
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="input-group">
                            <label>گروه</label>
                            <input type="text" name="group" value="{{ $question->group ?? '' }}">
                        </div>
                    </div>
                @endif

                @relativeInclude('types.'.$type)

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
            </form>
        </div>
    </div>
</div>
