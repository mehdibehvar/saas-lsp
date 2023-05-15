<div class="col-12">
    <textarea name="question" class="mini-editor" placeholder="متن سوال">{!! $question->question ?? '' !!}</textarea>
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
            {{--TODO: read from settings--}}
            @foreach([
                        'png' => 'Png', 'jpg' => 'Jpg', 'zip' => 'Zip', 'pdf' => 'Pdf',
                        'txt' => 'Txt', 'md' => 'Md', 'mp4' => 'Mp4', 'mp3' => 'Mp3',
                        'mkv' => 'Mkv', 'avi' => 'Avi', 'pptx' => 'Pptx', 'pptm' => 'Pptm',
                        'ppt' => 'Ppt', 'doc' => 'Doc', 'docm' => 'Docm', 'docx' => 'Docx',
                      ] as $key => $value)
                <option
                    value="{{ $key }}" {{ isset($question->payload['allowed_file_formats']) && in_array($key, $question->payload['allowed_file_formats']) ? 'selected' : '' }}>{{ $value }}</option>
            @endforeach
        </select>
    </div>
</div>
