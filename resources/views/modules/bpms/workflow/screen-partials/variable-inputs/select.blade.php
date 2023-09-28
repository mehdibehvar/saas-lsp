<div class="col-lg-6 col-12">
    <div class="input-group">
        <label>{{ $variable->name_fa }}</label>
        <select name="variable_values[{{ $variable->getNormalizeName() }}]"
                class="select2 {{ $variable->payload['direction'] ?? '' }}">
            @foreach($variable->payload['choices'] as $key => $value)
                <option value="{{ $key }}"
                    {{ isset($task->variable_values[$variable->getNormalizeName()]) && $task->variable_values[$variable->getNormalizeName()] == $key ? 'selected' : '' }}>{{ $value }}</option>
            @endforeach
        </select>
    </div>
</div>
