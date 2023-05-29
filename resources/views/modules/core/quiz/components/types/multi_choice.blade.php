@isset($question->payload['options'])
    @foreach($question->payload['options'] as $key => $option)
        <div class="col-12 option">
            <input type="checkbox" id="option_{{ $question->id }}_{{ $key }}" {{ isset($answer) && in_array(($option['text'] ?? ''), $answer->answer) ? 'checked' : '' }}
                   name="answers[{{ $question->id }}][]" value="{{ $option['text'] ?? '' }}">
            <label style="vertical-align: 3px" for="option_{{ $question->id }}_{{ $key }}">{{ $option['text'] ?? '' }}</label>
        </div>
    @endforeach
@endisset
