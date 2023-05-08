<div class="col-12">
    <textarea name="question" class="editor" placeholder="متن سوال">{!! $question->question ?? '' !!}</textarea>
</div>

<div class="col-lg-6 col-12">
    <div class="input-group">
        <label>حداکثر تعداد حروف پاسخ</label>
        <input type="number" name="payload[max_length]" value="{{ $question->payload['max_length'] ?? '' }}">
    </div>
</div>
