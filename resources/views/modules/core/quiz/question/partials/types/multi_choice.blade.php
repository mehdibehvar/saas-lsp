<div class="col-12">
    <textarea name="question" class="editor" placeholder="متن سوال">{!! $question->question ?? '' !!}</textarea>
</div>

@isset($question->payload['options'])
    @foreach($question->payload['options'] as $key => $option)
        <div class="col-12 option">
            <div class="input-group">
                <label>گزینه {{ $key }}</label>
                <input type="text" name="payload[options][{{ $key }}]"
                       value="{{ $option['text'] ?? '' }}">
                @if(! $question->is_active)
                    <a class="si-trash delete-option max-w-fit" href="#"></a>
                @endif
            </div>
        </div>
    @endforeach
@else
    <div class="col-12 option">
        <div class="input-group">
            <label>گزینه ۱</label>
            <input type="text" name="payload[options][1]" value="">
            <a class="si-trash delete-option max-w-fit" href="#"></a>
        </div>
    </div>
    <div class="col-12 option">
        <div class="input-group">
            <label>گزینه ۲</label>
            <input type="text" name="payload[options][2]" value="">
            <a class="si-trash delete-option max-w-fit" href="#"></a>
        </div>
    </div>
    <div class="col-12 option">
        <div class="input-group">
            <label>گزینه ۳</label>
            <input type="text" name="payload[options][3]" value="">
            <a class="si-trash delete-option max-w-fit" href="#"></a>
        </div>
    </div>
    <div class="col-12 option">
        <div class="input-group">
            <label>گزینه ۴</label>
            <input type="text" name="payload[options][4]" value="">
            <a class="si-trash delete-option max-w-fit" href="#"></a>
        </div>
    </div>
@endisset

@if(! isset($question) || ! $question->is_active)
    <div class="col-12 mb-4">
        <a href="#" class="mb-2 text-primary fs-13 add-option">افزودن گزینه</a>
    </div>
@endif
