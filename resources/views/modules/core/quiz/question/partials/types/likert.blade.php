<div class="col-12">
    <textarea name="question" class="editor" placeholder="متن سوال">{!! $question->question ?? '' !!}</textarea>
</div>

<div class="col-lg-4 col-12">
    <div class="input-group">
        <label>تنظیم بازه طیف</label>
        <input type="number" name="payload[max_range]" min="3" max="10" value="{{ $question->payload['max_range'] ?? 10 }}">
    </div>
</div>
<div class="col-lg-8 col-12">
    {{-- TODO: add left tag, right tag--}}
    {{-- TODO: Preview max range--}}
</div>
