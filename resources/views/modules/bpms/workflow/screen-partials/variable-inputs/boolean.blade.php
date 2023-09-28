<div class="col-lg-6 col-12">
    <div class="input-group">
        <label>{{ $variable->name_fa }}</label>
        <select name="variable_values[{{ $variable->getNormalizeName() }}]" class="{{ $variable->payload['direction'] ?? '' }}">
            <option value="1"
                {{ isset($task->variable_values[$variable->getNormalizeName()]) && $task->variable_values[$variable->getNormalizeName()] == '1' ? 'selected' : '' }}>بله</option>
            <option value="0"
                {{ isset($task->variable_values[$variable->getNormalizeName()]) && $task->variable_values[$variable->getNormalizeName()] == '0' ? 'selected' : '' }}>خیر</option>
        </select>
    </div>
</div>
