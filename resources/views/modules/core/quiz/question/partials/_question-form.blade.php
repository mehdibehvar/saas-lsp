<form
    action="{{ isset($question) ? route('core.quiz.question.update', ['question' => $question->id, 'quiz' => $quiz->id]) : route('core.quiz.question.store', $quiz->id) }}"
    method="post" class="{{ isset($isModal) ? 'card' : '' }}" enctype="multipart/form-data" data-jsc="ajax-form"
    data-after-success="refresh">
    @csrf
    <input type="hidden" name="backurl"
           value="{{ route('core.quiz.manager', ['entity_type' => $quiz->entity_type, 'entity_id' => $quiz->entity_id, 'type' => $quiz->type, 'is_wrapper' => $quiz->is_wrapper]) }}">
    <input type="hidden" name="type" value="{{ $type->value }}">
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

    @isset($isModal)
        <div class="header">
            <i class="icon si-question-r"></i>
            <span>افزودن {{ $type->toPersian() }}</span>
            <i class="close si-cross-r"></i>
        </div>
    @endisset

    <div class="{{ isset($isModal) ? 'content' : '' }}">
        <div class="row" style="--bs-gutter-x: calc(var(--base-gutter) * 2) !important;">
            @if(! $quiz->is_wrapper)
                <div class="col-sm-6 col-12">
                    <div class="input-group">
                        <label>گروه</label>
                        <input type="text" name="group" value="{{ $question->group ?? '' }}">
                    </div>
                </div>
            @endif

            @relativeInclude('types.'.$type->value)
        </div>
    </div>

    <div class="row {{ isset($isModal) ? 'footer' : 'mt-4' }}">
        <div class="col-12 mb-2">
            <label>
                <input class="switch" type="checkbox"
                       name="do_shared" {{ isset($question) && $question->do_shared ? 'checked' : '' }}>
                <span>پاسخ سوال به اشتراک گذاشته بشود؟</span>
            </label>
        </div>
        <div class="col-12 mb-3">
            <label>
                <input class="switch" type="checkbox"
                       name="is_survey" {{ isset($question) && $question->is_survey ? 'checked' : '' }}>
                <span>آیا این سوال یک نظرسنجی است؟</span>
            </label>
        </div>
        <div class="col-12">
            <div class="row d-flex align-items-start">
                <div class="{{ isset($question) ? 'col-sm-4' : 'col-sm-3' }} col-12 d-flex align-items-center">
                    <div class="input-group" style="width: auto">
                        <label class="btn px-5 primary full position-relative">
                            <i class="si-link-2-r"></i>
                            <span>پیوست</span>
                            <input type="file" name="file" class="d-none">
                        </label>
                    </div>
                    @if(isset($question) && $question->attachments->first())
                        <a class="text-primary fs-14 me-2"
                           href="{{ storage_url($question->attachments->first()->url) }}" target="_blank"
                           download="download">دانلود فایل</a>
                    @endisset
                </div>

                <div class="{{ isset($question) ? 'col-sm-8' : 'col-sm-9' }} col-12 d-flex align-items-center">
                    <div class="row justify-content-end me-auto w-100">
                        @if($type != \App\Core\Quiz\Enums\QuestionType::Likert)
                            <div class="col-lg-5 col-12 difficulty-level {{ isset($question) && $question->is_survey ? 'd-none' : '' }}">
                                <div class="input-group">
                                    <label style="min-width: auto">سختی سوال</label>
                                    <select name="difficulty_level">
                                        <option value="">انتخاب کنید ...</option>
                                        @foreach(\App\Core\Quiz\Enums\DifficultyLevel::cases() as $case)
                                            <option value="{{ $case->value }}"
                                                {{ old('type') == $case->value || (isset($question) && $question->difficulty_level == $case)  ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif

                        <div class="col-lg-3 col-12 max-point {{ isset($question) && $question->is_survey ? 'd-none' : '' }}">
                            <div class="input-group">
                                <label style="min-width: auto;">
                                    <i class="si-star-r"></i>
                                    <span>نمره</span>
                                </label>
                                <input type="number" name="max_point" min="0" max="10"
                                       value="{{ $question->max_point ?? '' }}">
                            </div>
                            @isset($question->max_point)
                                <span class="fs-13 text-warning-85">حداکثر نمره 10 می باشد</span>
                            @endisset
                        </div>

                        <div class="col-lg-3 col-12">
                            <button type="submit" class="btn-primary px-5 me-auto">ذخیره
                                <i class="si-arrow-left-r"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
