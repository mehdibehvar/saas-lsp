<textarea class="border-0" name="answers[{{ $question->id }}]" rows="2"
          placeholder="پاسخ خود را اینجا بنویسید...">{!! isset($answer) && $answer->answer ? $answer->answer : '' !!}</textarea>
