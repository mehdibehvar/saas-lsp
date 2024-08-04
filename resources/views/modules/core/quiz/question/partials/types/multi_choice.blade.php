<div class="col-lg-8">
    <div class="row">
        <div class="col-12">
            <textarea name="question" class="editor" placeholder="متن سوال"
                      @isset($question)
                          data-et="{{ $question->getMorphClass() }}" data-ei="{{ $question->id }}"
                      @else
                          data-unique_id="{{ $uniqueId }}"
                      @endisset
                     >{!! htmlentities($question->question ?? '', ENT_QUOTES, 'UTF-8') !!}</textarea>
        </div>
    </div>
        <div class="row mt-4">
            @isset($question->payload['options'])
                @foreach ($question->payload['options'] as $key => $option)
                    <div class="col-12 option">
                        <div class="input-group">
                            <label class="sm">گزینه {{ $key + 1 }}</label>
                            <input type="text" name="payload[options][{{ $key }}][text]"
                                value="{{ $option['text'] ?? '' }}">
                            <input type="hidden" class="is-correct" name="payload[options][{{ $key }}][is_correct]"
                                value="{{ $option['is_correct'] ?? 0 }}">
                            <a class="si-check-r max-w-fit is-correct {{ isset($option['is_correct']) && $option['is_correct'] ? 'bg-success-10' : '' }}"
                                title="انتخاب به عنوان گزینه صحیح" href="#"></a>
                            @if (!$quiz->is_active)
                                <a class="si-trash delete-option max-w-fit" href="#"></a>
                            @endif
                        </div>
                    </div>
                @endforeach
            @else
                @foreach (range(0, 3) as $i)
                    <div class="col-12 option ">
                        <div class="input-group">
                            <label class="sm">گزینه {{ $i + 1 }}</label>
                            <input type="text" name="payload[options][{{ $i }}][text]" value="">
                            <input type="hidden" class="is-correct" name="payload[options][{{ $i }}][is_correct]"
                                value="0">
                            <a class="si-check-r max-w-fit is-correct" title="انتخاب به عنوان گزینه صحیح" href="#"></a>
                            <a class="si-trash delete-option max-w-fit" href="#"></a>
                        </div>
                    </div>
                @endforeach
            @endisset

            @if (!isset($question) || !$question->is_active)
                <div class="col-12 mb-4 d-flex justify-content-end">
                    <button type="button" class="btn-success sm  my-2 add-option">
                        <i class="icon si-plus-r"></i>
                        افزودن گزینه
                    </button>
                </div>
            @endif
        </div>
</div>

<div class="col-lg-4">
    <div class="row">
        @relativeInclude('_common_inputs')
    </div>
</div>

