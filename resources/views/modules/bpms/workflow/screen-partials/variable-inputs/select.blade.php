<div class="col-lg-4 col-12">
    <div class="input-group">
        <label>{{ $variable->name_fa }}</label>
        <select name="variable_values[{{ $variable->getNormalizeName() }}]" class="select2">
            @foreach($variable->payload['choices'] as $key => $value)
                <option value="{{ $key }}"
                    {{ isset($variable->variable_values[$variable->getNormalizeName()]) && $variable->variable_values[$variable->getNormalizeName()] == $key ? 'selected' : '' }}>{{ $value }}</option>
            @endforeach
        </select>
    </div>
</div>
