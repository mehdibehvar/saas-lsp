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
        </div>
    @endisset
</div>
