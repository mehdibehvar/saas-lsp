<div class="col-lg-8">
    <textarea name="question" class="editor" placeholder="متن سوال"
              @isset($question)
                  data-et="{{ $question->getMorphClass() }}" data-ei="{{ $question->id }}"
              @else
                  data-unique_id="{{ $uniqueId }}"
              @endisset
             >{!! htmlentities($question->question ?? '', ENT_QUOTES, 'UTF-8') !!}</textarea>
</div>

<div class="col-lg-4">
    <div class="row">
        @relativeInclude('_common_inputs')
        <div class="col-12">
            <div class="input-group">
                <label>تنظیم بازه طیف</label>
                <input type="number" data-min-max-number class="max_range_ratingbar" name="payload[max_range]" min="3" max="10"
                       value="{{ $question->payload['max_range'] ?? 10 }}">
            </div>
        </div>

        <div class="col-12">
            <div class="input-group">
                <label>برچسب راست</label>
                <input type="text" class="max_label" name="payload[right_tag]"
                       value="{{ $question->payload['right_tag'] ?? 'بیشترین' }}">
            </div>
        </div>

        <div class="col-12">
            <div class="input-group">
                <label>برچسب چپ</label>
                <input type="text" class="min_label" name="payload[left_tag]"
                       value="{{ $question->payload['left_tag'] ?? 'کمترین' }}">
            </div>
        </div>

        <div class="col-12 d-flex justify-content-center">
            <div class="ratingbar input-md max_range_ratingbar_content">
                @php($maxRang = $question->payload['max_range'] ?? 10)
                @php($i = $maxRang)
                @while($i >= 1)
                    <input type="radio" name="ratingbar"
                           value="{{ $i }}" {{ $i == $maxRang ? 'data-content='.($question->payload['right_tag'] ?? 'بیشترین') : '' }}
                        {{ $i == 1 ? 'data-content='.($question->payload['left_tag'] ?? 'کمترین') : '' }}>
                    @php(--$i)
                @endwhile
            </div>
        </div>
    </div>
</div>

