<div class="col-12">
    <textarea name="question" class="editor" placeholder="متن سوال">{!! $question->question ?? '' !!}</textarea>
</div>

<div class="col-lg-6 col-12">
    <div class="input-group">
        <label>Max range</label>
        <input type="number" name="payload[max_range]" value="{{ $question->payload['max_range'] ?? '' }}">
    </div>
</div>
