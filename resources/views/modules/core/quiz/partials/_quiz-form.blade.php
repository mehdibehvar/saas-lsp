<form class="content" method="post" data-after-success="refresh" data-jsc="ajax-form"
      action="{{ safe_route('core.quiz.update', $quiz->id) }}">
    @csrf
    <input type="hidden" name="backurl"
           value="{{ safe_route('core.quiz.manager', ['entity_type' => $quiz->entity_type, 'entity_id' => $quiz->entity_id, 'type' => $quiz->type, 'is_wrapper' => $quiz->is_wrapper]) }}">
    <input type="hidden" name="entity_type" value="{{ $quiz->entity_type }}">
    <input type="hidden" name="entity_id" value="{{ $quiz->entity_id }}">
    <input type="hidden" name="is_wrapper" value="{{ $quiz->is_wrapper }}">

    <div class="row mt-2 mb-3 align-items-center">

        <div class="col-12 mb-3">
            <div class="row">
                <div class="col-xl-4 col-lg-6">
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
                    @if(! $quiz->difficulty_level)
                        <span class="text-danger">سختی آزمون را انتخاب کنید</span>
                    @endif
                </div>

                <div class="col-xl-4 col-lg-6">
                    <div class="input-group">
                        <label>درصد قبولی</label>
                        <input type="number" name="passing_percent" min="0" max="100"
                               value="{{ $quiz->passing_percent ?? 70 }}">
                    </div>
                </div>

                <div class="col-xl-4 col-lg-6">
                    <div class="input-group">
                        <label>مدت زمان آزمون (دقیقه)</label>
                        <input type="number" name="max_duration" min="0"
                               value="{{ isset($quiz->max_duration) ? ceil($quiz->max_duration / 60) : '' }}">
                    </div>
                    @if(! $quiz->max_duration)
                        <span class="text-danger">مدت زمان آزمون را وارد کنید</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 mt-4">
            <div class="row">
                <div class="col-sm-8">
                    <label>
                        <input class="switch" type="checkbox"
                               name="is_active" {{ $quiz->is_active ? 'checked="checked"' : '' }}>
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
