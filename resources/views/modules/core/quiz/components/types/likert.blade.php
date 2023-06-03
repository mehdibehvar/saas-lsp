<div class="ratingbar" id="max_range_ratingbar_content">
    @php($maxRang = $question->payload['max_range'] ?? 10)
    @php($i = $maxRang)
    @while($i >= 1)
        <input type="radio"  name="answers[{{ $question->id }}]" {{ isset($answer) && $answer->answer == $i ? 'checked="checked"' : '' }}
               value="{{ $i }}" {{ $i == $maxRang ? 'data-content='.($question->payload['right_tag'] ?? 'بیشترین') : '' }}
            {{ $i == 1 ? 'data-content='.($question->payload['left_tag'] ?? 'کمترین') : '' }}>
        @php(--$i)
    @endwhile
</div>
