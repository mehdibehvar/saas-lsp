<div class="col-lg-8">
    <textarea name="question" class="editor" style="height: 400px" placeholder="متن سوال">{!! $question->question ?? '' !!}</textarea>
</div>

<div class="col-lg-4">
    <div class="row">
        <div class="col-12">
            <div class="input-group">
                <label>تنظیم بازه طیف</label>
                <input type="number" id="max_range_ratingbar" name="payload[max_range]" min="3" max="10"
                       value="{{ $question->payload['max_range'] ?? 10 }}">
            </div>
        </div>

        <div class="col-12">
            <div class="input-group">
                <label>برچسب راست</label>
                <input type="text" id="max_label" name="payload[right_tag]" value="{{ $question->payload['right_tag'] ?? 'بیشترین' }}">
            </div>
        </div>

        <div class="col-12">
            <div class="input-group">
                <label>برچسب چپ</label>
                <input type="text" id="min_label" name="payload[left_tag]" value="{{ $question->payload['left_tag'] ?? 'کمترین' }}">
            </div>
        </div>

        <div class="col-12 pt-4">
            <div class="ratingbar" id="max_range_ratingbar_content">
                <div class="ratingbar" id="max_range_ratingbar_content">
                    @php($maxRang = $question->payload['max_range'] ?? 10)
                    @php($i = $maxRang)
                    @while($i >= 1)
                        <input type="radio" name="ratingbar" value="{{ $i }}" {{ $i == $maxRang ? 'data-content='.($question->payload['right_tag'] ?? 'بیشترین') : '' }}
                            {{ $i == 1 ? 'data-content='.($question->payload['left_tag'] ?? 'کمترین') : '' }}>
                        @php(--$i)
                    @endwhile
                </div>
            </div>
        </div>
    </div>
</div>

