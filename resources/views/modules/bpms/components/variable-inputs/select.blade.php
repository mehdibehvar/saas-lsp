<div class="col-12">
    <div class="input-group">
        <label>{{ $variable->name_fa }}</label>
        <select name="variable_values[{{ $variable->normalizedName() }}]"
                class="select2 {{ $variable->payload['direction'] ?? '' }}">
            @if(isset($variable->payload['choices']))
                @foreach($variable->payload['choices'] as $key => $value)
                    <option value="{{ $key }}"
                        {{ isset($task->variable_values[$variable->normalizedName()]) && $task->variable_values[$variable->normalizedName()] == $key ? 'selected' : '' }}>{{ $value }}</option>
                @endforeach
            @endif
        </select>
    </div>
</div>
