<div class="col-lg-6 col-12">
    <div class="input-group">
        <label>{{ $variable->name_fa }}</label>
        <input type="number" name="variable_values[{{ $variable->getNormalizeName() }}]"
               class="{{ $variable->payload['direction'] ?? '' }}"
               value="{{ $task->variable_values[$variable->getNormalizeName()] ?? '' }}">
    </div>
</div>
