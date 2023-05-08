<div class="col-12">
    <textarea name="question" class="editor" placeholder="متن سوال">{!! $question->question ?? '' !!}</textarea>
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

<div class="col-lg-4 col-12">
    {{-- TODO: افزودن پاسخ صحیح این سوال--}}
    {{--پاسخ صحیح این سوال را وارد نمایید--}}
    {{--rich--}}
    {{--این پاسخ بعدا به کاربران نمایش داده می شود.--}}
</div>
