@if(isset($inputs))
    @foreach($inputs as $key => $input)
        @if(! isset($input['input_type']))
            @continue
        @endif
        <div class="col-lg-4 col-sm-6 col-12">
            @if($input['input_type'] == 'select')
                <div class="input-group">
                    <label for="{{ $input['name'] }}">{{ $input['label'] }}</label>
                    <select name="{{ $input['name'] }}" id="{{ $input['name'] }}">
                        <option value="">انتخاب کنید</option>
                        @foreach($input['choices'] as $value => $text)
                            <option
                                value="{{ $value }}" {{ isset($default) && $default == $value ? 'selected' : '' }}>{{ $text }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <div class="input">
                    <input type="{{ $input['input_type'] }}" name="{{ $input['name'] }}"
                           value="{{ $default ?? null }}">
                    <label>{{ $input['label'] }}</label>
                </div>
            @endif
        </div>
    @endforeach
@endif
