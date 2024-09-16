<div class="col-12 mb-2">
    <label>
        <input class="switch" type="checkbox" name="do_shared"
            {{ isset($question) && $question->do_shared ? 'checked' : '' }}>
        <span>پاسخ سوال به اشتراک گذاشته بشود؟</span>
    </label>
</div>
<div class="col-12 mb-2">
    <label>
        <input class="switch" type="checkbox" name="is_survey"
            {{ (isset($question) && $question->is_survey) || $type === \App\Core\Quiz\Enums\QuestionType::Likert ? 'checked' : '' }}>
        <span>سوال بدون نمره (نظرسنجی، پرسشنامه و ...)</span>
    </label>
</div>
<div class="col-12 mb-3">
    @if (isset($question))
        <v-uploader :simple-uploader="true" uploader-text="پیوست" entity-id="{{ $question->id }}"
            entity-type="{{ $question->getMorphClass() }}" collection-name="document">
        </v-uploader>
    @else
        <v-uploader :simple-uploader="true" uploader-text="پیوست" collection-name="document"
            unique-id="{{ $uniqueId }}">
        </v-uploader>
    @endif
    @if (isset($question) && !empty(get_media_url($question->document)))
        <div class="d-flex justify-content-end align-items-center mt-1 gap-1">
            <i class="icon sm si-cloud-download-r"></i>
            <a class="text-primary fs-14" href="{{ get_media_url($question->document) }}" target="_blank" download="download">دانلود
                فایل</a>
        </div>
    @endisset
</div>
@if(!empty($media))
    <div class="col-12">
        @include('Component::in-play-display-form', ['media' => $media, 'question' => $question])
    </div>
@endif
