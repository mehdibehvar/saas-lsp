<div class="col-12">
    <textarea name="question" class="editor" placeholder="متن سوال">{!! $question->question ?? '' !!}</textarea>
</div>

<div class="col-lg-4 col-12">
    <div class="input-group">
        <label>حداقل حجم KB</label>
        <input type="number" name="payload[min_file_size]" value="{{ $question->payload['min_file_size'] ?? '' }}">
    </div>
</div>

<div class="col-lg-4 col-12">
    <div class="input-group">
        <label>حداکثر حجم KB</label>
        <input type="number" name="payload[max_file_size]" value="{{ $question->payload['max_file_size'] ?? '' }}">
    </div>
</div>

<div class="col-lg-4 col-12">
    <div class="input-group">
        <label>فرمت های قابل قبول</label>
        <select name="payload[allowed_file_formats][]" multiple="multiple" class="select-js">
            {{--TODO: add formats Doc, word, powerpoint, txt, md, mp4, mp3, mkv, avi--}}
            {{--use loop--}}
            {{--TOdo: read from settings--}}
            <option value="png" {{ isset($question->payload['allowed_file_formats']) && in_array('png', $question->payload['allowed_file_formats']) ? 'selected' : '' }}>Png</option>
            <option value="jpg" {{ isset($question->payload['allowed_file_formats']) && in_array('jpg', $question->payload['allowed_file_formats']) ? 'selected' : '' }}>Jpg</option>
            <option value="zip" {{ isset($question->payload['allowed_file_formats']) && in_array('zip', $question->payload['allowed_file_formats']) ? 'selected' : '' }}>Zip</option>
            <option value="pdf" {{ isset($question->payload['allowed_file_formats']) && in_array('pdf', $question->payload['allowed_file_formats']) ? 'selected' : '' }}>Pdf</option>
        </select>
    </div>
</div>
