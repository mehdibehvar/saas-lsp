<div class="col-lg-8 mb-5">
    <v-ckeditor name="question" className="h-100"
        @isset($question)
                    entitiy-type="{{ $question->getMorphClass() }}" entity-id="{{ $question->id }}"
                @else
                unique-id={{ $uniqueId }}
                @endisset
        description="{!! htmlentities($question->question ?? '', ENT_QUOTES, 'UTF-8') !!}">
    </v-ckeditor>
</div>
<div class="col-lg-4">
    <div class="row">
        @relativeInclude('_common_inputs')

        <div class="col-12">
            <div class="input-group">
                <label>فرمت های قابل قبول</label>
                <select name="payload[allowed_file_formats][]" multiple="multiple" class="select2"
                    data-placeholder="پیوست چه فایل‌هایی مجاز است؟">
                    {{-- TODO: read from settings --}}
                    @foreach ([
        'png' => 'Png',
        'jpg' => 'Jpg',
        'zip' => 'Zip',
        'pdf' => 'Pdf',
        'txt' => 'Txt',
        'md' => 'Md',
        'mp4' => 'Mp4',
        'mp3' => 'Mp3',
        'mkv' => 'Mkv',
        'avi' => 'Avi',
        'pptx' => 'Pptx',
        'pptm' => 'Pptm',
        'ppt' => 'Ppt',
        'doc' => 'Doc',
        'docm' => 'Docm',
        'docx' => 'Docx',
    ] as $key => $value)
                        <option value="{{ $key }}"
                            {{ isset($question->payload['allowed_file_formats']) && in_array($key, $question->payload['allowed_file_formats']) ? 'selected' : '' }}>
                            {{ $value }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-12">
            <div class="input-group ltr">
                <label style="min-width: auto">Max size</label>
                <input type="number" name="payload[max_file_size]"
                    value="{{ $question->payload['max_file_size'] ?? 2000 }}">
                <label style="min-width: auto">KB</label>
            </div>
        </div>

        <div class="col-12">
            <div class="input-group ltr">
                <label style="min-width: auto">Min size</label>
                <input type="number" name="payload[min_file_size]"
                    value="{{ $question->payload['min_file_size'] ?? 1 }}">
                <label style="min-width: auto">KB</label>
            </div>
        </div>
    </div>
</div>
