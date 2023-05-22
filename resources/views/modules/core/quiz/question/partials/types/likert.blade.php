<div class="col-lg-8">
    <textarea name="question" class="editor" placeholder="متن سوال">{!! $question->question ?? '' !!}</textarea>
</div>

<div class="col-lg-4">
    <div class="row">
        <div class="col-12">
            <div class="input-group">
                <label>تنظیم بازه طیف</label>
                <input type="number" name="payload[max_range]" min="3" max="10"
                       value="{{ $question->payload['max_range'] ?? 10 }}">
            </div>
        </div>

        <div class="col-12">
            <div class="input-group">
                <label>برچسب راست (بیشترین)</label>
                <input type="text" name="payload[right_tag]" value="{{ $question->payload['right_tag'] ?? '' }}">
            </div>
        </div>

        <div class="col-12">
            <div class="input-group">
                <label>برچسب چپ (کمترین)</label>
                <input type="text" name="payload[left_tag]" value="{{ $question->payload['left_tag'] ?? '' }}">
            </div>
        </div>

        <div class="col-12 pt-4">
            <div class="ratingbar">
                <input type="radio" name="ratingbar" value="10" data-content="بیشترین">
                <input type="radio" name="ratingbar" value="9">
                <input type="radio" name="ratingbar" value="8">
                <input type="radio" name="ratingbar" value="7">
                <input type="radio" name="ratingbar" value="6">
                <input type="radio" name="ratingbar" value="5">
                <input type="radio" name="ratingbar" value="4">
                <input type="radio" name="ratingbar" value="3">
                <input type="radio" name="ratingbar" value="2">
                <input type="radio" name="ratingbar" value="1" data-content="کمترین">
            </div>
        </div>
    </div>
</div>

<div class="col-lg-6 col-12">
    {{-- TODO: Preview max range--}}
</div>
