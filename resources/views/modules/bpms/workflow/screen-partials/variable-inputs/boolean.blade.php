<div class="col-lg-4 col-12">
    <div class="input-group">
        <label>{{ $variable->name_fa }}</label>
        <select name="variable_values[{{ $variable->getNormalizeName() }}]">
            <option value="1"
                {{ isset($variable->variable_values[$variable->getNormalizeName()]) && $variable->variable_values[$variable->getNormalizeName()] == '1' ? 'selected' : '' }}>بله</option>
            <option value="0"
                {{ isset($variable->variable_values[$variable->getNormalizeName()]) && $variable->variable_values[$variable->getNormalizeName()] == '0' ? 'selected' : '' }}>خیر</option>
        </select>
    </div>
</div>
