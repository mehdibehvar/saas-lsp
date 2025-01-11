@foreach($conditions as $key => $condition)
    @if(! isset($condition->inputType))
        @continue
    @endif
    <div class="col-lg-4 col-sm-6 col-12">
        @if($condition->inputType == 'select')
            <div class="input-group">
                <label for="{{ $key }}">{{ $condition->label }}</label>
                <select name="{{ $key }}" id="{{ $key }}">
                    <option value="">انتخاب کنید</option>
                    @foreach($condition->choices as $value => $text)
                        <option
                            value="{{ $value }}" {{ isset($entity->condition[$key]) && $entity->condition[$key] == $value ? 'selected' : '' }}>{{ $text }}</option>
                    @endforeach
                </select>
            </div>
        @else
            <div class="input">
                <input type="{{ $condition->inputType }}" name="{{ $key }}"
                       value="{{ $entity->condition[$key] ?? null }}">
                <label>{{ $condition->label }}</label>
            </div>
        @endif
    </div>
@endforeach
