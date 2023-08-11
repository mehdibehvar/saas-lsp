<div class="col-lg-6 col-12">
    <div class="input-group">
        <label>{{ $variable->name_fa }}</label>
        <input type="number" name="variable_values[{{ $variable->getNormalizeName() }}]"
               value="{{ $task->variable_values[$variable->getNormalizeName()] ?? '' }}">
    </div>
</div>
