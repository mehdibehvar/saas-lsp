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
    <div class="input-group">
        <label class="btn px-5 primary full position-relative">
            <i class="si-link-2-r"></i>
            <span>پیوست</span>
            <input type="file" name="file" class="d-none">
        </label>
    </div>
    @if (isset($question) && $question->attachments->first())
     <div class="d-flex justify-content-end align-items-center mt-1 gap-1">
        <i class="icon sm si-cloud-download-r"></i>
        <a class="text-primary fs-14" href="{{ storage_url($question->attachments->first()->url) }}"
            target="_blank" download="download">دانلود فایل</a>
     </div>
    @endisset
</div>