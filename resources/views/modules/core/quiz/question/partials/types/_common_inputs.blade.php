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
<<<<<<< HEAD
    @php
        $unique_id = create_unique_id();
    @endphp
    @if (isset($question))
        <v-uploader :simple-uploader="true" uploader-text="پیوست" entity-id="{{ $question->id }}"
            entity-type="quiz_questions" collection-name="document">
        </v-uploader>
    @else
        <v-uploader :simple-uploader="true" uploader-text="پیوست" collection-name="document"
            unique-id="{{ $unique_id }}">
        </v-uploader>
        <input type="hidden" name="unique_id" value="{{ $unique_id }}">
    @endif
    @if (isset($question) && $question->document)
        <div class="d-flex justify-content-end align-items-center mt-1 gap-1">
            <i class="icon sm si-cloud-download-r"></i>
            <a class="text-primary fs-14" href="{{ $question->document }}" target="_blank" download="download">دانلود
                فایل</a>
=======
    <div id="app">
        @php
            $unique_id = create_unique_id();
        @endphp
        <v-uploader :simple-uploader="true" :has-drop-zone="false" uploader-text="پیوست"
            unique-id="{{ $unique_id }}">
        </v-uploader>
        <input type="hidden" name="unique_id" value="{{ $unique_id }}">
    </div>
    @if (isset($question) && $question->attachments->first())
        <div class="d-flex justify-content-end align-items-center mt-1 gap-1">
            <i class="icon sm si-cloud-download-r"></i>
            <a class="text-primary fs-14" href="{{ storage_url($question->attachments->first()->url) }}" target="_blank"
                download="download">دانلود فایل</a>
>>>>>>> 0367e83bc (media-library added)
        </div>
    @endisset
</div>
