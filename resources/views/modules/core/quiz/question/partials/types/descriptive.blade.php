<div class="col-12">
    <textarea name="question" class="mini-editor" placeholder="متن سوال">{!! $question->question ?? '' !!}</textarea>
</div>

<div class="col-lg-4 col-12">
    <div class="input-group">
        <label>حداقل تعداد کلمات</label>
        <input type="number" name="payload[min_words]" value="{{ $question->payload['min_words'] ?? 10 }}">
    </div>
</div>

<div class="col-lg-4 col-12">
    <div class="input-group">
        <label>حداکثر تعداد کلمات</label>
        <input type="number" name="payload[max_words]" value="{{ $question->payload['max_words'] ?? 1000 }}">
    </div>
</div>

<div class="col-lg-4 col-12 d-flex">
    <a href="#" class="add-answer me-auto text-primary fw-600 fs-14">
        <i class="si-plus-r"></i>
        <span>افزودن پاسخ صحیح این سوال</span>
    </a>
</div>

<div class="col-12 d-none answer">
    <textarea name="answer_description" class="mini-editor" placeholder="پاسخ صحیح این سوال را وارد نمایید">{!! $question->answer_description ?? '' !!}</textarea>
    <p class="text-warning fs-14">این پاسخ بعدا به کاربران نمایش داده می شود.</p>
</div>
